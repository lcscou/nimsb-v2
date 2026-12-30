#!/usr/bin/env node
/**
 * Static verification script for the NIMSB block theme.
 * Zero external dependencies; concise output designed to minimize token usage.
 *
 * Usage: node scripts/verify-nimsb.mjs
 */

import fs from 'node:fs';
import path from 'node:path';
import { execFileSync, spawnSync } from 'node:child_process';

const ROOT = process.cwd();
const THEME_DIR = path.join(ROOT, 'wordpress/wp-content/themes/nimsb');
const errors = [];
const notes = [];

function fail(msg) {
	errors.push(msg);
}

function listFiles(dir, ext) {
	if (!fs.existsSync(dir)) return [];
	return fs
		.readdirSync(dir)
		.filter((f) => f.endsWith(ext))
		.sort()
		.map((f) => path.join(dir, f));
}

// 1. JS syntax check (node --check)
const jsDir = path.join(THEME_DIR, 'assets/js');
const jsFiles = listFiles(jsDir, '.js');
for (const file of jsFiles) {
	const res = spawnSync(process.execPath, ['--check', file], { encoding: 'utf8' });
	if (res.status !== 0) {
		fail(`JS syntax error in ${path.relative(ROOT, file)}: ${(res.stderr || res.stdout).trim()}`);
	}
}

// 2. JSON validity (theme.json + acf-json/*.json)
const jsonFiles = [
	path.join(THEME_DIR, 'theme.json'),
	...listFiles(path.join(THEME_DIR, 'acf-json'), '.json'),
];
for (const file of jsonFiles) {
	try {
		JSON.parse(fs.readFileSync(file, 'utf8'));
	} catch (err) {
		fail(`Invalid JSON in ${path.relative(ROOT, file)}: ${err.message}`);
	}
}

// 3. CSS cascade sync (assets/css/theme.css vs functions.php add_editor_style)
const themeCssPath = path.join(THEME_DIR, 'assets/css/theme.css');
const functionsPhpPath = path.join(THEME_DIR, 'functions.php');
const themeCss = fs.readFileSync(themeCssPath, 'utf8');
const functionsPhp = fs.readFileSync(functionsPhpPath, 'utf8');

const themeImports = [...themeCss.matchAll(/@import\s+url\(["']([^"']+)["']\)\s*;/g)].map(
	(m) => `assets/css/${m[1]}`
);

const editorMatch = functionsPhp.match(/add_editor_style\s*\(\s*array\s*\(([\s\S]*?)\)\s*\)\s*;/);
const editorStyles = editorMatch
	? [...editorMatch[1].matchAll(/['"]([^'"]+)['"]/g)].map((m) => m[1])
	: [];

if (themeImports.length === 0) {
	fail('No @import rules found in assets/css/theme.css');
}
if (editorStyles.length === 0) {
	fail('No add_editor_style() list found in functions.php');
}
if (
	themeImports.length !== editorStyles.length ||
	themeImports.some((sheet, i) => sheet !== editorStyles[i])
) {
	fail(
		`CSS cascade mismatch: theme.css (${themeImports.length}) vs add_editor_style (${editorStyles.length})`
	);
	const maxLen = Math.max(themeImports.length, editorStyles.length);
	for (let i = 0; i < maxLen; i++) {
		if (themeImports[i] !== editorStyles[i]) {
			fail(`  index ${i}: theme.css="${themeImports[i] ?? '(missing)'}" vs functions.php="${editorStyles[i] ?? '(missing)'}"`);
			break;
		}
	}
}

for (const rel of new Set([...themeImports, ...editorStyles])) {
	const abs = path.join(THEME_DIR, rel);
	if (!fs.existsSync(abs)) {
		fail(`Missing stylesheet referenced in cascade: ${path.relative(ROOT, abs)}`);
	}
}

// 4. WordPress block templates & parts (balanced block tags + valid JSON attrs)
const htmlFiles = [
	...listFiles(path.join(THEME_DIR, 'templates'), '.html'),
	...listFiles(path.join(THEME_DIR, 'parts'), '.html'),
];
const blockCommentRe = /<!--\s*(\/?)wp:([a-z0-9-]+\/)?([a-z0-9-]+)(?:\s+(\{[\s\S]*?\}))?\s*(\/?)-->/g;

for (const file of htmlFiles) {
	const content = fs.readFileSync(file, 'utf8');
	const stack = [];
	let match;
	while ((match = blockCommentRe.exec(content)) !== null) {
		const [, isClosing, ns, name, attrsJson, isSelfClosing] = match;
		const fullName = `${ns || 'core/'}${name}`;
		if (attrsJson) {
			try {
				JSON.parse(attrsJson);
			} catch (err) {
				fail(`Invalid block JSON in ${path.relative(ROOT, file)} (${fullName}): ${err.message}`);
			}
		}
		if (isSelfClosing) continue;
		if (isClosing) {
			const top = stack.pop();
			if (top !== fullName) {
				fail(`Unbalanced block in ${path.relative(ROOT, file)}: closed ${fullName}, expected ${top ?? '(none)'}`);
				break;
			}
		} else {
			stack.push(fullName);
		}
	}
	if (stack.length > 0) {
		fail(`Unclosed blocks in ${path.relative(ROOT, file)}: ${stack.join(', ')}`);
	}
}

// 5. Custom theme blocks category check (must use nimsb-layout)
const incPhpFiles = listFiles(path.join(THEME_DIR, 'inc'), '.php');
for (const file of incPhpFiles) {
	const content = fs.readFileSync(file, 'utf8');
	if (/register_block_type\s*\(/.test(content)) {
		const catMatches = [...content.matchAll(/['"]category['"]\s*=>\s*['"]([^'"]+)['"]/g)];
		for (const [, cat] of catMatches) {
			if (cat !== 'nimsb-layout') {
				fail(`Non-standard PHP block category "${cat}" in ${path.relative(ROOT, file)} (expected "nimsb-layout")`);
			}
		}
	}
}
for (const file of jsFiles) {
	const content = fs.readFileSync(file, 'utf8');
	if (/registerBlockType\s*\(/.test(content)) {
		const catMatches = [...content.matchAll(/\bcategory\s*:\s*['"]([^'"]+)['"]/g)];
		for (const [, cat] of catMatches) {
			if (cat !== 'nimsb-layout') {
				fail(`Non-standard JS block category "${cat}" in ${path.relative(ROOT, file)} (expected "nimsb-layout")`);
			}
		}
	}
}

// 6. Optional php -l if php is available in PATH
const phpCheck = spawnSync('php', ['-v'], { encoding: 'utf8' });
if (phpCheck.status === 0) {
	const phpFiles = [functionsPhpPath, ...incPhpFiles];
	for (const file of phpFiles) {
		const res = spawnSync('php', ['-l', file], { encoding: 'utf8' });
		if (res.status !== 0) {
			fail(`PHP syntax error in ${path.relative(ROOT, file)}: ${(res.stderr || res.stdout).trim()}`);
		}
	}
	notes.push(`php -l: ${phpFiles.length} OK`);
} else {
	notes.push('php -l: skipped (php not in PATH)');
}

// 7. Legacy unl/ guard via git status
try {
	const unlStatus = execFileSync(
		'git',
		['status', '--porcelain', '--', 'wordpress/wp-content/themes/unl'],
		{ encoding: 'utf8' }
	).trim();
	if (unlStatus) {
		notes.push('WARNING: uncommitted changes in unl/');
	} else {
		notes.push('unl/: intact');
	}
} catch {
	notes.push('unl/: git check skipped');
}

if (errors.length > 0) {
	console.error(`FAIL (${errors.length} error${errors.length === 1 ? '' : 's'}):`);
	for (const e of errors) console.error(`- ${e}`);
	process.exit(1);
}

console.log(
	`OK | js:${jsFiles.length} json:${jsonFiles.length} css:${themeImports.length} html:${htmlFiles.length} | ${notes.join(' | ')}`
);

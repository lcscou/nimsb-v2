const site = new URL(process.env.BROWSERSYNC_SITE_URL || 'http://localhost');
const escapeRegex = (value) => value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
const escapedOrigin = site.origin.replace(/\//g, '\\/');

module.exports = {
	proxy: {
		target: 'http://wordpress:80',
		proxyReq: [
			(proxyReq) => {
				proxyReq.setHeader('host', site.host);
				proxyReq.setHeader('x-forwarded-proto', site.protocol.slice(0, -1));
			},
		],
		proxyRes: [
			(proxyRes, req) => {
				const location = proxyRes.headers.location;
				if (location && new URL(location, site.origin).origin === site.origin) {
					const url = new URL(location, site.origin);
					proxyRes.headers.location = `http://${req.headers.host}${url.pathname}${url.search}${url.hash}`;
				}
			},
		],
	},
	rewriteRules: [
		{
			match: new RegExp(`${escapeRegex(site.origin)}(?=/|[?#"'\\s]|$)`, 'g'),
			fn: (req) => `http://${req.headers.host}`,
		},
		{
			match: new RegExp(`${escapeRegex(escapedOrigin)}(?=\\\\/|[?#"'\\s]|$)`, 'g'),
			fn: (req) => `http:\\/\\/${req.headers.host}`,
		},
	],
	port: Number(process.env.BROWSERSYNC_PORT || 3000),
	listen: '0.0.0.0',
	open: false,
	ui: false,
	notify: false,
	online: false,
	ghostMode: false,
	injectChanges: false,
	files: [
		'/workspace/theme/**/*.{css,html,php,js,json}',
		'/workspace/blocks/build/**/*.{css,js,json,php}',
	],
	watchOptions: {
		usePolling: true,
		interval: 500,
	},
};

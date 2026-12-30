# Guia de contribuicao para agentes

Regras independentes de ferramenta ou provedor. Leia este arquivo e
[docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) antes de editar; consulte
[docs/MAP.md](docs/MAP.md) antes de abrir arquivos grandes (`acf-json/`,
`theme.json`, `functions.php`).

## Projeto e escopo

- Objetivo: reconstruir `nimsb.unl.pt` como Block Theme FSE mantendo o tema
  classico legado intacto.
- `wordpress/wp-content/themes/nimsb/`: novo Block Theme (`theme.json`,
  templates/parts HTML, PHP, CSS, JS).
- `wordpress/wp-content/plugins/nimsb-blocks/`: blocos e dependencias
  compartilhadas; blocos especificos do tema ficam em `nimsb/`.
- `wordpress/wp-content/themes/unl/`: tema legado. **Nunca** altere, substitua
  ou migre sem pedido explicito.
- Migracao de conteudo e paridade com producao nao estao confirmadas.
- **Escopo de busca:** priorize `wordpress/wp-content/themes/nimsb/` e
  `wordpress/wp-content/plugins/nimsb-blocks/src/`. Evite varrer core do
  WordPress (`wp-admin`, `wp-includes`), plugins de terceiros, lockfiles ou
  `unl/` (consulte `unl/` apenas quando a tarefa pedir paridade com o legado).

## Stack e verificacao

- **Stack confirmada:** WordPress 7.2, PHP 8.5 (imagem Compose), Node 22
  (build Docker), Docker Compose 2.24.4+ (`!override`), SCF Local JSON (nao
  versionado; copia local 6.9.11), `nimsb-blocks` (`@wordpress/scripts`,
  TypeScript, Swiper, Lucide). Comandos operacionais (Docker, WP-CLI,
  BrowserSync, deploy) estao em [README.md](README.md) e [DEPLOY.md](DEPLOY.md).
- **Verificacao estatica do tema:** `node scripts/verify-nimsb.mjs`.
- **Verificacao do plugin** (`wordpress/wp-content/plugins/nimsb-blocks/`):
  `npm run build`, `npm run lint:js`, `npm run lint:css`, `npm run typecheck`.
  Nao ha suite de testes automatizados para `nimsb`/`nimsb-blocks`; scripts de
  `unl/` nao validam o tema novo.
- **Deploy:** `.github/workflows/deploy.yml` publica apenas `themes/nimsb/` via
  rsync (divergente de `DEPLOY.md`); confirme destino e plugin antes de operar
  producao (ver [docs/AI_HANDOFF.md](docs/AI_HANDOFF.md)).

## Convencoes obrigatorias

- **CSS do tema:** mantenha em `assets/css/` (`global`, `blocks`, `components`,
  `templates`). Preserve a mesma lista e ordem exata entre os `@import` de
  `assets/css/theme.css` e `add_editor_style()` em `functions.php`.
- **Tokens (`theme.json`):** reutilize paleta, tipografia, espacamentos, raios e
  layout existentes (conteudo `760px`, wide/container `1320px`,
  `.container-fluid` 100%, gutters horizontais `0.75rem`).
- **Blocos e templates:** preserve o formato WordPress em `templates/*.html` e
  `parts/*.html`. Prefira blocos core primeiro. Todos os blocos customizados do
  tema `nimsb` devem usar a categoria `nimsb-layout` (`NIMSB Layout`, no topo do
  inserter via `block_categories_all`) tanto em PHP (`register_block_type`)
  quanto em JS (`registerBlockType`).
- **Nomenclatura:** prefixos `nimsb_` (PHP), `nimsb/` (blocos) e `nimsb-`
  (classes/handles); arquivos em `kebab-case`; text domains `nimsb` /
  `nimsb-blocks`. Codigo e identificadores em ingles; UI no idioma do conteudo;
  documentacao em portugues.
- **SCF Local JSON:** mantenha ativo em `wordpress/wp-content/themes/nimsb/acf-json/`
  (o nome `acf-json` e intencional), versione JSONs alterados e confira permissao
  de escrita do PHP.
- **Seguranca e acessibilidade:** use APIs WordPress para escape, sanitizacao,
  validacao, capacidades e traducao; nunca introduza segredos. Projete e
  verifique semantica, teclado, foco visivel, contraste, estados e
  `prefers-reduced-motion` (nao presuma conformidade WCAG).
- **Git:** commits pequenos com mensagens descritivas (ex.: `feat(nimsb): ...`,
  `fix(nimsb): ...`); nao reescreva historico nem inclua arquivos gerados ou
  credenciais.

## Restricoes e protocolo

- **Nunca** execute `docker compose down -v` (remove o volume do banco).
- **Nunca** ative SCF e ACF Pro juntos sem verificar compatibilidade.
- **Nunca** versione `.env`, senhas, tokens, chaves privadas ou backups.
- Nao assuma que os arquivos do tema sao a versao ativa: templates e estilos
  salvos no banco pelo Editor do Site sobrepoem os arquivos do tema.
- Antes de editar, rode `git status` e `git diff`; preserve mudancas existentes.
- Ao concluir uma mudanca relevante:
  1. Execute `node scripts/verify-nimsb.mjs` (e scripts do plugin, se aplicavel).
  2. Atualize [docs/MAP.md](docs/MAP.md) se mudou blocos, templates, SCF ou tokens.
  3. Registre um resumo curto (1–2 linhas) no topo de
     [docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) (mantenha la apenas as 5 ultimas
     entradas; mova entradas antigas ou detalhadas para
     [docs/AI_CHANGELOG.md](docs/AI_CHANGELOG.md)). Nao declare verificacoes nao
     executadas.

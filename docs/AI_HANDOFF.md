# AI Handoff - NIMSB Website Rebuild

**Atualizado em:** 2026-12-30  
**Branch observada:** `main`  
**Escopo:** estado resumido do codigo e pendencias abertas. Para inventario de
blocos, CPTs, campos SCF, templates e tokens, consulte [docs/MAP.md](MAP.md).
Para o historico detalhado de entregas anteriores, consulte
[docs/AI_CHANGELOG.md](AI_CHANGELOG.md).

> A presenca de um arquivo no repositorio nao comprova ativacao no WordPress nem
> estado de producao.

## 1. Estado atual resumido

- **Tema novo (`wordpress/wp-content/themes/nimsb/`):** Block Theme FSE com
  `theme.json` v3, 13 templates HTML (template `page.html` unificado com painel
  `Page layout` por pagina + archives/singles de CPTs), 2 parts (`header`, `footer`), 29 folhas CSS
  sincronizadas entre `theme.css` e `add_editor_style()`, 27 blocos customizados
  na categoria `nimsb-layout`, estilos NIMSB para `core/tabs`/`core/accordion`/
  `core/group`/`core/button`, patterns de Support Units, extensoes de navegacao
  (mega-menu com itens sem link e titulos de coluna) e Local JSON SCF (`acf-json/`).
- **Plugin (`wordpress/wp-content/plugins/nimsb-blocks/`):** bloco
  `nimsb/section` + bundle compartilhado de Swiper (`build/` e ignorado no Git e
  precisa ser gerado localmente com `npm ci && npm run build`).
- **Tema legado (`wordpress/wp-content/themes/unl/`):** mantido intacto.
  `PROJECT_AUDIT.md` (2026-12-10) descreve apenas o legado como linha de base
  historica.
- **Migracao de conteudo e estado remoto:** nao confirmados.

## 2. Decisoes de arquitetura vigentes

1. **Coexistencia `unl` / `nimsb`:** manter `unl` intacto enquanto `nimsb` e
   construido; sem substituicao implicita.
2. **Core primeiro; tema vs. plugin:** usar blocos core sempre que possivel;
   blocos ligados ao tema ficam em `nimsb/` (categoria `nimsb-layout`), blocos
   genericos/bundles compartilhados ficam em `nimsb-blocks/`.
3. **SCF Local JSON ativo:** definicoes versionadas em `nimsb/acf-json/` com
   avisos no admin para plugin ausente, JSON desabilitado ou falta de escrita.
4. **Taxonomia `research-areas`:** deve ficar associada **somente** a
   `technology-platform` (ja no `object_type` do JSON, mas a descricao textual do
   JSON ainda cita outros tipos — corrigir).
5. **Hero Read more:** reutiliza o botao core/padrao do tema (nao criar variante
   paralela).
6. **Navegacao / Mega-menu:** estende `core/navigation-submenu` e
   `core/navigation-link` com controles em `InspectorControls group="content"`
   (compativel com `contentOnly` do painel lateral Navigation do Editor do Site).
7. **Patterns:** patterns core e remotos desativados (`remove_theme_support` +
   `should_load_remote_block_patterns`), mantendo patterns proprios/editaveis.
8. **Permissao pendente em `card-block.css`:** estilo do `nimsb/card` ficou
   temporariamente em `inc/card-block.css` por permissao `nobody:nogroup` em
   `assets/css/blocks/`; mover para `assets/css/blocks/card.css` e sincronizar
   quando permissoes permitirem.

## 3. Riscos e pontos a confirmar

- **Deploy divergente (P0):** `DEPLOY.md` orienta instalacao limpa/Compose e
  termina ativando `unl`; `.github/workflows/deploy.yml` sincroniza apenas
  `themes/nimsb/` com `rsync --delete` (sem `nimsb-blocks`, e com
  `StrictHostKeyChecking=no`); `docker-compose.prod.yaml` faz bind mount de
  `plugins/`, o que pode esconder o `build/` da imagem Docker.
- **SCF vs. ACF Pro (P1):** ambos existem na pasta ignorada de plugins local;
  estado de ativacao local/remoto e entrega do SCF em producao sao **a confirmar**.
- **Banco vs. arquivos:** templates e estilos globais salvos no banco pelo
  Editor do Site sobrepoem `templates/*.html` e `theme.json`.
- **Ambiente de validacao no agente:** `php` e `docker` costumam nao estar
  disponiveis no shell do agente; alteracoes recentes tiveram verificacao
  estatica via Node, faltando `php -l` e validacao visual/funcional no WordPress.
- **Fontes/licencas:** `Video-Light.ttf` esta versionada no tema, mas licenca e
  dependencia Typekit do legado seguem a confirmar.

## 4. Backlog priorizado

1. **P0 — Deploy/ambiente:** confirmar servidor oficial, tema ativo, fluxo unico
   (Compose vs. Actions) e entrega do `build/` de `nimsb-blocks`.
2. **P1 — SCF & permissoes:** confirmar plugin ativo (SCF vs. ACF Pro), versoes,
   gravacao em `acf-json/` e permissao para mover `inc/card-block.css` para
   `assets/css/blocks/card.css`.
3. **P1 — Ajustes de dados/JSON:** alinhar descricao de `taxonomy_nimsb_research_areas.json`
   (somente `technology-platform`) e avaliar adicao do campo URL `link` em
   `group_6a71e6aa39842.json` (`associate-partner`).
4. **P1 — Validacao no WordPress/navegador:** testar visualmente e em teclado /
   `prefers-reduced-motion` as entregas recentes (Hero + WebM, mega-menu sem
   link, headings `2px`/uppercase, `nimsb-layout`, `associate-partners`,
   `team-members`, `single-news`, `archive-news`, `lottie-icon`, `card`).
5. **P2 — Migracao de conteudo e licencas:** inventariar CPTs, campos, menus,
   URLs/redirects e midia do legado; confirmar licenca de `Video Light`.

## 5. Entregas recentes (ultimas 5 — anteriores em [AI_CHANGELOG.md](AI_CHANGELOG.md))

| Data | Resumo | Principais arquivos | Verificacao / pendencias |
| --- | --- | --- | --- |
| 2026-12-30 | Template `templates/single-technology-platform.html` (blocos core + `nimsb/technology-platform-{banner,back-link,team}` + redirect 302 para plataformas externas `is_external`/`link`) + sincronizacao SCF (`section_team` em `group_6a1994e544c95.json`, `has_archive_slug` em `post_type_nimsb_technology_platforms.json` e opcao `group` em `avatar` de `group_6a196d7783b12.json`) | `templates/single-technology-platform.html`, `inc/technology-platform-single.php`, `assets/js/technology-platform-single-blocks.js`, `assets/css/{templates/single-technology-platform,theme}.css`, `acf-json/{group_6a1994e544c95,post_type_nimsb_technology_platforms,group_6a196d7783b12}.json`, `functions.php` | `node scripts/verify-nimsb.mjs` OK (`js:26 json:18 css:29 html:15`); sincronizar JSONs no admin do SCF e salvar Permalinks (`php -l` indisponivel) |
| 2026-12-30 | Template `templates/archive-technology-platform.html` (banner, intro e texto final editaveis) + blocos `nimsb/technology-platform-card` (card horizontal azul com mascara lateral de imagem e suporte a `is_external`/`link`) e `nimsb/technology-platforms` (ordenacao por `title`/`order`/`date`, filtro por `category` SCF e taxonomia `research-areas`) | `templates/archive-technology-platform.html`, `inc/technology-platforms.php`, `assets/js/technology-platforms-blocks.js`, `assets/css/{blocks/technology-platform-card,templates/archive-technology-platform,theme}.css`, `functions.php` | `node scripts/verify-nimsb.mjs` OK (`js:25 json:18 css:28 html:14`); validar no WP e conferir `has_archive_slug` no SCF (`php -l` indisponivel) |
| 2026-12-30 | Sub-rota `/research-groups/{slug}/know-better-our-research/` + template FSE `templates/single-research-groups-know-better.html` (`customTemplates` em `theme.json`) + 3 blocos modulares (`nimsb/research-group-know-better-{header,details,projects}`) com SVGs copiados para `assets/images/research/`, Overview/Strategy, Main Interest/Methods/Animal Models e Projects (`start_date`, `end_date`, `funded_under`, `funding_scheme`, `grant_agreement_id`, `doi`) | `templates/single-research-groups-know-better.html`, `inc/research-group-know-better.php`, `assets/js/research-group-know-better-blocks.js`, `assets/css/{templates/single-research-groups-know-better,theme}.css`, `assets/images/research/*.svg`, `theme.json`, `functions.php` | `node scripts/verify-nimsb.mjs` OK (`js:24 json:18 css:26 html:13`); validar rota/permalinks e visual no WordPress (`php -l` indisponivel) |
| 2026-12-30 | Template `templates/single-research-groups.html` + 4 blocos modulares (`nimsb/research-group-{header,about,team,publications}`) com banner, imagem destacada sobreposta, secao About (card do PI + modal `<dialog>` + Send Email / ORCID / Know Better condicional), equipe com modais `<dialog>` e Selected Publications | `templates/single-research-groups.html`, `inc/research-group-single.php`, `assets/js/{research-group-single-blocks,team-members}.js`, `assets/css/{templates/single-research-groups,theme}.css`, `functions.php` | `node scripts/verify-nimsb.mjs` OK (`js:23 json:18 css:25 html:12`); validar no WP (`php -l` indisponivel) |
| 2026-12-30 | Template `templates/archive-research-groups.html` (banner e texto introdutorio editaveis) + bloco reutilizavel `nimsb/research-group-card` (hover fiel com expansao e area de pesquisa) + bloco `nimsb/research-groups` (filtros por nome, `research-area` e `location`, REST `nimsb/v1/research-groups`, sincronia de URL, secao condicional `Joining Soon` e textos editaveis) | `templates/archive-research-groups.html`, `inc/research-groups.php`, `assets/js/{research-group-card-block,research-groups-block,research-groups}.js`, `assets/css/{blocks/research-group-card,templates/archive-research-groups,theme}.css`, `functions.php` | `node scripts/verify-nimsb.mjs` OK (`js:22 json:18 css:24 html:11`); validar visual/filtros/REST no Editor e frontend (`php -l` indisponivel) |

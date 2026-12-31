# AI Handoff - NIMSB Website Rebuild

**Atualizado em:** 2026-12-31  
**Branch observada:** `main`  
**Escopo:** estado resumido do codigo e pendencias abertas. Para inventario de
blocos, CPTs, campos SCF, templates e tokens, consulte [docs/MAP.md](MAP.md).
Para o historico detalhado de entregas anteriores, consulte
[docs/AI_CHANGELOG.md](AI_CHANGELOG.md).

> A presenca de um arquivo no repositorio nao comprova ativacao no WordPress nem
> estado de producao.

## 1. Estado atual resumido

- **Tema novo (`wordpress/wp-content/themes/nimsb/`):** Block Theme FSE com
  `theme.json` v3, 14 templates HTML (template `page.html` unificado com painel
  `Page layout` por pagina + archives/singles de CPTs), 2 parts (`header`, `footer`), 33 folhas CSS
  sincronizadas entre `theme.css` e `add_editor_style()`, 29 blocos customizados
  na categoria `nimsb-layout`, estilos NIMSB para `core/tabs`/`core/accordion`/
  `core/group`/`core/heading`/`core/button` e WPForms, patterns institucionais (`support-units`, `vision-mission-values`, `data-management-plan`, `diversity-equity-inclusion`, `sustainable-development`, `contacts`, `faq`, `strategic-research-areas`, `clinical-science-initiative`, `innovation-goals`, `towards-innovation`, `job-opportunities`, `education-and-training`, `life-in-lisbon-oeiras`, `oeiras-life-science-campus`, `lets-talk-about`, `lets-play-and-learn-together`, `nimsbinars`), extensoes de navegacao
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
| 2026-12-31 | Pattern `nimsb/nimsbinars` 100% com blocos existentes (faixa azul full-width, `Upcoming NIMSBinar` em `Mesh Box (Light)` + `Past Seminars` em `core/accordion` com `core/query` 3 colunas em `Card`s e resolucao automatica das categorias 4.0/2.0/1.0) | `inc/block-styles.php` | `node scripts/verify-nimsb.mjs` OK (`js:27 json:19 css:33 html:16`); criar pagina `/nimsbinars/` em `localhost/` com `Content width: Full` e banner |
| 2026-12-31 | Pattern `nimsb/lets-play-and-learn-together` (`inc/patterns/lets-play-and-learn-together.php`) 100% com blocos existentes (`nimsb/accordion-controls` + 3 grupos de `core/accordion` bilíngues PT/EN com `core/columns` texto + ilustracao) | `inc/block-styles.php`, `inc/patterns/lets-play-and-learn-together.php` | `node scripts/verify-nimsb.mjs` OK (`js:27 json:19 css:33 html:16`); criar pagina `/lets-play-and-learn-together/` em `localhost/` com `Content width: Container` e banner |
| 2026-12-31 | Pattern `nimsb/lets-talk-about` (`inc/patterns/lets-talk-about.php`) 100% com blocos existentes (`Mesh Section (Light)`, `nimsb/accordion-controls` e `core/accordion` com os 11 temas ilustrados de *The New Era of Healthcare*) | `inc/block-styles.php`, `inc/patterns/lets-talk-about.php` | `node scripts/verify-nimsb.mjs` OK (`js:27 json:19 css:33 html:16`); criar pagina `/lets-talk-about/` em `localhost/` com `Content width: Full` e banner |
| 2026-12-31 | Pattern `nimsb/oeiras-life-science-campus` 100% com blocos existentes (intro + logo, card `secondary` de infraestruturas, 2 colunas video YouTube + `Bordered Box` e painel full-width `surface` `Life Sciences Campus IMPACT — 2030 Forecast in Numbers`) | `inc/block-styles.php` | `node scripts/verify-nimsb.mjs` OK (`js:27 json:19 css:33 html:16`); criar pagina `/oeiras-life-science-campus/` em `localhost/` com `Content width: Full` e banner |
| 2026-12-31 | Pattern `nimsb/life-in-lisbon-oeiras` 100% com blocos existentes (texto NOVA/Lisboa/Oeiras, faixa azul `Mesh Section (Blue)` com grid 3x3 de `Card`s `secondary` numerados `01`–`09`, `core/embed` YouTube e `core/accordion` + `nimsb/accordion-controls` com 8 topicos praticos) | `inc/block-styles.php` | `node scripts/verify-nimsb.mjs` OK (`js:27 json:19 css:33 html:16`); criar pagina `/life-in-lisbon-oeiras/` em `localhost/` com `Content width: Full` e banner |

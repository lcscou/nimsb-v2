# AI Handoff - NIMSB Website Rebuild

**Atualizado em:** 2026-12-29
**Branch observada:** `main`
**Escopo:** contexto confirmado no codigo, documentacao, historico Git e
sessoes de desenvolvimento disponiveis. A presenca de um arquivo nao comprova
que ele esteja ativo no WordPress, nem que esteja em producao.

## 1. Resumo para continuidade

O repositorio contem uma instalacao WordPress com o tema legado `unl` e uma
implementacao FSE paralela `nimsb`, alem do plugin `nimsb-blocks`. O objetivo
declarado e refazer nimsb.unl.pt mantendo o legado intacto e migrar conteudo
deliberadamente. A migracao integral e a paridade com producao **nao estao
confirmadas**.

O codigo novo cobre tokens e templates do Block Theme, partes de header/footer,
blocos do tema e a infraestrutura de desenvolvimento; o plugin possui um bloco
Section e um bundle compartilhado de Swiper. Ha JSONs SCF para campos, CPTs e
taxonomia. Estes sao fatos sobre os arquivos presentes; nao foi feita nesta
atualizacao uma verificacao do site rodando nem do estado de ativacao dos
plugins.

O ultimo trabalho de implementacao registrado foi a revisao do Hero em
29/12/2026 (`1a12875`), apos ajustes de Docker e deploy (`8a465a8`). O pedido
mais recente do historico foi documentar o contexto. Antes dessa documentacao,
`git status` estava limpo; as alteracoes atuais desta tarefa sao somente estes
arquivos de handoff/instrucoes.

## 2. Arquitetura e estado visto nos arquivos

| Area | Evidencia atual | Limite do que se pode afirmar |
| --- | --- | --- |
| Tema legado | `wordpress/wp-content/themes/unl/`, tema classico derivado de Underscores | Deve ser preservado. `PROJECT_AUDIT.md` de 10/12 descreve ACF Pro e CPTs no tema legado; nao transfira esses fatos automaticamente para o tema novo. |
| Novo tema | `wordpress/wp-content/themes/nimsb/`, `theme.json` v3, templates/parts HTML, CSS e JS | O tema e implementado no repositorio; tema ativo na instancia local/servidor nao confirmado. |
| Blocos do tema | PHP/JS para `nimsb/hero`, `nimsb/page-title` e blocos de footer | Implementacao existente; teste funcional independente nao executado nesta entrega. |
| Plugin | `nimsb-blocks` registra `nimsb/section` a partir de `build/section` e registra Swiper compartilhado | `build/` e ignorado pelo Git; precisa ser gerado para o bind mount local. O plugin estar instalado/ativo em cada ambiente nao foi confirmado. |
| CPTs SCF | JSONs para `projects`, `research-groups`, `teams`, `technology-platforms`, `associate-partners`, `clippings` e `news` | Definicoes Local JSON presentes. Isso nao prova que os tipos estejam sincronizados/ativos no banco. |
| Taxonomia | `research-areas` definida no JSON e associada a `technology-platform` | Uma conversa especificou que somente Technology Platforms deve ter essa taxonomia. A descricao no JSON diz que seria compartilhada por mais tipos; alinhar a descricao/documentacao com a decisao. |
| Campos e opcoes | `group_6b1a9d17cf250.json`, JSON da options page e grupos `acf-json/`; footer le `footer` da options page | Definicoes presentes. SCF precisa estar ativo e os JSONs gravaveis/sincronizados. |
| Templates | 404, index, archive, search, single e templates de page (narrow, wide, full-width, hero, sidebars, blank) | `functions.php` tambem registra templates para paginas; templates salvos no banco podem sobrepor os arquivos. |
| Infraestrutura | Compose local/producao, Dockerfile, MySQL, Redis, WP-CLI, Xdebug e BrowserSync opcionais | Arquivos de configuracao presentes; estado do servidor remoto nao verificado. |
| Deploy | GitHub Actions em push para `main`, com rsync do diretorio do tema `nimsb` | Nao publica o plugin nem executa atualizacao do core/banco. Ver alerta de divergencia abaixo. |

### Tokens, layout e componentes estabelecidos

- `theme.json`: paleta propria desativando paletas/gradientes padrao; cores
  incluem primary `#0047D4`, primary-dark `#0039B4`, secondary `#5462E6`,
  accent `#00D1D4`, accent-bright `#00FFE8`, lilac `#DDB5FA`, texto
  `#101820`, muted `#6A7280`, white, surface `#F4F8FC` e border `#C9D0D5`.
- Tipografia: Roboto para corpo e `Video Light` para display; a fonte esta
  versionada em `assets/fonts/Video-Light.ttf`. A auditoria inicial aponta que
  licenca/familia exata da fonte de marca e dependencia Typekit ainda precisam
  de confirmacao.
- Espacamento definido em escala no `theme.json`; layout de conteudo 760px e
  wide/container 1320px. `global.css` implementa `.container` em breakpoints,
  `.container-fluid` a 100%, `.container-narrow` a 760px e gutters laterais de
  0.75rem.
- O CSS do tema e dividido em `assets/css/global`, `blocks`, `components` e
  `templates`. `assets/css/theme.css` define a cascata de frontend e
  `functions.php` enumera estilos para o editor, que aplica escopo aos seletores.
  Ao criar/reordenar um arquivo, atualizar ambas as listas na mesma ordem.
- O Header foi especificado como fixo, azul escuro, logo a esquerda, menu ao
  centro e busca a direita. O menu pretendido e um mega-menu com ate tres niveis
  e colunas/labels. Header e footer sao parts HTML, complementados por CSS e
  blocos dinamicos.
- O template de pagina com Hero/banner foi especificado com imagem destacada
  como fundo (cor primaria quando ausente), titulo editavel, altura original
  de 300px e controles de estilo incluindo formatacao de trechos. Verificar
  implementacao atual antes de alterar: requisitos evoluiram ao longo das
  sessoes e o template atual e dinamico.
- A estrutura `nimsb/hero` exibe noticias recentes ou selecao manual, fundo de
  imagem/video e carrossel. **Read more tem que reutilizar o botao core/padrao
  do tema** para que mudancas no componente sejam refletidas no Hero.
- Priorize blocos core quando adequados. O bloco Section customizado suporta
  alinhamento wide/full, anchor, cores, gradientes e espacamento; nao replique
  controles nativos sem uma necessidade de UX comprovada.

## 3. Stack, versoes e comandos

Versoes abaixo foram lidas dos arquivos rastreados, exceto quando identificadas
como observacao da workspace. Tags mutaveis e plugins instalados nao equivalem a
uma trava de versao de dependencia.

| Dependencia | Versao / certeza |
| --- | --- |
| WordPress core | 7.2 no `wp-includes/version.php` e tag Compose `wordpress:7.2-php8.5-apache`; versao efetiva no remoto nao confirmada. |
| PHP | 8.5 indicado pela tag da imagem; runtime efetivo remoto nao confirmado. |
| Node | Dockerfile compila o plugin em `node:22-alpine`. Shell consultado nesta workspace reportou Node 26.13.1; essa nao e a versao definida para o build de imagem. |
| Docker Compose | `!override` requer 2.24.4+ segundo README; nao ha pin no repo. CLI consultada nesta workspace reportou 5.7.0. |
| SCF | A integracao configura Local JSON e avisa quando SCF nao esta ativo. A copia instalada localmente reporta 6.9.11, mas o plugin e ignorado pelo Git e nao ha pin no repositorio; producao **a confirmar**. |
| ACF Pro | Diretorio tambem existe na instalacao local ignorada. Ativacao e compatibilidade com SCF **a confirmar**; nao usar ambos juntos sem teste. |
| Banco/cache | Compose usa `mysql:8.0` e `redis:alpine`; a tag Redis nao fixa versao exata. |
| `nimsb-blocks` | `@wordpress/scripts` 32.6.0, TypeScript 5.9.3, Swiper 14.5.0, `lucide-react`/`lucide-static` 1.94.0 no lockfile. PHP do plugin declara minimo 7.4 e WordPress minimo 6.6. |
| BrowserSync | 3.0.4 no lockfile; container usa Node 22. |
| WP-CLI | Servico usa imagem `wordpress:cli` sem tag/pin explicito. |

Comandos principais na raiz:

```sh
# Ambiente local; o override e carregado automaticamente.
docker compose up -d --build

# Plugin Gutenberg: instalar, build e watch.
cd wordpress/wp-content/plugins/nimsb-blocks
npm ci
npm run build
npm run start

# Verificacoes do plugin.
npm run lint:js
npm run lint:css
npm run typecheck

# WP-CLI, executado como servico Compose.
docker compose run --rm wpcli core version
docker compose run --rm wpcli plugin list
docker compose run --rm wpcli theme list

# BrowserSync opcional; carregar o profile antes de abrir localhost:3000.
docker compose --profile browser-sync up -d --build

# Producao Compose (nao confundir com o workflow de rsync).
docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build
```

O override local configura Xdebug na porta 9003 e phpMyAdmin; Mailhog usa o
profile `mailhog`. BrowserSync observa arquivos de tema e o `build/` do plugin,
nao mudancas gravadas no banco pelo Editor do Site. O servidor exige HTTPS via
proxy TLS conforme `DEPLOY.md`.

### Testes e validacao existentes

- Scripts do plugin: build, lint JS, lint CSS e TypeScript `--noEmit`; nao ha
  script `test` nem suite de unit/integration tests configurada.
- Novo tema: nao foi encontrada suite de testes PHP especifica. O codigo novo
  de PHP deve ser validado manualmente ou com ferramentas explicitas se
  instaladas; nao afirme que PHPCS cobre o tema novo.
- O tema legado `unl` possui scripts `composer run lint:wpcs`,
  `composer run lint:php`, `npm run lint:scss` e `npm run lint:js`. Sao
  configuracoes do tema legado, nao do novo tema.
- Nao foi executado build/lint nesta entrega, que altera somente documentacao.

## 4. Decisoes e contexto historico

### Decisoes registradas

1. **Dois temas coexistem:** manter `unl` e desenvolver o FSE em `nimsb`, sem
   substituicao implicita. Isso reduz risco para o site existente enquanto a
   nova estrutura e implementada.
2. **Responsabilidades separadas:** apresentacao, templates, integracoes de
   tema e blocos ligados ao tema ficam em `nimsb`; bloco generico/compartilhado
   e bundle partilhado ficam em `nimsb-blocks`. Aproveitar blocos core primeiro.
3. **SCF Local JSON:** campos e definicoes de post types/taxonomia no tema
   versionados em `acf-json/`, para que a configuracao nao exista apenas no
   banco. Nao desativar Local JSON. Ha avisos no admin para plugin ausente,
   JSON desabilitado, pasta sem escrita e limitacao de multisite.
4. **Taxonomia Research Areas:** pedido posterior esclareceu que somente
   Technology Platforms recebe a taxonomia, embora a descricao JSON esteja
   mais ampla. Confirmar e resolver essa divergencia conscientemente.
5. **Estilos reutilizaveis:** tokens e presets no `theme.json`; CSS dividido em
   arquivos por papel e importado num entrypoint. Manter cascata do editor e
   frontend.
6. **Hero Read more:** nao criar uma variante independente; gerar/reutilizar o
   bloco Button padrao para consistencia visual, inclusive quando o estilo
   padrao mudar.
7. **Conteudo e sites:** a auditoria de 10/12 e uma linha de base inicial do
   legado, nao um inventario validado do novo tema nem prova de migracao.

### Linha do tempo resumida

Datas e commits sao aproximados quanto a sequencia das conversas; mensagens
foram resumidas para nao depender do historico do chat.

| Data | Acoes/decisoes registradas | Evidencia |
| --- | --- | --- |
| 2026-12-10 | Auditoria inicial do site/tema legado, identidade visual, navegacao e conteudo; inicio do tema `nimsb`, tokens e estrutura base. Em seguida foram pedidos header fixo, controle de radius, integracao SCF/Local JSON, footer e padrao do botao. | `PROJECT_AUDIT.md`; commit `e22b446`; sessao de descoberta. |
| 2026-12-16 | Objetivo e separacao legado/novo reafirmados. JSONs SCF para Projects, Teams, Technology Platforms, Research Groups, News, Clippings e Associate Partners; foi corrigido que somente Technology Platforms teria Research Areas. Iniciada a implementacao do Hero. | `d7eb072`, `8745c88`, `c6c149b`; sessoes de CPT e Hero. |
| 2026-12-17 | Templates de pagina e sidebars; Swiper; refatoracao de CSS em arquivos; BrowserSync; mega-menu de ate tres niveis; suporte Lucide; titulo/banner dinamico com controles de estilo e formatacao selecionada; layout de containers. Xdebug/Dev Container ajustado para validacao PHP no editor. | `dcf2906`, `559d78a`, `6c2d1e2`, `275c59e`, `ff7eb56`, `d02ec32`. |
| 2026-12-17 | Foi pedido atualizar WordPress para 7.x sem perder dados; a arvore atual e os arquivos de configuracao agora indicam 7.2/PHP 8.5. Isso nao certifica que todos os ambientes foram atualizados sem perda; seguir backup/migracao documentados. | sessao de atualizacao; `wordpress/wp-includes/version.php`, `docker-compose.yaml`. |
| 2026-12-29 | Ajustes do Docker/ambiente e workflow; README passou a descrever build do plugin e operacao. Revisao do Hero em busca de fidelidade ao original, selecao de imagem/video e noticias, recorte de Read more e reducao de movimento. | `8a465a8` e `1a12875`; sessao Hero. |
| 2026-12-29 | Criados os documentos neutros para agentes, o handoff tecnico/historico e o adaptador do Copilot. Nenhum arquivo da aplicacao foi alterado. | `AGENTS.md`, `docs/AI_HANDOFF.md`, `.github/copilot-instructions.md`; comparacao com README, PROJECT_AUDIT, DEPLOY, Compose, tema/plugin, workflow, Git e sessoes locais. |

Na sessao do Hero, a resposta registrada relata que selecao/busca/ordenacao,
responsividade e pausa foram validadas; o video WebM nao reproduziu no navegador
de teste. Sao resultados daquela sessao, nao uma validacao repetida aqui.

## 5. Problemas, riscos e pontos a confirmar

### Deploy e ambientes

- **Divergencia de destino/tema ativo:** `DEPLOY.md` descreve uma instalacao
  limpa e termina orientando ativar `unl`; `.github/workflows/deploy.yml` roda
  em push a `main` e sincroniza apenas `themes/nimsb/`. README diz que o site
  atual nao e ativado nem substituido automaticamente. Confirmar qual ambiente
  representa o site real, qual tema deve estar ativo e qual processo de deploy e
  oficial antes de alterar/operar producao.
- **Plugin pode nao acompanhar o tema:** o workflow nao publica
  `nimsb-blocks`. O Dockerfile compila o plugin, mas `docker-compose.prod.yaml`
  monta a pasta `wordpress/wp-content/plugins` do host sobre a pasta da imagem;
  como `build/` e ignorado pelo Git, esse mount pode esconder os arquivos
  compilados. Testar build/ativacao do bloco numa instalacao limpa de producao
  ou corrigir o fluxo somente apos decidir qual e o deploy oficial.
- O workflow usa rsync com `--delete`; conferir rigorosamente destino e
  conteudo sincronizado. A configuracao SSH tambem desabilita
  `StrictHostKeyChecking`; avaliar a verificacao de host antes de considerar
  esse workflow adequado para producao.
- `DEPLOY.md` trata de instalacao limpa; nao e procedimento de migracao do banco
  existente. Antes de atualizar servidor, fazer backup verificavel do banco e
  dados persistentes, fora do repositorio; preservar `db_data`. Nunca usar
  `docker compose down -v`.

### SCF, ACF e permissao

- A workspace examinada possui diretorios de SCF 6.9.11 e ACF Pro, ambos
  ignorados pelo Git. O estado de ativacao nao foi consultado; compatibilidade
  e plugin efetivamente ativo ficam **a confirmar**.
- O repositorio nao fixa a versao do SCF nem instala esse plugin no Dockerfile.
  Confirmar como SCF chega a cada ambiente e manter versoes compativeis com
  WordPress/PHP em todos eles.
- No momento da inspecao, `acf-json/` tinha modo `2775`, owner `root:www-data`,
  e JSONs `664`, owner `root:www-data`. Isso aparenta permitir escrita ao
  grupo, mas nao prova as permissoes efetivas de todos os usuarios ou do mount
  de producao. Confirmar no processo PHP/servidor. `fix-permissions.sh` altera
  ownership/permissoes; entenda seu efeito antes de executa-lo.
- `docker-compose.prod.yaml` persiste a pasta `acf-json` por bind mount e
  `DEPLOY.md` pede que JSONs sejam versionados e levados junto ao deploy.

### Diferencas entre fonte, banco e auditoria

- O Editor do Site pode salvar templates/estilos no banco e sobrepor os
  arquivos. Antes de editar, identificar a origem efetiva e evitar sobrescrever
  alteracoes editoriais.
- `PROJECT_AUDIT.md` (10/12) descreve a instalacao/tema `unl`, incluindo ACF
  Pro, conteudo, cores e URLs observados no site legado. README atual descreve
  a arquitetura `nimsb` e WordPress 7.2. Use a auditoria como referencia
  historica, nao como estado atual; confirmar todos os detalhes visuais e de
  conteudo no ambiente de referencia.
- O texto de `research-areas` no JSON diz que a taxonomia e partilhada com
  varios tipos, mas `object_type` atual lista apenas `technology-platform`.
- A versao Video Light e licencas/fontes do site antigo e Typekit permanecem
  pendentes de confirmacao segundo a auditoria.
- O `CRONOGRAMA.MD` esta vazio na arvore observada; nao ha backlog de produto
  formal mantido nesse arquivo.

## 6. Backlog priorizado

1. **P0 - Resolver deploy/ambiente:** confirmar URL/servidor representado,
   tema ativo desejado, fluxo oficial (Compose ou Actions), e como o plugin
   compilado deve ser entregue. Testar num ambiente limpo antes de publicar.
2. **P1 - Confirmar SCF:** verificar plugins ativos, versoes efetivas em local e
   producao, compatibilidade SCF/ACF, sincronizacao Local JSON e permissoes nos
   mounts. Nao inferir estado pela existencia de diretorios.
3. **P1 - Confirmar e corrigir a descricao de Research Areas** para refletir
   que a associacao atual/pedida e somente Technology Platforms.
4. **P1 - Validacao funcional do Hero:** reproduzir o WebM em navegadores alvo;
   conferir opcoes image/video, latest/manual, lista vazia, ordenacao, links,
   controles de pause/play, navegacao por teclado, `inert` dos slides inativos
   e `prefers-reduced-motion`.
5. **P1 - Validacao editorial/acessibilidade:** testar templates do tema novo e
   bloqueios causados por templates salvos no banco; revisar cabecalho/menu em
   mobile, teclado, foco, contraste, titulos, imagens e nomes acessiveis.
6. **P2 - Planejar migracao de conteudo:** inventariar tipos, taxonomias,
   campos, menus, URLs/redirects e midia do legado; mapear conteudo e medir
   paridade. Nao assumir que os CPTs JSON significam migracao de conteudo.
7. **P2 - Confirmar fontes/licencas e estado real de producao**, incluindo
   versoes WordPress/PHP/SCF e o processo de backup/restore. Preparar testes de
   regressao quando o escopo funcional estiver definido.

**Ultimo trabalho em andamento no historico:** ajuste do bloco Hero para se
aproximar do Hero do site legado; a sessao terminou com observacoes de
validacao, incluindo WebM sem reproducao no navegador de teste. Nao ha mudancas
de aplicacao pendentes ou em andamento registradas no `git status` pre-edicao
desta documentacao.

## 7. Modelo de atualizacao de handoff

Acrescente uma entrada nova no topo desta secao a cada entrega relevante.
Registre apenas fatos e verificacoes realmente observados; use `a confirmar`
para incertezas.

| Data | Agente/Modelo | O que foi feito | Arquivos alterados | Decisoes novas | Verificacoes feitas | Pendencias/proximos passos |
| --- | --- | --- | --- | --- | --- | --- |
| 2026-12-30 | Antigravity / Gemini Neon | Adicionado suporte a itens de menu sem link para submenus e titulos de coluna do mega menu em `core/navigation-submenu` e `core/navigation-link`: variacoes priorizadas no QuickInserter (`+ Add block`: **Submenu (No link)** e **Mega Menu Column Title**), controles em `InspectorControls group="content"` (compativeis tanto com a barra lateral `Navigation` do Editor do Site quanto com o Inspetor do Editor de Blocos) para alternar modo sem link (`nimsbNoLink`), definir papel de titulo de coluna (`nimsbItemRole: 'column-title'`) e ajustar estilo individual (cor do texto, cor ativa/hover, familia de fonte, peso, transformacao, tamanho, espacamento de letras e espacamento inferior com preview ao vivo no canvas), reescrita semantica no frontend (`<button>` acessivel para submenu de nivel 1 sem link mantendo Interactivity API / hover / teclado e `<span>` nao clicavel para titulos de coluna e itens organizacionais) e destaque de `current-menu-item` / `current-menu-ancestor` no mega menu | `wordpress/wp-content/themes/nimsb/inc/navigation-enhancements.php`, `wordpress/wp-content/themes/nimsb/assets/js/navigation-editor.js`, `wordpress/wp-content/themes/nimsb/functions.php`, `wordpress/wp-content/themes/nimsb/assets/css/components/header-navigation.css`, `wordpress/wp-content/themes/nimsb/assets/css/blocks/navigation.css`, `docs/AI_HANDOFF.md` | Estender `core/navigation-submenu` e `core/navigation-link` (em vez de um bloco paralelo) para preservar nativamente `WP_Navigation_Block_Renderer::has_submenus()`, Interactivity API, aninhamento em 3 niveis (`ALLOWED_BLOCKS` do submenu core), `Add submenu link` no menu lateral e `current-menu-ancestor`; expor controles em `InspectorControls group="content"` porque o painel lateral `Navigation` do Editor do Site opera em `templateLock: "contentOnly"` (ocultando abas de estilo padrao); isolar variaveis CSS `--nimsb-nav-item-*` por item resetando-as em `.wp-block-navigation__submenu-container > .wp-block-navigation-item` para nunca vazar estilo do titulo da coluna para os links filhos | `node --check` passou em `navigation-editor.js`; script Node confirmou paridade dos 10 atributos entre PHP e JS, sincronia das 24 folhas entre `theme.css` e `add_editor_style()`, comportamento das regexes de reescrita HTML e sanitizacao CSS; `git status` confirmou `unl/` intacto; `php -l` e validacao visual/interativa no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar no Editor do Site (`Appearance -> Editor -> Navigation` e edicao do template part `Header`) e no frontend: insercao via `+ Add block`, edicao de texto/estilo dos titulos de coluna, abertura/fechamento do mega menu por hover/clique/teclado/Esc, estado `current-menu-ancestor` em pagina interna, menu mobile overlay e contraste/foco |
| 2026-12-30 | Antigravity / Gemini Neon | Definido estilo padrao de tipografia para todos os headings em `theme.json` (`styles.elements.heading.typography`: `letterSpacing: "2px"` e `textTransform: "uppercase"`) e expostos por padrao os controles de `letterSpacing` e `textTransform` no painel de Tipografia dos blocos `core/heading`, `core/post-title` e `core/query-title` via filtro `register_block_type_args` (`nimsb_expose_heading_typography_controls`) em `functions.php` | `wordpress/wp-content/themes/nimsb/theme.json`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Usar `styles.elements.heading.typography` em `theme.json` (em vez de CSS rigido) para que todos os `h1`–`h6` herdem `2px` e `uppercase` com especificidade de elemento, permitindo sobrescrita por bloco no editor e ajuste global em Estilos do Site; habilitar `letterSpacing` e `textTransform` em `__experimentalDefaultControls` para acesso direto no painel Tipografia | Validacao de JSON via Node (`JSON.parse`) em `theme.json`, revisao do `git diff` e conferencia estatica em `wordpress/wp-includes/class-wp-theme-json.php` e `block-editor.js`; `php -l` e verificacao visual no Editor/frontend do WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Conferir no Editor de Blocos/Site e no frontend: heranca de `2px` e `uppercase` em headings, sobrescrita individual (ex.: `Letter case: None` e outro `Letter spacing`), e se ha estilos globais salvos no banco sobrepondo `theme.json` |
| 2026-12-30 | Antigravity / Gemini Neon | Criada a categoria de blocos `nimsb-layout` (`NIMSB Layout`) no topo do inserter via `block_categories_all` (prioridade `20`, com `array_unshift` e deduplicacao) em `functions.php`, movidos todos os 12 blocos customizados do tema (`nimsb/hero`, `nimsb/page-title`, `nimsb/card`, `nimsb/lottie-icon`, `nimsb/team-members`, `nimsb/associate-partners`, `nimsb/footer-logos`, `nimsb/footer-social`, `nimsb/footer-copyright`, `nimsb/news-date`, `nimsb/news-back-link`, `nimsb/news-related`) para `nimsb-layout` tanto em JS quanto em PHP, e registrada a regra permanente em `AGENTS.md` | `wordpress/wp-content/themes/nimsb/functions.php`, `wordpress/wp-content/themes/nimsb/assets/js/{hero-block,page-title-block,card-block,lottie-icon-block,team-members-block,associate-partners-block,footer-blocks,news-date-block,news-single-blocks}.js`, `wordpress/wp-content/themes/nimsb/inc/{hero-block,page-title-block,card-block,lottie-icon-block,team-members-block,associate-partners-block,footer-blocks,news-archive,news-single}.php`, `AGENTS.md`, `docs/AI_HANDOFF.md` | Todos os blocos customizados do tema `nimsb` passam a usar a categoria `nimsb-layout` (`NIMSB Layout`) no topo do inserter (prioridade 20 garante ficar acima inclusive de categorias registradas em prioridade 10 por plugins como `nimsb-blocks`); blocos auxiliares com `inserter: false` mantiveram `inserter: false` | `node --check` passou nos 9 arquivos JS de blocos do tema; `grep` confirmou 100% das definicoes PHP e JS em `nimsb-layout`; `php -l` e conferencia visual no inserter do WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Confirmar no inserter do Editor de Blocos/Site que a secao **NIMSB Layout** aparece no topo listando os blocos visiveis do tema |
| 2026-12-30 | Antigravity / Gemini Neon | Criado o bloco dinamico `nimsb/associate-partners` no tema `nimsb` para exibicao de instituicoes do CPT `associate-partner`, fiel aos cards `.coordination-institutions__card` de `https://nimsb.unl.pt/leadership-organization/` (`unl/page-leadership-organization.php`): caixa quadrada `1:1` (`background: #1b50cc`, `border: 1px solid #ffffff`, `border-radius: 30px`, `padding: 1rem`) com logo centralizado (`object-fit: contain`), pill arredondada inferior (`background: #f3f3f3`, `border-radius: 9999px`, `color: #0047d4`, caixa alta, `letter-spacing: 0.08em`), selecao manual ordenada ou listagem automatica, grid responsivo (1 a 6 colunas, padrao 4), controle de cores do card/pill/hover e suporte a link externo (campo SCF `link`), permalink do post ou sem link | `wordpress/wp-content/themes/nimsb/inc/associate-partners-block.php`, `wordpress/wp-content/themes/nimsb/assets/js/associate-partners-block.js`, `wordpress/wp-content/themes/nimsb/assets/css/blocks/associate-partners.css`, `wordpress/wp-content/themes/nimsb/assets/css/theme.css`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Bloco criado no tema `nimsb` seguindo o mesmo padrao de `nimsb/team-members`; `assets/css/blocks/associate-partners.css` inserido logo apos `blocks/team-members.css` em `theme.css` e `add_editor_style()`; link externo lido de `get_field('link', $id)` com fallback para `get_post_meta` e validacao estrita de esquema `http`/`https`, preservando `target="_blank" rel="noopener noreferrer"` configuravel | `node --check` passou em `associate-partners-block.js`; script Node confirmou sincronia exata das 24 folhas entre `theme.css` e `add_editor_style()` e paridade dos 19 atributos entre PHP e JS; `git status` confirmou `unl/` intacto; `php -l` e teste visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar no Editor e frontend com registros reais de `associate-partner` (alinhamento de logos variados, cores customizadas, hover/foco por teclado e `prefers-reduced-motion`); observar que `group_6a71e6aa39842.json` em `nimsb/acf-json/` atualmente possui apenas o campo `member` (enquanto no legado `unl` havia tambem o campo URL `link` — adicionar o campo `link` no SCF se desejar links externos por parceiro) |
| 2026-12-30 | Antigravity / Gemini Neon | Criado o bloco dinamico `nimsb/team-members` no tema `nimsb` para exibicao de membros do CPT `teams`, fiel aos cards e modal de `https://nimsb.unl.pt/leadership-organization/` (`unl/page-leadership-organization.php` e `unl/style.css`): selecao manual ordenada (com busca/paginacao/reordenacao) ou listagem automatica (`title`/`menu_order`/`date`), grid responsivo configuravel (1 a 4 colunas), presets de cor (`Lilac` `#DDB5FA` / texto `#5462E6` / hover `#FFFFFF` e `Secondary Blue` `#5462E6` / texto `#FFFFFF` / hover `#DDB5FA`) alem de personalizacao completa de cores de card e modal, foto quadrada 1:1 (container `.nimsb-team-card__media` com `aspect-ratio: 1 / 1` + `img` `width: 100%; height: 100%; object-fit: cover` imune aos atributos HTML `width`/`height` do WordPress) em escala de cinza opcional com fallback de avatar (`male`/`female`/`group`), tipografia `Video Light`, icone `+` arredondado, e modal `<dialog>` nativo (`800px`, `border-radius: 20px`, scrollbar estilizada, gradiente sticky de fade-out no rodape, foto `180x180`, links de contato ORCID/Email/LinkedIn/CienciaVitae e variacao aleatoria dos 6 padroes SVG `pattern-1.svg`..`pattern-6.svg` copiados para o novo tema) | `wordpress/wp-content/themes/nimsb/inc/team-members-block.php`, `wordpress/wp-content/themes/nimsb/assets/js/team-members-block.js`, `wordpress/wp-content/themes/nimsb/assets/js/team-members.js`, `wordpress/wp-content/themes/nimsb/assets/css/blocks/team-members.css`, `wordpress/wp-content/themes/nimsb/assets/css/theme.css`, `wordpress/wp-content/themes/nimsb/functions.php`, `wordpress/wp-content/themes/nimsb/assets/images/patterns/pattern-{1..6}.svg`, `wordpress/wp-content/themes/nimsb/assets/images/avatars/*`, `wordpress/wp-content/themes/nimsb/assets/images/icons/*`, `docs/AI_HANDOFF.md` | Bloco criado no tema `nimsb` seguindo `hero`/`card`/`lottie-icon`; usado `<dialog>` nativo com `showModal()` e JS vanilla (`assets/js/team-members.js`) sem dependencia de Bootstrap, com randomizacao dos 6 padroes em PHP e re-sorteio no cliente ao abrir o modal (evitando repeticao consecutiva e resistindo a cache de pagina); `assets/css/blocks/team-members.css` inserido logo apos `blocks/lottie-icon.css` em `theme.css` e `add_editor_style()`; leitura dos campos SCF (`role`, `avatar`, `orcid`, `email`, `linkedin`, `cienciavitae`) com fallback seguro para `get_post_meta` e guarda contra recursao em `the_content` | `node --check` passou em `team-members-block.js` e `team-members.js`; script Node confirmou sincronia exata das 23 folhas entre `theme.css` e `add_editor_style()`, paridade dos 20 atributos entre PHP e JS e presenca dos 6 arquivos `pattern-{1..6}.svg`; `git status` confirmou `unl/` intacto; `php -l` e teste visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar o bloco no Editor do Site/Posts e no frontend com membros reais do CPT `teams` (presets Lilac e Secondary Blue, cores customizadas, hover, abertura/fechamento do modal por clique/backdrop/Esc/teclado, scroll longo com fade-out, variacao aleatoria dos 6 padroes, fallback de avatar, links de contato, contraste e `prefers-reduced-motion`) |
| 2026-12-29 | Antigravity / Gemini Neon | Criado o template FSE `templates/single-news.html` para posts individuais do CPT `news`, fiel ao layout de `https://nimsb.unl.pt/news/nova-imsb-achieves-research-funding-success-rate-nearly-twice-the-national-average-in-fct-2025-call/` (`unl/single-news.php` e `unl/css/single-news.css`): imagem destacada hero (`1920x650`, `border-radius: 30px`, espacamento de `10rem` do topo / `3.75rem` abaixo do header fixo, `margin-bottom: 2.5rem`), cabecalho `max-width: 900px` com titulo `Video Light` `2.5rem` azul primario e data em caixa alta (`d F, Y`, `0.8rem`, opacidade `0.7`), corpo `core/post-content` em largura `.container` com texto azul, botao pill dinamico `Back to news and events` com chevron invertido (`nimsb/news-back-link`) e faixa full-bleed azul primario com 4 noticias relacionadas recentes excluindo a atual (`nimsb/news-related`, 4 colunas desktop / 2 tablet / 1 mobile com slider nativo scroll-snap e setas prev/next) | `wordpress/wp-content/themes/nimsb/templates/single-news.html`, `wordpress/wp-content/themes/nimsb/assets/css/templates/single-news.css`, `wordpress/wp-content/themes/nimsb/inc/news-single.php`, `wordpress/wp-content/themes/nimsb/assets/js/news-single-blocks.js`, `wordpress/wp-content/themes/nimsb/assets/js/news-related-slider.js`, `wordpress/wp-content/themes/nimsb/assets/css/theme.css`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Usados blocos core para hero (`core/post-featured-image`), titulo (`core/post-title`), data (`core/post-date`) e conteudo (`core/post-content`), combinados com `nimsb/news-back-link` (resolve `get_post_type_archive_link('news')`) e `nimsb/news-related` (exclui post atual, honra SCF `list_image` com fallback para imagem destacada e usa slider scroll-snap + JS vanilla sem dependencia de Flickity/plugin); `templates/single-news.css` sincronizado no final da cascata em `theme.css` e `add_editor_style()` | `node --check` passou em `news-single-blocks.js` e `news-related-slider.js`; validacao automatica via Node confirmou balanceamento e JSON valido de `templates/single-news.html` e sincronia exata das 22 folhas entre `theme.css` e `add_editor_style()`; revisao estatica de `inc/news-single.php` e `git status`; `php -l` e validacao visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar uma noticia real com e sem imagem destacada em desktop, tablet (`<= 991px`) e mobile (`<= 575px`) no WordPress local e no Editor do Site (confirmando ausencia de copia no banco sobrepondo `single-news.html`, setas/swipe do carrossel de relacionadas, contraste/foco por teclado e `prefers-reduced-motion`) |
| 2026-12-29 | Antigravity / Gemini Neon | Criado o template FSE `templates/archive-news.html` para o archive do CPT `news`, fiel ao layout e proporcoes de `https://nimsb.unl.pt/news/` (`unl/archive-news.php` e `posts-cards-list.php`): fundo branco, offset de `100px` para o header fixo, titulo `News and Events` em `Video Light` `2.5rem` azul primario, grid responsivo de 1/2/3 colunas (`768px`/`1200px`, `row-gap: 1.8rem`, `column-gap: 2rem`, 9 posts por pagina), cards `#004fd1` com `border-radius: 50px`, imagem quadrada 1:1 (`560x560` + suporte a campo SCF `list_image` e placeholder quando ausente), faixa vertical de data (`nimsb/news-date`) acoplada a base da imagem com cores alternadas (`#00FFE8` nos impares e `#DDB5FA` nos pares, tambem aplicadas aos titulos), resumo de 26 palavras em branco e paginacao circular (`Prev` / numeros / `Next`) | `wordpress/wp-content/themes/nimsb/templates/archive-news.html`, `wordpress/wp-content/themes/nimsb/assets/css/templates/archive-news.css`, `wordpress/wp-content/themes/nimsb/inc/news-archive.php`, `wordpress/wp-content/themes/nimsb/assets/js/news-date-block.js`, `wordpress/wp-content/themes/nimsb/assets/css/theme.css`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Usados blocos core (`core/query`, `core/post-template`, `core/post-featured-image`, `core/post-title`, `core/post-excerpt`, `core/query-pagination`, `core/query-no-results`) combinados com o bloco dinamico `nimsb/news-date` (`inserter: false`) para renderizacao semantica `<time>` com dia/mes/ano empilhados no frontend e editor; `pre_get_posts` forca `posts_per_page = 9` em `is_post_type_archive('news')`; `render_block_core/post-featured-image` preserva fallback `list_image` e placeholder proporcional; `templates/archive-news.css` adicionado ao final da cascata em `theme.css` e `add_editor_style()` | `node --check` passou em `assets/js/news-date-block.js`; validacao automatica via Node confirmou balanceamento de todos os blocos e JSON de `templates/archive-news.html` e sincronizacao exata das 21 folhas entre `theme.css` e `add_editor_style()`; revisao estatica de `inc/news-archive.php` e `git status`; `php -l`, inspecao no navegador (Chrome DevTools indisponivel) e teste visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar `/news/` e `/news/page/2/` no WordPress local e no Editor do Site (incluindo confirmar se ha template salvo no banco sobrepondo `archive-news.html`, conferir alternancia visual de cores, cards sem imagem, `list_image`, contraste/foco por teclado e `prefers-reduced-motion`) |
| 2026-12-29 | Antigravity / Gemini Helium | Criado o bloco dinamico `nimsb/lottie-icon` (`LottieIcon`) no tema `nimsb`, fiel ao `.lottie-hover-trigger` da secao What We Do do tema legado `unl` (quadrado arredondado com proporcao fixa `padding: 25%`, `radius: 25%`, icone interno 1:1, conector vertical `height: size/3` e pill arredondada `Video Light` com `letter-spacing: 2px`). Suporta caminho/URL ou biblioteca de midia para `.json` e `.lottie` via `@lottiefiles/dotlottie-wc`, tamanho proporcional do icone, texto editavel inline/inspector, tag HTML do rotulo, cor do elemento (borda/conector/texto), velocidade/loop/modo (`hover`/`autoplay`), link manual ou selecao de post (`Post type > Content`), `anchor`/`className` e `prefers-reduced-motion` | `wordpress/wp-content/themes/nimsb/inc/lottie-icon-block.php`, `wordpress/wp-content/themes/nimsb/assets/css/blocks/lottie-icon.css`, `wordpress/wp-content/themes/nimsb/assets/js/lottie-icon.js`, `wordpress/wp-content/themes/nimsb/assets/js/lottie-icon-block.js`, `wordpress/wp-content/themes/nimsb/assets/css/theme.css`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Bloco criado no tema `nimsb` seguindo `hero`/`page-title`/`card` (sem build step e publicado junto com o tema no workflow atual); player `@lottiefiles/dotlottie-wc` carregado via `wp_register_script_module` no frontend e injetado no `ownerDocument` do canvas no editor iframe (`apiVersion: 3`); upload de `.json` e `.lottie` liberado apenas para `manage_options`; CSS adicionado em `assets/css/blocks/lottie-icon.css` e sincronizado logo apos `blocks/hero.css` em `theme.css` e `add_editor_style()` | `node --check` passou em `assets/js/lottie-icon.js` e `assets/js/lottie-icon-block.js`; revisao estatica dos seletores, sanitizacao e proporcoes com base em `unl/section-parts/content-what-we-do.php` e na imagem de referencia; `php -l`, carregamento de CDN e teste visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell e sandbox sem rede) | Validar no Editor do Site e frontend com arquivos `.json` e `.lottie` reais (incluindo upload na Biblioteca de Midia, hover/foco, `prefers-reduced-motion`, link manual/post e contraste de cor); considerar fixar a versao exata de `@lottiefiles/dotlottie-wc` em `NIMSB_DOTLOTTIE_WC_URL` apos validar em navegador |
| 2026-12-29 | Antigravity / Gemini Helium | Removidos os patterns core e remotos (WordPress.org) do editor no tema `nimsb`, mantendo suporte a patterns proprios do tema (`patterns/*.php` / `register_block_pattern`) e patterns criados no editor (`wp_block`) | `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | `remove_theme_support('core-block-patterns')` em `nimsb_theme_setup()` e `add_filter('should_load_remote_block_patterns', '__return_false')`; categorias core nao foram desregistradas para nao bloquear uso futuro de slugs padrao | Conferidos os pontos de registro em `wordpress/wp-includes/block-patterns.php` e `WP_REST_Block_Patterns_Controller`; nenhum `register_block_pattern(` encontrado em `wordpress/wp-content/plugins/`; `php -l` e verificacao no editor WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Validar no Editor do Site/Posts que nenhum pattern generico aparece no inserter; se algum plugin futuro registrar patterns indesejados, avaliar filtro adicional em `init` com prioridade tardia |
| 2026-12-29 | Antigravity / Gemini Helium | Criado o bloco dinamico `nimsb/card` no tema `nimsb` com arquitetura extensivel de estilos (`cardStyle` + variations), atributos comuns (link URL/target/rel/title/aria-label, `anchor`/ID e `className`/classes), fonte manual ou selecao de post existente (CPTs REST), e primeiro estilo `call-card` fiel ao `.call__card--link` do tema legado `unl` com imagem arredondada, box azul padrao do tema e cores de fundo/texto editaveis | `wordpress/wp-content/themes/nimsb/inc/card-block.php`, `wordpress/wp-content/themes/nimsb/inc/card-block.css`, `wordpress/wp-content/themes/nimsb/assets/js/card-block.js`, `wordpress/wp-content/themes/nimsb/functions.php`, `docs/AI_HANDOFF.md` | Bloco criado no tema `nimsb` seguindo `hero`/`page-title` (escolha do usuario); CSS mantido temporariamente em `inc/card-block.css` e carregado via `register_block_type` (`style`/`editor_style`) por permissao `nobody:nogroup` em `assets/css/blocks/` e `theme.css`; hover `#00FFE8` desativado quando o usuario define cores customizadas | `node --check` passou em `assets/js/card-block.js`; revisao estatica e `git status`; `php -l` e verificacao visual/funcional no WordPress nao executados (`php` e `docker` indisponiveis neste shell) | Ao ajustar permissoes de `assets/css/blocks/` e `theme.css`, mover `inc/card-block.css` para `assets/css/blocks/card.css` e sincronizar em `theme.css` / `add_editor_style()`; validar o bloco no Editor do Site e frontend (manual, post, cores, link `_blank`, teclado e `prefers-reduced-motion`); manter `hero.css` (alteracao previa) preservado |
| 2026-12-29 | Antigravity / Gemini Helium | Removido o botao play/pause do markup/CSS do bloco Hero e refinados os indicadores (centralizados, sem border/outline, estilo pill no slide ativo) | `wordpress/wp-content/themes/nimsb/inc/hero-block.php`, `wordpress/wp-content/themes/nimsb/assets/css/blocks/hero.css`, `docs/AI_HANDOFF.md` | Hero sem botao manual de play/pause (mantendo pausa por `prefers-reduced-motion`, hover, foco e `visibilitychange`); indicadores em pill `#00ffe5` sem border/outline | Revisao estatica e `git diff`; `assets/js/hero.js` nao foi editado por permissao (`nobody:nogroup`), mas trata `pauseButton` ausente com guarda; verificacao visual/sintaxe PHP no WordPress nao executada | Ajustar permissoes se desejar remover codigo morto de `pauseButton` em `assets/js/hero.js`; avaliar impacto WCAG 2.2.2 e 2.4.7; manter validacao WebM do Hero pendente |
| 2026-12-29 | Antigravity / Gemini Helium | Removido o bloco `core/post-title` do template `page-full-width` e a regra CSS correspondente agora sem uso | `wordpress/wp-content/themes/nimsb/templates/page-full-width.html`, `wordpress/wp-content/themes/nimsb/assets/css/templates/full-width.css`, `docs/AI_HANDOFF.md` | `page-full-width` renderiza apenas header, `<main>` com `post-content` e footer; o `h1` deve ser incluido no conteudo da pagina | Revisao estatica e `git diff`; verificacao visual no WordPress nao executada (sem `docker`/`php` neste shell) | Confirmar no Editor do Site se ha copia salva no banco sobrepondo `page-full-width`; manter P0 (deploy) e P1 (SCF/research-areas/Hero) pendentes |
| AAAA-MM-DD | a informar | resumo objetivo | caminhos relativos | decisao ou `nenhuma` | comandos/resultados ou `nao executado` | item e dono, se conhecido |


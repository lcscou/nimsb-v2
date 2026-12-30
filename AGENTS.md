# Guia de contribuicao para agentes

Estas regras sao independentes de ferramenta ou provedor. Leia este arquivo e
[docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) antes de editar; o segundo descreve o
estado e o historico conhecidos, nao substitui a verificacao do codigo atual.

## Projeto e arquitetura

- O objetivo e reconstruir nimsb.unl.pt como um tema WordPress FSE, preservando
  o tema classico existente.
- `wordpress/wp-content/themes/unl/` e o tema legado. Nao o altere nem o
  substitua sem pedido explicito.
- `wordpress/wp-content/themes/nimsb/` e o novo Block Theme: `theme.json`,
  templates e parts HTML, PHP de integracao, CSS e JavaScript.
- `wordpress/wp-content/plugins/nimsb-blocks/` contem blocos e dependencias
  partilhadas de blocos; funcionalidades especificas do tema podem permanecer
  no tema quando ja seguem esse padrao.
- A migracao integral do conteudo do site legado nao esta confirmada. Nao
  presuma que os dados locais, de producao e do tema novo estao sincronizados.

## Stack confirmada no repositorio

| Componente | Versao / estado |
| --- | --- |
| WordPress | 7.2 (`wordpress/wp-includes/version.php` e imagem Compose) |
| PHP | 8.5 na imagem `wordpress:7.2-php8.5-apache` |
| Node para build Docker | 22 (`node:22-alpine`) |
| Docker Compose | 2.24.4 ou posterior e necessario por `!override`; versao nao fixada |
| Secure Custom Fields (SCF) | Local JSON e integracao presentes; versao nao fixada no repositorio. A copia instalada nesta workspace reporta 6.9.11 |
| `@wordpress/scripts` | 32.6.0 no lockfile de `nimsb-blocks` |
| TypeScript / Swiper / Lucide | 5.9.3 / 14.5.0 / 1.94.0 no lockfile |
| BrowserSync | 3.0.4 no lockfile |

SCF, ACF Pro e outros plugins instalados na workspace nao sao dependencias
versionadas do projeto. A presenca de ambos no disco nao confirma quais estao
ativos; nao ative SCF e ACF juntos sem verificar compatibilidade. Versoes
efetivas de producao devem ser confirmadas antes de atualizar ou depurar.

## Desenvolvimento e verificacao

Na raiz, o Compose carrega `docker-compose.override.yaml` automaticamente:

```sh
docker compose up -d --build
```

- WordPress: `http://localhost` (ou a porta local configurada).
- WP-CLI: `docker compose run --rm wpcli <comando-wp>`, por exemplo
  `docker compose run --rm wpcli core version`.
- Xdebug local: habilitado pelo override, escuta na porta 9003. No VS Code,
  reabra no Dev Container e inicie **Listen for Xdebug**.
- BrowserSync opcional: `docker compose --profile browser-sync up -d --build`;
  interface local na porta 3000. Ajuste `BROWSERSYNC_SITE_URL` quando a URL do
  WordPress nao for a padrao.
- O bind mount local usa o codigo do host. Antes de abrir o editor/buildar o
  plugin pela primeira vez:

```sh
cd wordpress/wp-content/plugins/nimsb-blocks
npm ci
npm run build
```

Use `npm run start` para observar e recompilar. Verificacoes do plugin:
`npm run lint:js`, `npm run lint:css` e `npm run typecheck`. Nao ha suite de
testes automatizados declarada para o novo tema/plugin. O tema legado `unl`
tem scripts Composer/Node proprios; eles nao validam o tema `nimsb`.

Deploy documentado do stack Compose:

```sh
docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build
```

O workflow `.github/workflows/deploy.yml` e diferente: em push para `main`,
usa rsync para publicar somente o diretorio do tema `nimsb`. Confirme o destino,
o tema que deve estar ativo e a disponibilidade do plugin antes de qualquer
deploy. Consulte [docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) para a divergencia
entre esse workflow e `DEPLOY.md`.

## Convencoes obrigatorias

- Mantenha CSS do tema em `assets/css/`, organizado em `global`, `blocks`,
  `components` e `templates`. Preserve esta ordem de imports em `theme.css` e a
  mesma cascata na lista de `add_editor_style()` em `functions.php`:
  `global.css`; `blocks/button.css`; `components/header.css`;
  `components/header-navigation.css`; `components/header-search.css`;
  `components/footer.css`; `blocks/footer-logos.css`;
  `blocks/footer-social.css`; `blocks/footer-copyright.css`;
  `blocks/navigation.css`; `global/reduced-motion.css`; `blocks/hero.css`;
  `templates/shared.css`; `templates/default.css`; `templates/wide.css`;
  `templates/narrow.css`; `templates/full-width.css`; `templates/hero.css`;
  `templates/sidebar.css`.
- `theme.json` e a fonte dos tokens de editor: paleta NIMSB, tipografia,
  espacamento, layout, raios e controles. Reutilize tokens e presets em vez de
  duplicar valores sem necessidade. Layout atual: conteudo 760px e wide/container
  1320px; `.container-fluid` ocupa toda a largura e os containers usam gutters
  horizontais de 0.75rem.
- Preserve o formato WordPress dos templates/parts (`templates/*.html`,
  `parts/*.html`) e o uso de PHP para integracoes dinamicas do tema. Prefira
  blocos core quando satisfazem o caso; crie blocos NIMSB para comportamento ou
  edicao que os blocos core nao oferecem. Todos os blocos customizados do tema
  `nimsb` devem ser registrados na categoria `nimsb-layout` (`NIMSB Layout`,
  posicionada no topo do inserter via `block_categories_all` em `functions.php`),
  tanto em PHP (`register_block_type`) quanto em JS (`registerBlockType`).
- Siga os prefixos existentes (`nimsb_` em PHP, `nimsb/` em blocos e
  `nimsb-` em classes/handles), nomes de arquivo em kebab-case e text domains
  `nimsb` / `nimsb-blocks`. Identificadores e codigo em ingles; a interface do
  site e as traducoes seguem o idioma do conteudo; a documentacao atual e
  predominantemente em portugues.
- SCF Local JSON deve permanecer ativo em
  `wordpress/wp-content/themes/nimsb/acf-json/`. Versione os JSONs alterados,
  confira gravacao pelo utilizador PHP e sincronize os arquivos com `theme.css`
  / `functions.php` conforme aplicavel. O nome `acf-json` e intencional mesmo
  com SCF.
- Siga as APIs e padroes WordPress para escapar saida, sanitizar/validar entrada,
  verificar capacidades e traduzir texto. Nao introduza segredos ou dados
  privados.
- Projete e verifique acessibilidade: semantica, nomes acessiveis, teclado,
  foco visivel, contraste, estados e `prefers-reduced-motion`. A conformidade
  WCAG precisa ser avaliada; nao a presuma.
- Mantenha commits pequenos e com mensagem clara sobre a mudanca. Nao reescreva
  historico nem inclua arquivos gerados ou credenciais por conveniencia.

## Restricoes e protocolo de trabalho

- **Nunca** execute `docker compose down -v`: isso remove o volume persistente
  do banco. Preserve tambem uploads e dados existentes.
- **Nunca** substitua, altere ou migre `unl` sem pedido explicito.
- **Nunca** ative SCF e ACF em conjunto sem verificar compatibilidade.
- **Nunca** versione `.env`, senhas, tokens, chaves privadas, backups ou
  conteudo de `.env`; use apenas nomes de variaveis e exemplos ficticios.
- Nao assuma que arquivos do tema sao a versao ativa: templates e estilos
  salvos no banco pelo Editor do Site podem sobrepor os arquivos do tema.
  Verifique qual fonte esta sendo editada.
- Antes de editar, leia `git status` e `git diff`; preserve mudancas existentes,
  mantenha o escopo solicitado e nao reverta trabalho alheio.
- Ao concluir uma mudanca relevante, atualize
  [docs/AI_HANDOFF.md](docs/AI_HANDOFF.md) com o que mudou, decisoes,
  verificacoes e pendencias. Nao declare verificacoes que nao executou.

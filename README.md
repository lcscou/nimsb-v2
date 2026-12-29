[https://mediumorchid-capybara-348184.hostingersite.com](https://mediumorchid-capybara-348184.hostingersite.com)

## Docker Compose

### Ambiente local

O `docker-compose.override.yaml` e carregado automaticamente pelo Compose e configura o ambiente local: monta o codigo, habilita o Xdebug e inicia o phpMyAdmin. O Mailhog e opcional e usa um perfil.

```sh
docker compose up -d --build
```

- WordPress: http://localhost
- phpMyAdmin: http://localhost:8081

#### PHP IntelliSense e depuracao no VS Code

Abra o projeto no VS Code e execute **Dev Containers: Reopen in Container**. A configuracao em `.devcontainer/devcontainer.json` inicia os servicos do Compose e usa o PHP 8.5 da imagem WordPress, os arquivos em `/var/www/html` e o Xdebug.

As extensoes recomendadas sao Intelephense e PHP Debug. Para iniciar a depuracao, escolha **Listen for Xdebug** em **Run and Debug** e use a porta `9003`.

Para iniciar tambem o Mailhog:

```sh
docker compose --profile mailhog up -d --build
```

Por padrao, o build usa `wordpress:7.2-php8.5-apache` (PHP 8.5). Para sobrescrever a imagem, defina `WORDPRESS_IMAGE` no `.env` local ou no `.env.production`. Se escolher outra tag, confirme que ela tambem usa PHP 8.5 para manter a mesma versao nos ambientes. Reconstrua os containers para aplicar a mudanca.

#### Atualizar uma instalacao local existente para 7.2

Faca um backup do banco e dos arquivos de `wordpress/wp-content/` antes de atualizar. Guarde o backup fora do repositorio, em local seguro. Execute os comandos abaixo no Bash; `pipefail` impede que uma falha no dump seja confundida com um backup valido.

```bash
set -eo pipefail
umask 077
docker compose exec -T db sh -c 'exec mysqldump --single-transaction --quick --routines --triggers -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$HOME/nimsb-db-before-7.2.sql.gz"
gzip -t "$HOME/nimsb-db-before-7.2.sql.gz"
docker compose up -d --build wordpress
docker compose run --rm wpcli core update --version=7.2
docker compose run --rm wpcli core verify-checksums
docker compose run --rm wpcli core update-db
```

O bind mount de `wordpress/` preserva o core antigo mesmo depois do rebuild, por isso o `core update` e necessario. O volume `db_data` nao deve ser removido; nunca use `docker compose down -v`. Em caso de falha, restaure o banco e os arquivos do backup juntos.

As portas locais podem ser alteradas por variaveis de ambiente ou em um arquivo `.env` na raiz do projeto: `WORDPRESS_PORT` (padrao `80`), `PHPMYADMIN_PORT` (padrao `8081`) e `MAILHOG_PORT` (padrao `8025`). As credenciais locais do banco tambem podem ser personalizadas com `WORDPRESS_DB_NAME`, `WORDPRESS_DB_USER`, `WORDPRESS_DB_PASSWORD` e `MYSQL_ROOT_PASSWORD` (os padroes sao `wordpress`, `wordpress`, `wordpress` e `root`). Exemplo:

```env
WORDPRESS_PORT=8080
PHPMYADMIN_PORT=8082
MAILHOG_PORT=8026
WORDPRESS_DB_PASSWORD=uma-senha-local
MYSQL_ROOT_PASSWORD=outra-senha-local
```

O Compose nao interpreta `MAILHOG=true|false` como condicional no YAML; use `--profile mailhog` para ativa-lo ou omita o perfil para deixa-lo parado. A tag `!override` usada para substituir a porta do WordPress requer Docker Compose 2.24.4 ou posterior.

### Tema e plugin de blocos

A nova arquitetura fica separada do tema `unl` existente: o tema `nimsb` implementa o Block Theme e o plugin `nimsb-blocks` concentra os blocos. O site atual nao e ativado nem substituido automaticamente.

Como o ambiente local monta `wordpress/` do host, gere os arquivos do plugin antes de abrir o editor:

```sh
cd wordpress/wp-content/plugins/nimsb-blocks
npm ci
npm run build
```

Durante o desenvolvimento, use `npm run start` para recompilar ao alterar os fontes. O build Docker de producao usa Node 22 para compilar o plugin e inclui seus assets na imagem.

#### Atualizacao automatica no navegador

Inicie o BrowserSync opcional junto ao ambiente local:

```sh
docker compose --profile browser-sync up -d --build
```

Abra http://localhost:3000. O BrowserSync recarrega a pagina ao alterar CSS, templates HTML, PHP, JavaScript ou JSON do tema `nimsb` e os arquivos compilados do plugin `nimsb-blocks`. Para alteracoes no codigo-fonte do plugin, mantenha tambem `npm run start` ativo na pasta do plugin. A porta pode ser alterada com `BROWSERSYNC_PORT` no `.env` local. Por padrao, o servico espera que a URL configurada no WordPress seja `http://localhost` na porta `WORDPRESS_PORT`; se for diferente, defina `BROWSERSYNC_SITE_URL` com essa URL. Para parar apenas o BrowserSync, execute `docker compose --profile browser-sync stop browser-sync`. O servico nao faz parte do ambiente de producao.

O BrowserSync observa arquivos, nao alteracoes feitas no banco pelo editor do site. Templates personalizados e salvos no editor podem sobrepor os arquivos do tema.

Os estilos do tema ficam em `wordpress/wp-content/themes/nimsb/assets/css/`, separados entre globais, blocos, componentes e templates. O arquivo `theme.css` importa os estilos do site em ordem; ao adicionar ou reordenar arquivos, atualize tambem a lista de `add_editor_style()` em `functions.php`, para manter os mesmos estilos e a mesma cascata no editor.

#### Bloco Hero

No bloco **Hero**, escolha uma imagem ou video da biblioteca como fundo. Em **News**, use as tres noticias publicadas mais recentes ou escolha noticias manualmente pela lista pesquisavel; use as setas para definir a ordem. Uma selecao manual vazia nao exibe noticias. Cada slide usa o titulo, a imagem destacada e, quando informado, o resumo da noticia. Noticias nao publicadas deixam de aparecer no site.

O link de cada slide usa o botao padrao do WordPress com o chevron do tema; o recorte acompanha o tamanho do botao. O video e o carrossel podem ser pausados pelo controle junto aos indicadores. A reproducao automatica fica desativada quando o visitante prefere movimento reduzido.

#### Campos personalizados (SCF)

Instale e ative o plugin [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/). O tema exibe um aviso administrativo quando o SCF nao esta ativo. Advanced Custom Fields e SCF nao devem ser ativados juntos sem antes verificar a compatibilidade.

O Local JSON do SCF salva automaticamente os grupos de campos editados em `wordpress/wp-content/themes/nimsb/acf-json/` e carrega os arquivos dessa pasta. A pasta e seus arquivos JSON precisam ser gravaveis pelo usuario do processo WordPress; o tema avisa se a pasta nao estiver gravavel, e o SCF informa falhas de gravacao individuais. Nao desative o Local JSON.

Versione os arquivos JSON gerados no Git. Em outros ambientes, os grupos sao carregados a partir dos arquivos; quando necessario, use a opcao de sincronizacao na interface do SCF para atualizar o banco de dados. Alteracoes feitas antes da ativacao do Local JSON precisam ser salvas novamente na interface para gerar seus arquivos.

Em multisite, por seguranca, apenas super administradores podem gravar o Local JSON na pasta compartilhada do tema. Edicoes feitas por outros administradores nao serao sincronizadas nessa pasta.

O rodape usa os campos **Global > Footer > Logos** e **Social Medias**. Em cada logo, informe nome, imagem e, opcionalmente, o site; o nome aparece como tooltip. Nas redes sociais, selecione a rede, o icone e a URL. O texto do rodape pode ser editado na parte de template Footer no editor do site. Selecione o bloco Footer copyright para ajustar cor, tipografia e alinhamento; o ano continua automatico.

Nas paginas que usam o template **Pages**, o banner mostra o titulo e a imagem destacada da propria pagina. Edite o titulo diretamente no banner e, no painel **Pagina > Banner title**, ajuste a cor, o tamanho em pixels e o peso para aquela pagina; deixe os campos no padrao para usar o estilo do tema.

Para estilizar somente parte do titulo, selecione o texto no banner e use **Mais > Selected text style** na barra de ferramentas. Cor, tamanho e peso selecionados substituem os estilos gerais apenas naquele trecho. Use **Clear selection style** para remover a formatacao do trecho selecionado.

Nos blocos Button, a opcao **Button icon > Show right chevron** adiciona um chevron ao lado do texto sem alterar o estilo escolhido para o botao.

#### Icones Lucide

O plugin de blocos inclui `lucide-react` para uso nos componentes JSX/TSX. Importe apenas os icones necessarios; o build inclui os icones usados, sem carregar a biblioteca inteira no site:

```tsx
import { Search } from 'lucide-react';

// Exemplo para um icone decorativo dentro de um botao com texto.
<Search size={ 20 } aria-hidden="true" />
```

Icones sem texto visivel precisam de um nome acessivel no botao ou link que os contem. O SVG usa `currentColor` por padrao, permitindo herdar a cor do texto.

Para patterns PHP e templates HTML, os SVGs originais ficam em `wordpress/wp-content/plugins/nimsb-blocks/node_modules/lucide-static/icons/` apos `npm ci`. Copie apenas os necessarios para uma pasta versionada do tema antes de referencia-los: `node_modules` nao e publicado. Patterns PHP podem gerar a URL com `get_theme_file_uri()`; templates HTML podem inserir um pattern que contenha o icone. Como alternativa, use os componentes em um bloco personalizado. SVGs inline ou em blocos HTML podem ser filtrados pelo WordPress conforme as permissoes do usuario; arquivos SVG usados em `<img>` nao herdam `currentColor` da pagina.

O Lucide usa a licenca ISC, e alguns icones derivados do Feather tambem estao sujeitos a licenca MIT. Os avisos completos estao em `wordpress/wp-content/plugins/nimsb-blocks/LUCIDE-LICENSE`; mantenha-os junto aos arquivos distribuidos, inclusive se o tema for distribuido separadamente.

#### Menu principal

No editor do site, edite o bloco Navigation do Header e organize os itens em tres niveis:

1. **About Us**: item principal, com submenu.
2. **Who we are**: item dentro de About Us, com seu proprio submenu. Cada item deste nivel inicia uma coluna; seu titulo pode ficar sem URL.
3. **Our Institute**, **Leadership & Organization** e **Support Units**: links dentro de Who we are.

Para criar outra coluna, adicione outro item no mesmo nivel de Who we are, crie seu submenu e inclua os links dentro dele. Links adicionados diretamente sob About Us aparecem como colunas individuais, nao como links de Who we are. Com a abertura ao passar o mouse e os indicadores de submenu ativados, as colunas e seus links aparecem juntos no desktop; no celular, o menu usa o painel responsivo nativo do WordPress. Se o menu estiver configurado para abrir submenus por clique, cada coluna tambem precisa ser aberta por clique.

### Ambiente de producao

Copie `.env.production.example` para `.env.production` e defina senhas fortes antes de iniciar. O arquivo real e ignorado pelo Git.

```sh
docker compose -p nimsb-prod --env-file .env.production \
	-f docker-compose.yaml -f docker-compose.prod.yaml \
	up -d --build
```

A camada de producao monta uploads, plugins e `wordpress/wp-content/themes/nimsb/acf-json` do host para persistir as alteracoes; nao inclui Xdebug, Mailhog ou phpMyAdmin. Garanta que a pasta `acf-json` e seus arquivos no host sejam gravaveis pelo processo WordPress e inclua os JSONs alterados no fluxo de versionamento e deploy. Configure HTTPS em um proxy reverso ou balanceador TLS na frente do WordPress.
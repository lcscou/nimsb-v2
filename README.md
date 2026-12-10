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

Por padrao, o build usa `wordpress:6-php8.5-apache` (PHP 8.5). Para sobrescrever a imagem, defina `WORDPRESS_IMAGE` no `.env` local ou no `.env.production`. Se escolher outra tag, confirme que ela tambem usa PHP 8.5 para manter a mesma versao nos ambientes. Reconstrua os containers para aplicar a mudanca.

As portas locais podem ser alteradas por variaveis de ambiente ou em um arquivo `.env` na raiz do projeto: `WORDPRESS_PORT` (padrao `80`), `PHPMYADMIN_PORT` (padrao `8081`) e `MAILHOG_PORT` (padrao `8025`). As credenciais locais do banco tambem podem ser personalizadas com `WORDPRESS_DB_NAME`, `WORDPRESS_DB_USER`, `WORDPRESS_DB_PASSWORD` e `MYSQL_ROOT_PASSWORD` (os padroes sao `wordpress`, `wordpress`, `wordpress` e `root`). Exemplo:

```env
WORDPRESS_PORT=8080
PHPMYADMIN_PORT=8082
MAILHOG_PORT=8026
WORDPRESS_DB_PASSWORD=uma-senha-local
MYSQL_ROOT_PASSWORD=outra-senha-local
```

O Compose nao interpreta `MAILHOG=true|false` como condicional no YAML; use `--profile mailhog` para ativa-lo ou omita o perfil para deixa-lo parado. A tag `!override` usada para substituir a porta do WordPress requer Docker Compose 2.24.4 ou posterior.

### Ambiente de producao

Copie `.env.production.example` para `.env.production` e defina senhas fortes antes de iniciar. O arquivo real e ignorado pelo Git.

```sh
docker compose -p nimsb-prod --env-file .env.production \
	-f docker-compose.yaml -f docker-compose.prod.yaml \
	up -d --build
```

A camada de producao nao monta os arquivos do host e nao inclui Xdebug, Mailhog ou phpMyAdmin. Configure HTTPS em um proxy reverso ou balanceador TLS na frente do WordPress.
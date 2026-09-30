[https://mediumorchid-capybara-348184.hostingersite.com](https://mediumorchid-capybara-348184.hostingersite.com)

## Docker Compose

### Ambiente local

O `docker-compose.override.yaml` e carregado automaticamente pelo Compose. Ele monta o codigo local, habilita o Xdebug e inicia Mailhog e phpMyAdmin.

```sh
docker compose up -d --build
```

- WordPress: http://localhost
- phpMyAdmin: http://localhost:8081
- Mailhog: http://localhost:8025

### Ambiente de producao

Copie `.env.production.example` para `.env.production` e defina senhas fortes antes de iniciar. O arquivo real e ignorado pelo Git.

```sh
docker compose -p nimsb-prod --env-file .env.production \
	-f docker-compose.yaml -f docker-compose.prod.yaml \
	up -d --build
```

A camada de producao nao monta os arquivos do host e nao inclui Xdebug, Mailhog ou phpMyAdmin. Configure HTTPS em um proxy reverso ou balanceador TLS na frente do WordPress.
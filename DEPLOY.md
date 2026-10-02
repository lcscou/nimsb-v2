# Deploy em producao (instancia limpa)

Ubuntu Server 24.04, Docker Compose e Nginx no host com HTTPS. Cria uma instalacao nova do WordPress, sem restaurar backups ou imagens. Os salts/chaves sao gerados automaticamente pela imagem oficial; nao ha configuracao manual deles nem de SMTP.

## 1. Servidor

```sh
sudo apt-get update && sudo apt-get upgrade -y
sudo apt-get install -y ca-certificates curl git ufw nginx certbot python3-certbot-nginx
sudo ufw allow OpenSSH && sudo ufw allow 80/tcp && sudo ufw allow 443/tcp && sudo ufw enable
curl -fsSL https://get.docker.com | sudo sh
```

Aponte o DNS (`A`/`AAAA`) do dominio para o servidor.

## 2. Projeto e variaveis

```sh
sudo git clone <URL_DO_REPOSITORIO> /opt/nimsb
sudo chown -R "$USER": /opt/nimsb && cd /opt/nimsb
umask 077
cp .env.production.example .env.production
sed -i "s/replace-with-a-strong-password/$(openssl rand -hex 24)/; s/replace-with-a-different-strong-password/$(openssl rand -hex 24)/" .env.production
```

Os comandos `sed` preenchem as senhas do banco com valores aleatorios. Plugins podem ser instalados depois pelo painel.

## 3. Subir

```sh
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build
```

O WordPress escuta em `127.0.0.1:8080`. Os dados ficam nos volumes `db_data` e `wp_uploads`; nunca use `down -v`.

## 4. Nginx e HTTPS

Crie `/etc/nginx/sites-available/nimsb` (troque `www.exemplo.com`):

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name www.exemplo.com;
    client_max_body_size 64m;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 300s;
    }
}
```

```sh
sudo ln -s /etc/nginx/sites-available/nimsb /etc/nginx/sites-enabled/nimsb
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d www.exemplo.com
```

## 5. Instalar o WordPress

Acesse `https://www.exemplo.com` e conclua o instalador (titulo, usuario admin, senha). Depois ative o tema `unl` e os plugins desejados.

## 6. Operacao

```sh
# atualizar
cd /opt/nimsb && git pull
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build

# logs
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml logs -f wordpress

# backup do banco
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml \
  exec -T db sh -c 'exec mysqldump --single-transaction -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' | gzip > db-$(date +%F).sql.gz
```

Como os salts sao gerados dentro do container, recriar o container do WordPress (ex.: ao atualizar) encerra as sessoes de login ativas. Os dados nao sao afetados.

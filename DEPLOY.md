# Deploy em producao (instancia limpa)

Ubuntu Server 24.04, Docker Compose e Nginx no host com HTTPS. Cria uma instalacao nova do WordPress, sem restaurar backups ou imagens. Os salts/chaves sao gerados automaticamente pela imagem oficial; nao ha configuracao manual deles nem de SMTP.

## 1. Servidor

```sh
sudo apt-get update && sudo apt-get upgrade -y
sudo apt-get install -y ca-certificates curl git ufw nginx certbot python3-certbot-nginx
sudo ufw allow 22/tcp && sudo ufw allow 80/tcp && sudo ufw allow 443/tcp && sudo ufw enable
curl -fsSL https://get.docker.com | sudo sh
```

Aponte o DNS do dominio `nimsb.unl.pt` para o servidor (ver secao 4, passo 1). Sem isso o HTTPS nao funciona.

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
sudo docker compose -p nimsb-prod --env-file .env.production -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build
```

O WordPress escuta em `127.0.0.1:8080`. Os dados ficam no volume `db_data` e nas pastas `wordpress/wp-content/uploads` e `wordpress/wp-content/plugins` (bind mounts, fora do git). O entrypoint ajusta o dono delas para `www-data` a cada inicio; nunca use `down -v`.

## 4. Nginx e HTTPS

### 4.1 DNS (obrigatorio antes do certificado)

O erro `no valid A records found for nimsb.unl.pt` significa que o dominio nao resolve para nenhum IP publico. Crie no painel DNS da zona `x00.online`:

| Tipo | Nome | Valor |
|------|------|-------|
| A | `local` | IP publico IPv4 do servidor |
| AAAA | `local` | IP publico IPv6 (opcional; so crie se o servidor tiver IPv6 e o Nginx escutar nele) |

Se usar Cloudflare, deixe o registro como "DNS only" (nuvem cinza) ate emitir o certificado. Verifique a propagacao:

```sh
dig +short A nimsb.unl.pt
dig +short AAAA nimsb.unl.pt
curl -4 ifconfig.me   # deve ser igual ao A
```

Requisitos: o IP precisa ser publico (nao `192.168.x.x`/`10.x.x.x`; atras de NAT/roteador, encaminhe as portas 80 e 443 ao servidor) e as portas 80/443 devem estar abertas no firewall do provedor e no `ufw`. O Let's Encrypt valida via HTTP na porta 80, entao o dominio deve apontar para este Nginx.

### 4.2 Site Nginx

Crie `/etc/nginx/sites-available/nimsb`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name nimsb.unl.pt;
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
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

### 4.3 Certificado SSL

Com o DNS resolvendo e o site HTTP respondendo (`curl -I http://nimsb.unl.pt`), emita o certificado:

```sh
sudo certbot --nginx -d nimsb.unl.pt --redirect -m seu@email.com --agree-tos
sudo certbot renew --dry-run
```

O Certbot edita o Nginx para HTTPS e redireciona HTTP para HTTPS; a renovacao e automatica (timer do systemd).

Problemas comuns:

- `no valid A records`: DNS ausente ou ainda propagando; refaca 4.1 e aguarde.
- Timeout/connection refused: portas 80/443 bloqueadas (ufw, firewall do provedor, NAT).
- Dominio aponta para outro IP: corrija o registro `A`; remova `AAAA` incorreto.
- Limite de tentativas do Let's Encrypt: teste com `--dry-run` antes.
- Sem acesso publico na porta 80: use desafio DNS com `sudo certbot certonly --manual --preferred-challenges dns -d nimsb.unl.pt`.

## 5. Instalar o WordPress

Acesse `https://nimsb.unl.pt` e conclua o instalador (titulo, usuario admin, senha). Depois ative o tema `unl` e os plugins desejados.

### Redireciona para `:8080` / ERR_CONNECTION_TIMED_OUT

O WordPress guarda a URL do site no banco. Se o instalador foi aberto por `http://IP:8080` ou `http://nimsb.unl.pt:8080`, ele passa a redirecionar para essa URL, e a porta 8080 so escuta em `127.0.0.1`. O `docker-compose.prod.yaml` agora fixa `WP_HOME`/`WP_SITEURL` em `https://nimsb.unl.pt` (altere com `WORDPRESS_SITE_URL` no `.env.production`). Depois de `git pull`, recrie o container (comando de atualizar abaixo). Sempre acesse o site pelo dominio, nunca pela porta 8080. Se aparecer loop de redirecionamento, o certificado ainda nao foi emitido (secao 4.3): emita-o ou use `WORDPRESS_SITE_URL=http://nimsb.unl.pt` temporariamente.

## 6. Operacao

O `.env.production.example` define `WORDPRESS_IMAGE=wordpress:7.2-php8.5-apache`, usando PHP 8.5. Se o `.env.production` ja existir, atualize nele `WORDPRESS_IMAGE` para essa tag antes de reconstruir. No ambiente local, confira tambem o `WORDPRESS_IMAGE` no `.env`.

Antes de atualizar, faca um backup verificavel do banco e das pastas persistentes `wordpress/wp-content/uploads`, `wordpress/wp-content/plugins` e `wordpress/wp-content/themes/nimsb/acf-json`. Guarde-os em local seguro, fora do repositorio. Planeje uma janela de manutencao e teste a restauracao. Execute o backup abaixo no Bash; `pipefail` garante que uma falha no dump nao passe despercebida.

```bash
# backup do banco
cd /opt/nimsb
set -eo pipefail
umask 077
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml \
  exec -T db sh -c 'exec mysqldump --single-transaction --quick --routines --triggers -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$HOME/nimsb-db-before-7.2.sql.gz"
gzip -t "$HOME/nimsb-db-before-7.2.sql.gz"

# atualizar, preservando o volume db_data
git pull
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml up -d --build wordpress

# logs
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml logs -f wordpress
```

Depois, acesse o painel e conclua a atualizacao do banco se solicitada; verifique o site e os plugins. Em caso de falha, restaure juntos o banco e os arquivos do backup, usando a imagem anterior. O workflow `.github/workflows/deploy.yml` publica apenas o tema via rsync e nao atualiza o WordPress no servidor remoto.

Como os salts sao gerados dentro do container, recriar o container do WordPress (ex.: ao atualizar) encerra as sessoes de login ativas. Os dados nao sao afetados.

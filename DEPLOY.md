# Deploy em producao (Linux)

Este guia descreve um servidor Ubuntu Server 24.04 LTS, Docker Compose, Nginx no host e HTTPS com Let's Encrypt. Adapte os comandos de firewall se o servidor usar outra distribuicao ou outro provedor.

> **Antes do primeiro deploy:** o tema e copiado para a imagem, mas os plugins em `wordpress/wp-content/plugins` sao ignorados pelo Git e precisam ser provisionados no servidor antes do build. Preencha os salts, a tag da imagem e os dados do seu provedor SMTP em `.env.production`, e crie o arquivo de senha SMTP. Se ja houver uploads, migre-os para o volume nomeado antes de habilitar a montagem. Os passos abaixo cobrem esses requisitos.

## 1. Preparar o projeto para producao

Confira estes itens no servidor antes do primeiro build:

1. **Prepare os plugins.** O Dockerfile copia o tema `unl` e o conteudo de `wordpress/wp-content/plugins` para a imagem. Os plugins sao ignorados pelo Git; transfira para esse diretorio os pacotes licenciados necessarios (incluindo ACF Pro e outros plugins usados pelo site) antes do build. O `.gitkeep` apenas conserva o diretorio no clone e nao e um plugin. Nao instale plugins manualmente dentro do container, pois serao perdidos na proxima imagem.

2. **Escolha uma imagem fixa.** Defina `WORDPRESS_IMAGE` para uma tag explicita do WordPress, PHP e Apache que tenha sido testada com o tema e plugins. Evite `latest` e substitua o marcador do arquivo de exemplo por uma tag real.

3. **Configure os salts.** Gere oito valores diferentes com `openssl rand -hex 48` e preencha as variaveis `WORDPRESS_AUTH_KEY`, `WORDPRESS_SECURE_AUTH_KEY`, `WORDPRESS_LOGGED_IN_KEY`, `WORDPRESS_NONCE_KEY`, `WORDPRESS_AUTH_SALT`, `WORDPRESS_SECURE_AUTH_SALT`, `WORDPRESS_LOGGED_IN_SALT` e `WORDPRESS_NONCE_SALT` em `.env.production`. O Compose ja os injeta no container. Nao reutilize valores entre ambientes nem os salve no Git. Rotaciona-los encerra as sessoes atuais.

4. **Confirme o endurecimento.** A camada de producao define `WP_ENVIRONMENT_TYPE=production`, desativa `WP_DEBUG`, `SCRIPT_DEBUG` e a exibicao de erros, bloqueia edicao e instalacao de plugins/temas pelo painel e exige HTTPS no administrador. Ela nao monta `wordpress/wp-config.php`, que contem configuracoes locais. Atualizacoes de codigo devem ser feitas por uma nova imagem, nao pelo painel.

5. **Configure SMTP.** A imagem usa STARTTLS na porta 587 por padrao. Preencha `SMTP_HOST`, `SMTP_PORT`, `SMTP_FROM` e `SMTP_USER` com os dados do seu relay, e crie o arquivo apontado por `SMTP_PASSWORD_FILE`. A senha e montada como segredo e nao entra na imagem ou no ambiente do container. Use um remetente autorizado pelo provedor e teste recuperacao de senha e notificacoes.

6. **Migre uploads existentes.** `wp_uploads` e um volume nomeado persistente. Antes de ativa-lo em um site que ja tenha uploads, copie o conteudo atual para o volume; uma montagem vazia oculta os arquivos da imagem/container. Inclua esse volume nos backups e teste uma restauracao.

## 2. Preparar DNS e acesso ao servidor

- Use um servidor Ubuntu Server 24.04 LTS atualizado. Como ponto de partida, reserve pelo menos 2 vCPU, 4 GB de RAM e espaco em disco suficiente para o banco, uploads, imagens Docker e backups.
- Crie registros DNS `A` para o dominio e, se o servidor tiver IPv6 funcional, `AAAA`. Aguarde a propagacao antes de pedir o certificado TLS.
- Crie um usuario administrativo com chave SSH. Teste uma nova sessao SSH antes de desabilitar autenticacao por senha; mantenha uma sessao aberta durante as mudancas de firewall.
- No firewall do provedor, permita SSH e as portas TCP 80 e 443. Nao exponha as portas do MySQL, Redis, phpMyAdmin ou Docker.

No UFW, ajuste `OpenSSH` se SSH usar uma porta diferente e so entao habilite o firewall:

```sh
sudo apt-get update
sudo apt-get upgrade -y
sudo apt-get install -y ufw
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status verbose
```

## 3. Instalar Docker Engine e Compose

Use o repositorio oficial do Docker para Ubuntu:

```sh
sudo apt-get install -y ca-certificates curl git
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc
sudo tee /etc/apt/sources.list.d/docker.sources >/dev/null <<EOF
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: $(. /etc/os-release && echo "${UBUNTU_CODENAME:-$VERSION_CODENAME}")
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
EOF
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo systemctl enable --now docker
sudo docker run --rm hello-world
sudo docker compose version
```

Use `sudo docker` nos comandos de deploy. Adicionar um usuario ao grupo `docker` equivale, na pratica, a conceder privilegios de root.

## 4. Obter uma versao do projeto

Use uma release ou commit testado, nao alteracoes experimentais. Para um repositorio privado, configure uma deploy key SSH no servidor; nao inclua tokens na URL do Git.

```sh
sudo mkdir -p /opt/nimsb
sudo chown "$USER":"$USER" /opt/nimsb
git clone <URL_DO_REPOSITORIO> /opt/nimsb
cd /opt/nimsb
git checkout <TAG_OU_COMMIT_TESTADO>
```

Confirme que os arquivos do checklist de producao estao no commit implantado.

## 5. Configurar variaveis e segredos

Copie o modelo, restrinja permissoes e edite-o:

```sh
cd /opt/nimsb
umask 077
cp .env.production.example .env.production
chmod 600 .env.production
nano .env.production
```

Substitua todos os marcadores do modelo. Use senhas fortes e diferentes para o usuario MySQL e para `MYSQL_ROOT_PASSWORD`; gere cada uma com `openssl rand -hex 32`. Defina `WORDPRESS_IMAGE` como uma tag explicita e testada, por exemplo `wordpress:VERSAO-phpVERSAO-apache`, sem os termos de exemplo. Gere um valor diferente com `openssl rand -hex 48` para cada uma das oito chaves WordPress. Preencha `SMTP_HOST`, `SMTP_PORT`, `SMTP_FROM` e `SMTP_USER` com os valores fornecidos pelo seu relay SMTP; a porta padrao `587` usa STARTTLS.

Crie o arquivo de senha SMTP no caminho configurado por `SMTP_PASSWORD_FILE`. No Ubuntu e na imagem oficial do WordPress, o grupo `www-data` normalmente tem GID 33; confirme que os GIDs coincidem para o processo PHP poder ler o segredo:

```sh
getent group www-data
sudo install -d -o root -g root -m 0750 /etc/nimsb
sudo install -o root -g www-data -m 0440 /dev/null /etc/nimsb/smtp-password
sudoedit /etc/nimsb/smtp-password
sudo stat -c '%U:%G %a %n' /etc/nimsb/smtp-password
```

Salve somente a senha SMTP no arquivo. Nao use `chmod 644`; a senha deve ser legivel apenas por `root` e pelo grupo do processo WordPress. Se o provedor exigir SMTP implicitamente criptografado na porta 465 em vez de STARTTLS, ajuste o template `msmtprc.production.template` e valide a conexao antes de publicar.

Para colocar Nginx no host como proxy HTTPS, altere `WORDPRESS_PORT` para:

```dotenv
WORDPRESS_PORT=127.0.0.1:8080
```

O Compose atual interpola esse valor na publicacao de portas, limitando o container a conexoes locais do servidor. Nao use `WORDPRESS_PORT=8080` sem o endereco `127.0.0.1` se a intencao e impedir acesso direto a porta do container pela internet.

Verifique que `.env.production` nao aparece no Git e que o modelo `.env.production.example` nao contem segredos reais:

```sh
git check-ignore -v .env.production
git status --short
```

## 6. Validar e iniciar os containers

Execute a validacao antes do build. Ela verifica a sintaxe e a interpolacao das variaveis obrigatorias, mas nao substitui o checklist de prontidao da secao 1.

```sh
sudo docker compose -p nimsb-prod \
  --env-file .env.production \
  -f docker-compose.yaml \
  -f docker-compose.prod.yaml \
  config -q
```

Se estiver migrando um site com uploads existentes, copie-os para o volume antes de iniciar o WordPress. Substitua o caminho de origem pelo diretorio de uploads obtido do servidor antigo:

```sh
sudo docker volume create nimsb-prod_wp_uploads
sudo docker run --rm \
  -v nimsb-prod_wp_uploads:/to \
  -v /caminho/para/uploads-existentes:/from:ro \
  alpine sh -c 'cp -a /from/. /to/'
```

O nome `nimsb-prod_wp_uploads` corresponde ao projeto `-p nimsb-prod` usado nos comandos abaixo. Em uma instalacao nova, nao e necessario criar o volume manualmente; o Compose o cria.

Se nao houver erro, construa e inicie os servicos:

```sh
sudo docker compose -p nimsb-prod \
  --env-file .env.production \
  -f docker-compose.yaml \
  -f docker-compose.prod.yaml \
  up -d --build
```

O projeto expoe o WordPress na porta informada por `WORDPRESS_PORT`. O banco MySQL usa `db_data` e os uploads usam `wp_uploads`; nao remova volumes com `down -v`. O Redis nao tem volume de dados e nao deve ser tratado como armazenamento persistente.

## 7. Configurar Nginx e HTTPS

Instale Nginx e Certbot no host:

```sh
sudo apt-get install -y nginx certbot python3-certbot-nginx
```

Crie `/etc/nginx/sites-available/nimsb`, substituindo `www.exemplo.com` pelo seu dominio:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name www.exemplo.com;

    client_max_body_size 64m;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 300s;
    }
}
```

Ative e valide o site:

```sh
sudo ln -s /etc/nginx/sites-available/nimsb /etc/nginx/sites-enabled/nimsb
sudo nginx -t
sudo systemctl reload nginx
```

Quando o DNS apontar para o servidor e a porta 80 estiver acessivel, solicite o certificado e deixe o Certbot configurar o redirecionamento HTTPS:

```sh
sudo certbot --nginx -d www.exemplo.com
sudo certbot renew --dry-run
```

Se o dominio raiz tambem for usado, inclua-o em `server_name` e adicione outra opcao `-d` ao comando do Certbot. No painel WordPress, confirme que os enderecos do site usam `https://`. Valide a renovacao automatica do Certbot e mantenha abertas no firewall somente as portas necessarias.

## 8. Verificar a implantacao

```sh
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml ps

sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml logs --tail=100 wordpress db

curl -I https://www.exemplo.com
```

Confirme no navegador que a pagina inicial, o painel `/wp-admin`, uploads, tema, plugins e envio de e-mail funcionam. Teste tambem uma reinicializacao do servidor e confirme que os containers voltam automaticamente. Nao publique a aplicacao se o healthcheck do banco estiver falhando ou se os logs mostrarem erros de configuracao.

## 9. Backup e restauracao

O volume `db_data` nao substitui um backup. Mantenha copias criptografadas fora do servidor para o banco, uploads, configuracao `.env.production` e a versao do codigo usada no deploy. Restrinja o acesso aos backups e teste a restauracao periodicamente.

Exemplo de dump SQL para o banco, executado no host:

```sh
umask 077
backup_dir="$HOME/backups/nimsb"
install -d -m 700 "$backup_dir"
backup="$backup_dir/db-$(date +%F-%H%M%S).sql"
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml \
  exec -T db sh -c 'exec mysqldump --single-transaction -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' \
  > "$backup"
gzip "$backup"
sudo docker run --rm \
  -v nimsb-prod_wp_uploads:/source:ro \
  -v "$backup_dir":/backup \
  alpine sh -c 'tar -czf "/backup/uploads-$(date +%F-%H%M%S).tar.gz" -C /source .'
```

Esse procedimento salva o banco e o volume de uploads. Mantenha as copias criptografadas fora do servidor e valide a restauracao dos dois. Para restaurar um dump em uma janela de manutencao, confirme primeiro que ele pertence a este ambiente e use:

```sh
gunzip -c /caminho/para/backup.sql.gz | \
  sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml \
  exec -T db sh -c 'exec mysql -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

## 10. Atualizar e operar

Antes de cada deploy, faca backup do banco e dos uploads. Busque e selecione uma release/commit revisado, entao reconstrua e recrie os servicos:

```sh
cd /opt/nimsb
git fetch --tags
git checkout <NOVA_TAG_OU_COMMIT>
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml \
  up -d --build
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml ps
```

Acompanhe o estado e os logs com os mesmos argumentos `-p`, `--env-file` e `-f`:

```sh
sudo docker compose -p nimsb-prod --env-file .env.production \
  -f docker-compose.yaml -f docker-compose.prod.yaml logs -f wordpress
```

Nao execute `docker compose down -v`: a opcao `-v` remove volumes nomeados e pode apagar o banco e os uploads. Para reverter uma versao, volte ao commit anterior e reconstrua a imagem; se a atualizacao alterou o schema ou dados, restaure tambem o backup correspondente. Mantenha o sistema operacional, Docker, imagens e plugins atualizados com uma janela de manutencao e um backup recente.

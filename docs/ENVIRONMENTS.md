# Ambientes

O TaskFlow Leão separa configuração por ambiente para evitar mistura entre desenvolvimento, homologação e produção.

## Desenvolvimento

Use quando estiver codando localmente.

```bash
cp .env.development.example .env
docker compose up -d --build
docker compose exec app php bin/migrate
docker compose exec app php bin/create-admin
```

Características:

- Usa `docker-compose.yml`.
- Monta `apps/api` como volume para facilitar desenvolvimento.
- Mantém dependências de desenvolvimento do Composer.
- Expõe PostgreSQL na porta local `55432`.

## Homologação

Use para validar uma versão antes de produção.

```bash
cp .env.homolog.example .env.homolog
TASKFLOW_ENV_FILE=.env.homolog docker compose --env-file .env.homolog -f docker-compose.homolog.yml up -d --build
TASKFLOW_ENV_FILE=.env.homolog docker compose --env-file .env.homolog -f docker-compose.homolog.yml exec app php bin/migrate
TASKFLOW_ENV_FILE=.env.homolog docker compose --env-file .env.homolog -f docker-compose.homolog.yml exec app php bin/create-admin
```

Características:

- Usa `docker-compose.homolog.yml`.
- Não monta código-fonte como volume.
- Usa imagens próximas da produção.
- Publica Nginx em `HTTP_PORT`, com padrão `8081`.

## Produção

Use para publicar a versão estável.

```bash
cp .env.production.example .env.production
TASKFLOW_ENV_FILE=.env.production docker compose --env-file .env.production -f docker-compose.production.yml up -d --build
TASKFLOW_ENV_FILE=.env.production docker compose --env-file .env.production -f docker-compose.production.yml exec app php bin/migrate
TASKFLOW_ENV_FILE=.env.production docker compose --env-file .env.production -f docker-compose.production.yml exec app php bin/create-admin
```

Características:

- Usa `docker-compose.production.yml`.
- Instala dependências PHP com `--no-dev`.
- Não expõe PostgreSQL para fora do Docker.
- Publica Nginx em `HTTP_PORT`, com padrão `80`.

## Variáveis obrigatórias

Gere uma chave da aplicação por ambiente:

```bash
openssl rand -hex 32
```

Preencha sempre:

```env
APP_ENV=
APP_DEBUG=
APP_URL=
APP_KEY=
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
TELEGRAM_BOT_TOKEN=
TELEGRAM_WEBHOOK_SECRET=
R2_ACCOUNT_ID=
R2_ACCESS_KEY_ID=
R2_SECRET_ACCESS_KEY=
R2_BUCKET=
R2_ENDPOINT=
```

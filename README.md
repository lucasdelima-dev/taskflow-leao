# TaskFlow Leão

TaskFlow Leão é um sistema web para organizar rotinas operacionais: o gestor monta cronogramas diários, distribui tarefas por Telegram e acompanha a execução em tempo quase real.

A proposta é ser simples de rodar, barato de manter e preparado para crescer sem perder clareza. O projeto nasceu como um monólito modular, com frontend e backend separados dentro de um monorepo.

## O que já existe

- Login funcional com token Bearer.
- Dashboard web em Vue, Quasar e TypeScript.
- CRUD de funcionários.
- CRUD de tarefas.
- Criação e detalhamento de cronogramas com múltiplos itens.
- Integração com Telegram Bot API.
- Worker simples baseado em PostgreSQL para envio de mensagens.
- Storage abstraído para Cloudflare R2, compatível com S3.
- Migrations SQL versionadas.
- Testes automatizados com PHPUnit.
- Ambientes separados para desenvolvimento, homologação e produção.

## Stack

Backend:

- PHP 8.3+
- Slim Framework
- PHP-DI
- PostgreSQL
- PDO
- PHPUnit

Frontend:

- Vue 3
- Quasar 2
- TypeScript
- Pinia
- Axios
- Vite

Infra:

- Docker
- Docker Compose
- Nginx
- Composer
- Cloudflare R2/S3
- Telegram Bot API

## Estrutura

```text
apps/
  api/                    Backend PHP + Slim
  web/                    Frontend Vue + Quasar + TypeScript
infra/
  docker/
    api/                  Imagem PHP-FPM
    nginx/                Nginx + build do frontend
docs/                     Guias de ambiente, branches e segurança
```

Backend em camadas:

```text
apps/api/src/
  Application/UseCases/   Casos de uso da aplicação
  Domain/                 Contratos e regras centrais
  Infrastructure/         Banco, notificações, storage e fila
  Presentation/Http/      Controllers, middlewares e bootstrap HTTP
```

Frontend modular:

```text
apps/web/src/
  core/                   HTTP client e base compartilhada
  layouts/                Layouts autenticados
  modules/                Domínio, DTOs, mappers, repositories e services
  pages/                  Telas Quasar
  router/                 Rotas e proteção de autenticação
  stores/                 Estado global com Pinia
```

## Começando localmente

Pré-requisitos:

- Docker
- Docker Compose
- Git

Suba o ambiente de desenvolvimento:

```bash
cp .env.development.example .env
docker compose up -d --build
docker compose exec app php bin/migrate
docker compose exec app php bin/create-admin
```

Acesse:

```text
http://localhost:8080
```

Login padrão do ambiente local:

```text
E-mail: admin@taskflow.local
Senha: admin12345
```

Health check:

```bash
curl -s http://localhost:8080/api/health
```

Resposta esperada:

```json
{"status":"ok"}
```

## Ambientes

| Ambiente | Branch base | Arquivo env | Compose | Uso |
| --- | --- | --- | --- | --- |
| Desenvolvimento | `develop` | `.env` | `docker-compose.yml` | trabalho local com volumes e dependências de dev |
| Homologação | `develop` ou `release/*` | `.env.homolog` | `docker-compose.homolog.yml` | validação antes de produção |
| Produção | `master` | `.env.production` | `docker-compose.production.yml` | imagem final, sem dev-deps e sem banco exposto |

Mais detalhes em [docs/ENVIRONMENTS.md](docs/ENVIRONMENTS.md).

## Comandos úteis

Desenvolvimento:

```bash
docker compose up -d --build
docker compose ps
docker compose logs -f nginx
docker compose logs -f app
docker compose logs -f worker
```

Backend:

```bash
docker compose exec app php bin/migrate
docker compose exec app php bin/create-admin
docker compose exec app ./vendor/bin/phpunit
```

Worker:

```bash
docker compose exec worker php bin/worker-send-messages
docker compose logs -f worker
```

Frontend buildado pelo Nginx:

```bash
docker compose build nginx
```

## Banco de dados local

O PostgreSQL fica disponível para ferramentas como pgAdmin ou DBeaver:

```text
Host: 127.0.0.1
Port: 55432
Database: taskflow
Username: taskflow
Password: taskflow
```

Dentro dos containers, o host é `postgres` e a porta é `5432`.

## Rotas principais

Rotas públicas:

- `GET /api/health`
- `POST /api/auth/login`
- `POST /api/telegram/webhook`

Rotas autenticadas:

- `GET /api/auth/me`
- `GET /api/employees`
- `POST /api/employees`
- `GET /api/employees/{id}`
- `PATCH /api/employees/{id}`
- `DELETE /api/employees/{id}`
- `GET /api/tasks`
- `POST /api/tasks`
- `GET /api/tasks/{id}`
- `PATCH /api/tasks/{id}`
- `DELETE /api/tasks/{id}`
- `GET /api/schedules`
- `POST /api/schedules`
- `GET /api/schedules/{id}`
- `POST /api/schedules/{id}/items`

Observação: exclusão de funcionários e tarefas é soft delete, marcando `active=false`.

## Telegram

1. Crie um bot no `@BotFather`.
2. Preencha no `.env`:

```env
TELEGRAM_BOT_TOKEN=
TELEGRAM_WEBHOOK_SECRET=
```

3. Configure o webhook:

```bash
curl -X POST "https://api.telegram.org/bot<SEU_TOKEN>/setWebhook" \
  -d "url=https://seu-dominio/api/telegram/webhook" \
  -d "secret_token=<SEU_SEGREDO>"
```

4. Para vincular um funcionário, envie ao bot:

```text
/start CODIGO_DO_FUNCIONARIO
```

O sistema registra o `telegram_chat_id` automaticamente.

## Cloudflare R2

Preencha as variáveis abaixo no arquivo de ambiente correspondente:

```env
R2_ACCOUNT_ID=
R2_ACCESS_KEY_ID=
R2_SECRET_ACCESS_KEY=
R2_BUCKET=
R2_ENDPOINT=
```

A aplicação usa `StorageGatewayInterface`, então é possível trocar R2 por MinIO ou S3 sem mexer nos casos de uso.

## Segurança de secrets

Nunca versionar arquivos reais de ambiente:

- `.env`
- `.env.development`
- `.env.homolog`
- `.env.production`

Somente arquivos `.example` devem ir para o GitHub.

Antes de publicar, rode uma busca simples:

```bash
rg -n "TELEGRAM_BOT_TOKEN=.+|R2_SECRET_ACCESS_KEY=.+|DB_PASSWORD=.+" --glob '!*.example' --glob '!.env*'
```

Mais detalhes em [docs/SECURITY.md](docs/SECURITY.md).

## Fluxo de branches

O projeto usa um fluxo simples e fácil de manter:

- `master`: produção.
- `develop`: desenvolvimento integrado.
- `feature/nome-curto`: novas funcionalidades.
- `hotfix/nome-curto`: correções urgentes em produção.
- `release/x.y.z`: estabilização antes de publicar.

Guia completo em [docs/BRANCHING.md](docs/BRANCHING.md).

## Testes

Backend:

```bash
docker compose exec app ./vendor/bin/phpunit -c phpunit.xml
```

Frontend:

```bash
docker run --rm -v "$PWD/apps/web:/app" -w /app node:22-alpine npm run typecheck
```

## Status do projeto

Base inicial pronta para evolução. As próximas frentes naturais são:

- Permissões por perfil de usuário.
- Tela de acompanhamento em tempo real.
- Relatórios PDF armazenados no R2.
- Auditoria de ações críticas.
- Pipeline de CI no GitHub Actions.
- Deploy automatizado para homologação e produção.

## Licença

Projeto em fase inicial. Defina a licença antes de aceitar contribuições externas.

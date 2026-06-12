# Segurança

## Secrets

Arquivos reais de ambiente não devem ser versionados:

- `.env`
- `.env.development`
- `.env.homolog`
- `.env.production`

Somente arquivos `.example` entram no Git.

Se algum token for exposto por engano, trate como comprometido e gere outro. Para Telegram, use o `@BotFather` para revogar e criar um novo token.

## Antes de publicar

Rode uma busca por padrões sensíveis:

```bash
rg -n "TELEGRAM_BOT_TOKEN=.+|TELEGRAM_WEBHOOK_SECRET=.+|R2_SECRET_ACCESS_KEY=.+|DB_PASSWORD=.+" --glob '!*.example' --glob '!.env*'
```

Também confira o que será commitado:

```bash
git status --short
git diff --cached --stat
```

## Produção

- Use `APP_DEBUG=false`.
- Gere um `APP_KEY` exclusivo.
- Troque `ADMIN_PASSWORD` antes de criar o admin.
- Não exponha PostgreSQL publicamente.
- Use HTTPS para webhook do Telegram.

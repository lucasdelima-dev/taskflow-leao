# Fluxo de branches

O repositório usa um fluxo leve, inspirado em Git Flow, mas sem cerimônia demais.

## Branches permanentes

`master`

- Representa produção.
- Deve receber apenas versões estáveis.
- Mudanças entram por merge vindo de `release/*` ou `hotfix/*`.

`develop`

- Representa desenvolvimento integrado.
- Recebe features aprovadas.
- Pode ser usada para montar homologação.

## Branches temporárias

`feature/nome-curto`

- Criada a partir de `develop`.
- Usada para novas funcionalidades.
- Exemplo: `feature/schedule-status-board`.

`hotfix/nome-curto`

- Criada a partir de `master`.
- Usada para corrigir produção.
- Depois do merge em `master`, também deve voltar para `develop`.

`release/x.y.z`

- Criada a partir de `develop`.
- Usada para estabilizar uma versão antes de produção.

## Convenção de commits

Use mensagens objetivas:

```text
type(scope): resumo curto
```

Tipos recomendados:

- `feat`: nova funcionalidade.
- `fix`: correção.
- `refactor`: mudança interna sem alterar comportamento.
- `test`: testes.
- `docs`: documentação.
- `chore`: manutenção.
- `infra`: Docker, Nginx, CI/CD e ambiente.

Exemplos:

```text
feat(auth): add login flow
fix(worker): prevent duplicate telegram dispatch
docs(readme): document production setup
infra(docker): split compose files by environment
```

## Primeiro commit sugerido

```text
feat: bootstrap taskflow leao monorepo
```

# Beehive Hub SDK Runner (PHP)

CLI interativo para testar e validar o [Beehive Hub PHP SDK](https://github.com/paybeehive/beehivehub-php-sdk).

## Requisitos

- PHP 8.2 ou superior
- Extensões `curl` e `json` habilitadas
- Composer

### Como instalar o PHP

Se você ainda não tem PHP instalado, as opções mais simples para Windows são:

| Opção | Indicado para | Link |
| --- | --- | --- |
| **Laragon** (recomendado) | Windows — já inclui PHP, Composer e terminal integrado | [laragon.org](https://laragon.org/download) |
| XAMPP | Windows/Mac/Linux | [apachefriends.org](https://www.apachefriends.org) |
| PHP puro | Qualquer OS | [php.net/downloads](https://www.php.net/downloads) |
| Docker | Qualquer OS | [hub.docker.com/_/php](https://hub.docker.com/_/php) |

> **Dica Laragon:** após instalar, use o terminal integrado do Laragon — o `php` já estará disponível no PATH automaticamente.

## Instalação

```bash
git clone https://github.com/paybeehive/beehivehub-sdk-runner-php
cd beehivehub-sdk-runner-php
composer install
```

## Configuração

Copie o arquivo de exemplo e adicione sua chave secreta:

```bash
cp .env.example .env
```

Edite o `.env`:

```env
BEEHIVE_SECRET_KEY=sua_chave_aqui
BEEHIVE_ENVIRONMENT=sandbox
OUTPUT_DIR=./output
```

Sua chave secreta está disponível em: **Dashboard Beehive Hub → Configurações → Credenciais de API**

## Como rodar

```bash
php run.php
```

O menu interativo vai aparecer:

```text
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🐝 Beehive Hub SDK Runner (PHP)
🌐 Environment: SANDBOX
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Escolha um recurso:
  [1] 💳 Transactions
  [2] 👥 Customers
  [3] 🔗 Payment Links
  [4] 🎯 Recipients
  [5] 🏦 Bank Accounts
  [6] 💸 Transfers
  [7] 🏢 Company
  [8] 📊 Balance
  [0] ❌ Sair
```

## Recursos disponíveis

| Recurso | Operações |
| --- | --- |
| Transactions | Listar, buscar, criar, estornar, atualizar entrega |
| Customers | Listar, buscar, criar |
| Payment Links | Listar, buscar, criar, atualizar, excluir |
| Recipients | Listar, buscar, criar, atualizar |
| Bank Accounts | Listar, adicionar |
| Transfers | Buscar, criar |
| Company | Buscar, atualizar |
| Balance | Buscar |

## Payloads

As operações de `create` e `update` carregam automaticamente os arquivos da pasta `payloads/`. Edite-os antes de rodar para customizar os dados:

```text
payloads/
├── transaction-create.json
├── customer-create.json
├── payment-link-create.json
├── payment-link-update.json
├── recipient-create.json
├── recipient-update.json
├── bank-account-create.json
├── transfer-create.json
├── transfer-create-with-account.json
├── delivery-update.json
└── company-update.json
```

## Resultados

As respostas da API são salvas automaticamente em `output/` no formato JSON.

## Testes

```bash
vendor/bin/phpunit
```

## Licença

MIT

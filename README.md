# Portal Expedição

Portal web para entrada de pedidos e gestão administrativa de um fluxo de expedição logística. Trabalha em conjunto com um [app Flutter](https://github.com/DoniJoao) de separação e coleta, compartilhando o mesmo banco MySQL.

## Fluxo geral

```
Vendedor cria pedido (portal) → Expedição separa (app) → Cliente coleta e assina (app)
```

## Stack

- PHP 8 (MVC próprio, sem framework)
- MySQL / MariaDB (PDO com prepared statements)
- Bootstrap 5.3 + Bootstrap Icons
- Sessões PHP e `password_hash` / `password_verify`

## Estrutura

```
expedicao_portal/
├── index.php              # Front controller + tabela de rotas
├── app/
│   ├── config/            # Conexão com o banco
│   ├── core/              # Controller base e Auth
│   ├── models/            # Acesso a dados
│   ├── controllers/       # Lógica de cada tela
│   └── views/
│       ├── partials/      # Header, nav, footer
│       └── pages/         # Telas
└── assets/                # CSS e JS
```

## Instalação (desenvolvimento)

1. Clone o repositório dentro da pasta do servidor (ex.: `C:\wamp64\www\`)
2. Crie o banco `expedicao_db` e importe o schema
3. Copie a configuração do banco:
   ```bash
   cp app/config/database.example.php app/config/database.local.php
   ```
4. Edite `database.local.php` com suas credenciais
5. Acesse `http://localhost/expedicao_portal/index.php?pagina=login`

## Perfis de acesso

| Função | Acesso ao portal |
|---|---|
| administrador | Sim |
| vendedor | Sim |
| expedição / motorista | Não (usam o app) |

## Roadmap

- [x] Estrutura MVC e login
- [ ] Listagem de pedidos
- [ ] Criação de pedidos com validação de saldo
- [ ] Edição e cancelamento (até a separação)
- [ ] Vínculo de nota fiscal ao pedido
- [ ] Cadastros: produtos, transportadoras, usuários

## Status

Em desenvolvimento ativo.
# Camisa 10 - Projeto (Entrega)

Sistema web simples em PHP + MySQL para venda de camisas de futebol.
Inclui CRUD de produtos (camisas) e login de administrador.

## Como usar

1. Copie os arquivos para um servidor com PHP (>=7.4) e MySQL (ex.: XAMPP, WAMP, LAMP).
2. Crie um banco de dados (por exemplo `camisa10`) e importe `init_db.sql`.
3. Ajuste `config.php` com usuário/senha do MySQL.
4. Acesse via navegador: `http://localhost/camisa10/`

Usuário admin já criado via script: **admin@admin.com** / **senha123**

---
Arquivos principais:
- index.php — catálogo / listagem de produtos (visível sem login)
- admin/ — área administrativa (login, produtos CRUD)
- init_db.sql — script para criar tabelas e usuário admin
- config.php — configuração de conexão com banco de dados

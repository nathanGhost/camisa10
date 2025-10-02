# Projeto: Loja de Camisas — Autenticação PHP (PDO + Sessions)

**Descrição rápida:** sistema simples de autenticação com proteção de páginas por sessão, perfis e logout.

## Requisitos
- PHP 7.4+ (ou compatível)
- MySQL / MariaDB
- XAMPP (opcional) para ambiente local

## Como rodar (passos)
1. Copie a pasta `loja_camisas` (ou `camisa10`) para `C:\xampp\htdocs\` (Windows) ou para o diretório equivalente do seu servidor local.
2. Crie um banco de dados MySQL chamado `loja_camisas_db` (ou ajuste o nome em `conexao.php`).
3. Importe/execute `create_table.sql` no phpMyAdmin ou via CLI para criar a tabela `usuarios`.
4. No navegador, execute `seed_user.php` uma vez para inserir o usuário de teste (se já não existir):
   `http://localhost/loja_camisas/seed_user.php`

## Usuário de teste
- E-mail: `teste@exemplo.com`
- Senha: `123456`

## O que foi implementado/ajustado
- `autentica.php`: implementação completa com `password_verify`, bloqueio após 5 tentativas por sessão e `session_regenerate_id(true)` após login bem-sucedido.
- `index.php`: formulário de login com mensagens de erro/sucesso visíveis.
- `verifica_sessao.php`: guard para checar existência de sessão e perfil permitido.
- `logout.php`: encerra sessão e limpa cookie.
- `conexao.php`: usa PDO com prepared statements (função `getPDO()`).
- `seed_user.php`: cria usuário com `password_hash`.
- `create_table.sql`: script para criar tabela `usuarios`.

## Observações de segurança (opcional)
- Em produção, use HTTPS e ative `session.cookie_secure` (no php.ini ou via `ini_set`).
- Considere rate-limit por IP e/ou armazenamento das tentativas em tabela para maior robustez.
- Não exiba mensagens de erro detalhadas do banco para o usuário final.

## Entregáveis
- Arquivos `.php`, `create_table.sql` e `README.md` prontos para entrega.


## Observações de segurança adicionadas
- Implementado bloqueio temporário após 5 tentativas de login falhas por sessão (15 minutos).
- Adicionado `session.php` para configurar cookies de sessão com `httponly` e `samesite`.


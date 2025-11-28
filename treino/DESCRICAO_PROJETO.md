# Sistema de Treinos – Visão Geral

## Problema e Motivação
- Necessidade de organizar treinos diários e comunicá-los a alunos de forma centralizada.
- Controle de presença via check-in com limite de vagas por horário, reduzindo superlotação.
- Diferenciação de perfis (professor/aluno) para edição segura dos treinos.

## Tecnologias Utilizadas
- **Backend/PHP**: PHP 8+ com PDO para acesso ao MySQL.
- **Banco de Dados**: MySQL 8; o script `sistema_treinos.sql` cria tabelas (treinos, exercícios,
usuários, check-ins, personal_records) e popula dados iniciais.
- **Frontend**: Bootstrap 5 (CDN) para UI responsiva; HTML/CSS customizados.
- **Sessões**: PHP sessions para autenticação e controle de permissões.

## Estrutura Principal
- `conexao.php`: conexão PDO com MySQL.
- `login.php` / `cadastro.php`: autenticação e criação de contas de aluno; criação de professor
desabilitada na UI.
- `index.php` (abertura após login): lista treinos disponíveis.
- `treino.php`: exibição detalhada do treino, check-in de alunos e edição restrita ao professor
responsável.
- `sistema_treinos.sql`: DDL + dados de exemplo (professores, alunos, treinos e exercícios).

## Funcionalidades
- **Autenticação**: login com senha hash (bcrypt), sessão segura via `session_regenerate_id`.
- **Perfis**: professor (pode editar treinos que criou) e aluno (leitura e check-in).
- **Treinos**:
- Exibição dos blocos Strength, Skill e Metcon (com time cap e observações) quando fora do modo
edição.
- Edição de treinos somente pelo professor autor (nome, data, blocos, time cap, observações).
- **Exercícios/Acessórios**:
- Lista colapsável de exercícios acessórios por treino.
- No modo edição, o professor pode adicionar, atualizar carga/repetições ou excluir exercícios.
- **Check-in**:
- Colapsável, com horários padrão e contagem de vagas.
- O aluno confirma, atualiza ou cancela seu horário; o professor vê a ocupação.
- **Personal Records**: tabela e chaves preparadas para registrar PRs por usuário (não exibido na UI
atual).

## Fluxo Básico do Usuário
1. Login em `login.php` (e-mail e senha).
2. Acesso à home com treinos; ao clicar, abre `treino.php`.
3. Aluno: consulta treinos e faz check-in. Professor: pode editar treinos e acessórios.

## Considerações de Segurança
- Prepared statements em todas as queries.
- Hash de senha com `password_hash` / `password_verify` (bcrypt).
- Controles de autorização baseados em sessão e `tipo_usuario`.

## Dados de Exemplo
- Professores: `ana.silva@boxfit.com`, `bruno.costa@boxfit.com` (senha: `password`).
- Alunos: `joao.almeida@alunos.com`, `maria.souza@alunos.com` (senha: `password`).
- Treinos e acessórios pré-carregados em `sistema_treinos.sql`.

## Como Rodar (resumo)
1. Importar `sistema_treinos.sql` no MySQL.
2. Ajustar credenciais em `conexao.php` se necessário.
3. Acessar `login.php` pelo servidor (ex.: `http://localhost/treino/login.php`).
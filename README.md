**📰 Projeto de Teste – Página de Notícias**

**📌 Sobre o Projeto**

Este projeto foi desenvolvido como parte de um teste prático, utilizando Laravel para implementar uma página de notícias dinâmica.
O objetivo foi criar uma aplicação que exiba a notícia mais recente em destaque e apresente uma listagem paginada das demais notícias, seguindo boas práticas de desenvolvimento.

**⚙️ Requisitos Básicos**

Para executar o projeto corretamente, é necessário ter instalado:

PHP 8.3 (com extensões comuns habilitadas: pdo-mysql, mbstring, openssl, tokenizer, xml, ctype, json, curl)

Composer (gerenciador de dependências do PHP)

MySQL 8+ (ou compatível)

Servidor local (ex.: Laragon, XAMPP, WAMP ou MAMP)

**Passos para Instalação**

Clonar o repositório

git clone https://github.com/GRodriguesds/zaite-laravel.git
cd zaite-laravel

- Instalar as dependências

composer install
npm install && npm run dev

- Configurar o ambiente

Copiar o arquivo .env.example para .env

- Ajustar as credenciais do banco de dados

DB_DATABASE = noticias_db
DB_USERNAME = root 
DB_PASSWORD = ""

- Rodar as migrations

php artisan migrate

- Iniciar o servidor

php artisan serve


**Acesse no navegador:**
http://localhost:8000/noticias


**Estrutura Implementada**

Controller: NoticiaController para gerenciar listagem e exibição das notícias;
Model: Noticia representando a entidade no banco de dados;
Views (Blade): Templates para exibir a listagem e página de notícia;
Migrations: 2025_09_08_200051_create_noticias_table.php (essencial para o projeto);

Outras migrations (users, cache, jobs) são padrão do Laravel, não sendo utilizadas diretamente aqui, mas podem ser mantidas sem problemas;

index → Página inicial com listagem paginada das notícias;
show → Página de exibição da notícia em destaque e demais relacionadas;
Banco de Dados: Tabela noticias criada via migration;
Front-end: Utilização de Blade Templates com layout organizado;

**Como Testar**

Acesse a página inicial para visualizar todas as notícias paginadas;
Clique em “Ver notícia” para abrir a página individual de cada notícia;
As notícias são carregadas do banco de dados MySQL configurado localmente;

**Informações Adicionais**

Projeto rodando em ambiente Laragon local;
Criada uma nova página inicial (index) antes da visualização da notícia aberta;
Todo o fluxo de migrations, controllers, rotas, validações e blades foi implementado seguindo as boas práticas do Laravel.


**Autor: Gabriel Rodrigues**

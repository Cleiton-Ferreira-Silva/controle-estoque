# Sistema de controle de estoque

Um sistema de gerenciamento de estoque para comerciantes onde facilitar o controle e a organização do estoque de produtos.

## Funcionalidades

* Cadastro e listagem de recursos principais
* Registro de entradas e saídas (ou fluxo principal do sistema)
* Validações de regras de negócio e status HTTP adequados

## Tecnologias utilizadas

* PHP 8.x
* Laravel 13
* Eloquent ORM
* MySQL

## Como rodar o projeto

1. Clone o repositório:
   ```bash
   git clone https://github.com/Cleiton-Ferreira-Silva/controle-estoque.git
   cd controle-estoque

2. Instale as dependências PHP (front-end):
    ```bash
    composer install
    npm install

3. Configure o ambiente e gere a chave da aplicação:
    ```bash
    cp .env.example .env
    php artisan key:generate

4. Configure o banco de dados no .env e rode as migrations:
    ```bash
    php artisan migrate
5. Inicie o servidor local:
    ```bash
    php artisan serve
    npm run dev // para o frontend

## Principais rota / endpoints
 em desenvolvimento

## Decisões técnicas

- Transações com DB::transaction e bloqueio de linha (lockForUpdate) para evitar inconsistência de saldo em operações simultâneas.

- Histórico de movimentações sem edição ou exclusão direta para manter rastreabilidade.

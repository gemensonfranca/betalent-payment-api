# Payment Gateway API

API desenvolvida em **Laravel 12** para gerenciamento de pagamentos utilizando múltiplos gateways com fallback automático baseado em prioridade.

O sistema permite:

* Processar compras
* Consultar transações
* Realizar reembolsos
* Gerenciar gateways
* Gerenciar clientes, produtos e usuários
* Controle de acesso baseado em **roles**

---

# Tecnologias

* PHP 8+
* Laravel 12
* Laravel Sanctum (autenticação)
* Docker
* SQLite / MySQL
* PHPUnit

---

# Requisitos

Antes de executar o projeto é necessário ter instalado:

* PHP 8+
* Composer
* Docker
* Docker Compose
* Git

---

# Instalação

Clone o projeto

```
git clone https://github.com/seu-repositorio/payment-gateway-api.git
```

Entre na pasta

```
cd payment-gateway-api
```

Copie o arquivo de ambiente

```
cp .env.example .env
```

---

# Executando com Docker

Subir containers

```
docker compose up -d --build
```

Entrar no container da aplicação

```
docker exec -it app bash
```

Instalar dependências

```
composer install
```

Gerar chave da aplicação

```
php artisan key:generate
```

Rodar migrations

```
php artisan migrate
```

Popular banco (caso exista seeder)

```
php artisan db:seed
```

A aplicação ficará disponível em

```
http://localhost:8000
```

---

# Executando sem Docker

Instalar dependências

```
composer install
```

Copiar env

```
cp .env.example .env
```

Gerar chave

```
php artisan key:generate
```

Rodar migrations

```
php artisan migrate
```

Executar servidor

```
php artisan serve
```

---

# Usuários para Teste

Todos possuem senha:

```
123456
```

| Role    | Email                                       |
| ------- | ------------------------------------------- |
| USER    | [user@test.com](mailto:user@test.com)       |
| FINANCE | [finance@test.com](mailto:finance@test.com) |
| MANAGER | [manager@test.com](mailto:manager@test.com) |
| ADMIN   | [admin@test.com](mailto:admin@test.com)     |

---

# Autenticação

Login na API

```
POST /api/login
```

Body

```
{
  "email": "admin@test.com",
  "password": "123456"
}
```

Resposta

```
{
  "token": "token_aqui"
}
```

Enviar token no header

```
Authorization: Bearer TOKEN
```

---

# Lista de Endpoints

## Autenticação

### Login

```
POST /api/login
```

Acesso: público

---

# Gateways

## Listar gateways

```
GET /api/gateways
```

Roles permitidas

```
ADMIN
```

---

## Ativar / Desativar gateway

```
PATCH /api/gateways/{id}/toggle
```

Roles

```
ADMIN
```

---

## Atualizar prioridade

```
PATCH /api/gateways/{id}/priority
```

Body

```
{
  "priority": 5
}
```

Roles

```
ADMIN
```

---

# Purchase

## Criar compra

```
POST /api/purchase
```

Roles

```
USER
ADMIN
```

Body

```
{
  "client_id": 1,
  "product_id": 1,
  "card_number": "4111111111111111",
  "card_holder": "John Doe",
  "card_expiration": "12/30",
  "card_cvv": "123"
}
```

---

# Transações

## Listar transações

```
GET /api/transactions
```

Roles

```
USER
ADMIN
MANAGER
FINANCE
```

---

## Detalhar transação

```
GET /api/transactions/{id}
```

Roles

```
USER
ADMIN
MANAGER
FINANCE
```

---

## Realizar refund

```
POST /api/transactions/{id}/refund
```

Roles

```
ADMIN
FINANCE
```

Body

```
{
  "reason": "Customer request"
}
```

---

# Clientes

## Listar clientes

```
GET /api/clients
```

Roles

```
ADMIN
MANAGER
FINANCE
```

---

## Detalhar cliente

```
GET /api/clients/{id}
```

Retorna cliente com transações

Roles

```
ADMIN
MANAGER
FINANCE
```

Resposta exemplo

```
{
  "id": 1,
  "name": "Client Name",
  "email": "client@email.com",
  "transactions": []
}
```

---

# Produtos

## Listar produtos

```
GET /api/products
```

Roles

```
ADMIN
MANAGER
FINANCE
```

---

## Criar produto

```
POST /api/products
```

Body

```
{
  "name": "Product Test",
  "price": 100
}
```

Roles

```
ADMIN
MANAGER
FINANCE
```

---

## Atualizar produto

```
PUT /api/products/{id}
```

Body

```
{
  "name": "Updated Product",
  "price": 200
}
```

Roles

```
ADMIN
MANAGER
FINANCE
```

---

## Deletar produto

```
DELETE /api/products/{id}
```

Roles

```
ADMIN
MANAGER
FINANCE
```

---

# Usuários

## Listar usuários

```
GET /api/users
```

Roles

```
ADMIN
MANAGER
```

---

## Criar usuário

```
POST /api/users
```

Body

```
{
  "name": "New User",
  "email": "new@test.com",
  "password": "123456",
  "role": "USER"
}
```

Roles

```
ADMIN
MANAGER
```

---

# Executando Testes

Rodar todos os testes

```
php artisan test
```

ou

```
vendor/bin/phpunit
```

---

# Regras de Negócio

* Transações são enviadas para gateways ativos
* Gateways são utilizados com base em **prioridade**
* Caso um gateway falhe, o próximo gateway ativo é utilizado
* Apenas usuários autorizados podem realizar operações sensíveis

---

# Melhorias Futuras

* Retry automático de gateway
* Monitoramento de falhas
* Cache de gateways ativos
* Filas para processamento assíncrono
* Observabilidade e métricas
* Logs estruturados

---

# Autor

Projeto desenvolvido como parte de desafio técnico.

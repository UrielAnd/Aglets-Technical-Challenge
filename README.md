# Aglets – API de Gerenciamento de Produtos

API REST em Laravel para cadastro, listagem, atualização e remoção de produtos, com frontend simples integrado.

---

## Requisitos

- PHP >= 8.2
- Composer
- SQLite (incluso no PHP) **ou** MySQL/PostgreSQL

---

## Instalação

```bash
# 1. Instalar dependências PHP
composer install

# 2. Copiar o arquivo de ambiente
cp .env.example .env

# 3. Gerar a chave da aplicação
php artisan key:generate
```

---

## Configuração do banco de dados

### SQLite (mais simples – sem instalação extra)

No arquivo `.env`, mantenha ou ajuste:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/absoluto/para/database/database.sqlite
```

Crie o arquivo do banco:

```bash
touch database/database.sqlite
```

### MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aglets
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

---

## Executar as migrations

```bash
php artisan migrate
```

---

## Iniciar a aplicação

```bash
php artisan serve
```

Acesse em: [http://localhost:8000](http://localhost:8000)

---

## Endpoints da API

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/products` | Listar produtos (com filtros e paginação) |
| POST | `/api/products` | Criar produto |
| GET | `/api/products/{id}` | Exibir produto |
| PUT | `/api/products/{id}` | Atualizar produto |
| DELETE | `/api/products/{id}` | Remover produto |

### Parâmetros de filtro (GET /api/products)

| Parâmetro | Tipo | Descrição |
|-----------|------|-----------|
| `name` | string | Busca parcial por nome |
| `min_price` | number | Preço mínimo |
| `max_price` | number | Preço máximo |
| `min_stock` | number | Estoque mínimo |
| `max_stock` | number | Estoque máximo |
| `page` | int | Página atual (padrão: 1) |
| `per_page` | int | Itens por página (padrão: 15) |

**Exemplo:**
```
GET /api/products?name=mouse&min_price=50&max_price=200&page=1
```

### Corpo das requisições (JSON)

```json
{
  "name": "Mouse Gamer",
  "description": "Mouse com 6 botões",
  "price": 149.90,
  "stock": 50
}
```

---

## Executar os testes

```bash
php artisan test
```
## Cache

A listagem de produtos utiliza cache para reduzir consultas ao banco de dados. A estratégia adotada cacheia apenas os **IDs** dos produtos resultantes dos filtros aplicados — e não o objeto paginador inteiro — evitando problemas de desserialização.

- **TTL:** 60 segundos por conjunto de filtros
- **Invalidação:** automática em qualquer operação de escrita (`POST`, `PUT`, `DELETE`)
- **Driver padrão:** `file` (configurável em `.env` via `CACHE_STORE`)


Os testes usam SQLite em memória (configurado em `phpunit.xml`) e não afetam o banco de dados da aplicação.

---

## Estrutura relevante do projeto

```
app/
  Http/
    Controllers/Api/ProductController.php  ← CRUD + cache
    Requests/StoreProductRequest.php       ← validação de criação
    Requests/UpdateProductRequest.php      ← validação de atualização
    Resources/ProductResource.php          ← padronização de resposta
  Models/Product.php
database/
  factories/ProductFactory.php
  migrations/*_create_products_table.php
routes/
  api.php     ← rotas da API
  web.php     ← rota do frontend
resources/views/welcome.blade.php          ← frontend
tests/Feature/ProductTest.php              ← testes automatizados
respostas.md                               ← respostas teóricas
```

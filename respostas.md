# Respostas das Perguntas Teóricas

## 4.1 API Resources no Laravel

**Qual é o objetivo de utilizar API Resources?**

API Resources são classes responsáveis por transformar um Model (ou coleção de Models) em uma estrutura JSON padronizada antes de enviá-la ao cliente. Elas agem como uma camada de transformação entre o banco de dados e a resposta da API.

**Em quais situações eles são úteis?**

- Quando é preciso expor apenas um subconjunto dos campos do Model (evitar expor campos internos como `password`, `remember_token`, etc.)
- Quando o formato do JSON precisa diferir da estrutura do banco de dados (renomear campos, formatar datas, calcular valores derivados)
- Quando a mesma API é consumida por diferentes clientes que esperam respostas consistentes
- Ao incluir relacionamentos condicionalmente na resposta

---

## 4.2 Organização de Validação em Laravel

Usar **Form Requests** (classes específicas de validação) em vez de validar diretamente no controller traz vantagens claras:

**Organização:** O controller fica responsável apenas por orquestrar a lógica de negócio. Regras de validação ficam isoladas em sua própria classe, seguindo o princípio de responsabilidade única.

**Manutenção:** Quando as regras precisam mudar, há um único lugar para alterar. Não é necessário buscar validações espalhadas por vários métodos do controller.

**Reutilização:** A mesma classe de validação pode ser usada em múltiplos controllers ou métodos se as regras forem as mesmas, sem duplicação de código.

---

## 4.3 Testes Automatizados no Laravel

**1. Para que servem testes automatizados?**

Testes automatizados garantem que a aplicação se comporta conforme o esperado após mudanças no código. Eles permitem detectar regressões rapidamente, documentam o comportamento esperado dos endpoints e aumentam a confiança para refatorar ou evoluir a aplicação sem quebrar funcionalidades existentes.

**2. Como testar um endpoint de API com PHPUnit no Laravel?**

**Onde o teste é criado:**
Em `tests/Feature/`, pois testes de feature cobrem a pilha completa (rotas → controller → banco de dados).

```
php artisan make:test ProductTest
```

**Como o endpoint é testado:**
O Laravel disponibiliza métodos HTTP (`getJson`, `postJson`, `putJson`, `deleteJson`) que fazem requisições à aplicação sem precisar de um servidor real. A trait `RefreshDatabase` garante que o banco começa limpo a cada teste.

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product(): void
    {
        $response = $this->postJson('/api/products', [
            'name'  => 'Tênis',
            'price' => 199.90,
            'stock' => 10,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Tênis');

        $this->assertDatabaseHas('products', ['name' => 'Tênis']);
    }
}
```

**Como executar os testes:**
```bash
php artisan test
# ou apenas os testes de produto:
php artisan test --filter=ProductTest
```

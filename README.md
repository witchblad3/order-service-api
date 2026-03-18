# API сервиса управления заказами

Тестовое задание реализовано в стиле:

- **тонкий контроллер**
- **FormRequest → DTO (Spatie Laravel Data) → Action**
- **вся работа с Eloquent и БД вынесена в repository layer**
- **ответы через API Resources**
- **ошибки — единый JSON**
- **очередь Redis + Job на экспорт заказа**
- **Docker: app + nginx + mysql + redis**

## Архитектура

### Поток запроса

`Request -> DTO -> Action -> Repository -> Resource`

Пример из проекта:

- `StoreOrderRequest`
- `CreateOrderDto`
- `CreateOrderAction`
- `OrderRepositoryInterface`, `ProductRepositoryInterface`, `CustomerRepositoryInterface`
- `OrderResource`

### Основные директории

```text
app/
  Actions/
  Dto/
  Enums/
  Exceptions/
  Http/
    Controllers/
    Requests/
    Resources/
  Jobs/
  Models/
  Repositories/
```

## Что реализовано

### REST API `/api/v1`

- `GET /products` — список товаров, фильтрация по `category`, поиск по `name/sku`, пагинация
- `POST /orders` — создание заказа, проверка остатков, транзакция, атомарное списание stock
- `GET /orders` — список заказов, фильтры `status`, `customer_id`, `date_from`, `date_to`
- `GET /orders/{id}` — детали заказа
- `PATCH /orders/{id}/status` — смена статуса с валидацией переходов

### Статусы заказа

```text
new -> confirmed -> processing -> shipped -> completed
new -> cancelled
confirmed -> cancelled
```

### Очередь

При переходе заказа в статус `confirmed` диспатчится `ExportOrderJob`.

- endpoint для экспорта берётся из `ORDER_EXPORT_URL`
- в бою можно использовать реальную интеграцию
- в тестах можно использовать `Http::fake()`
- у джобы `public int $tries = 3`

## Установка и запуск

### 1. Поднять контейнеры

```bash
docker compose up -d --build
```

### 2. Установить зависимости

```bash
docker compose exec app composer install
```

### 3. Скопировать env и сгенерировать ключ

```bash
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate
```

### 4. Накатить миграции и сиды

```bash
docker compose exec app php artisan migrate --seed
```

### 5. Запустить очередь

```bash
docker compose exec app php artisan queue:work --tries=3
```

### 6. Запустить тесты

```bash
docker compose exec app php artisan test
```
JSON для POSTMAN
```
{
  "info": {
    "_postman_id": "f8a7d5d2-2a65-4e6f-8f62-3b2c5c1e9a11",
    "name": "Order Service API",
    "description": "Коллекция для ручной проверки API сервиса заказов",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "variable": [
    {
      "key": "baseUrl",
      "value": "http://localhost:8080/api/v1"
    },
    {
      "key": "customerId",
      "value": "1"
    },
    {
      "key": "productId1",
      "value": "1"
    },
    {
      "key": "productId2",
      "value": "2"
    },
    {
      "key": "orderId",
      "value": "1"
    }
  ],
  "item": [
    {
      "name": "Products",
      "item": [
        {
          "name": "Get products",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              }
            ],
            "url": {
              "raw": "{{baseUrl}}/products",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "products"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Get products with filters",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              }
            ],
            "url": {
              "raw": "{{baseUrl}}/products?category=engine&search=sku&page=1&per_page=10",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "products"
              ],
              "query": [
                {
                  "key": "category",
                  "value": "engine"
                },
                {
                  "key": "search",
                  "value": "sku"
                },
                {
                  "key": "page",
                  "value": "1"
                },
                {
                  "key": "per_page",
                  "value": "10"
                }
              ]
            }
          },
          "response": []
        }
      ]
    },
    {
      "name": "Orders",
      "item": [
        {
          "name": "Create order",
          "event": [
            {
              "listen": "test",
              "script": {
                "type": "text/javascript",
                "exec": [
                  "pm.test('Status code is 201', function () {",
                  "    pm.response.to.have.status(201);",
                  "});",
                  "",
                  "const json = pm.response.json();",
                  "",
                  "if (json && json.data && json.data.id) {",
                  "    pm.collectionVariables.set('orderId', json.data.id);",
                  "}"
                ]
              }
            }
          ],
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"customer_id\": {{customerId}},\n  \"items\": [\n    {\n      \"product_id\": {{productId1}},\n      \"quantity\": 2\n    },\n    {\n      \"product_id\": {{productId2}},\n      \"quantity\": 1\n    }\n  ]\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Get orders",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              }
            ],
            "url": {
              "raw": "{{baseUrl}}/orders",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Get orders with filters",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              }
            ],
            "url": {
              "raw": "{{baseUrl}}/orders?status=new&customer_id={{customerId}}&date_from=2026-03-01&date_to=2026-03-31&page=1&per_page=10",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders"
              ],
              "query": [
                {
                  "key": "status",
                  "value": "new"
                },
                {
                  "key": "customer_id",
                  "value": "{{customerId}}"
                },
                {
                  "key": "date_from",
                  "value": "2026-03-01"
                },
                {
                  "key": "date_to",
                  "value": "2026-03-31"
                },
                {
                  "key": "page",
                  "value": "1"
                },
                {
                  "key": "per_page",
                  "value": "10"
                }
              ]
            }
          },
          "response": []
        },
        {
          "name": "Get order by id",
          "request": {
            "method": "GET",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              }
            ],
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Change order status to confirmed",
          "request": {
            "method": "PATCH",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"status\": \"confirmed\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}/status",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}",
                "status"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Change order status to processing",
          "request": {
            "method": "PATCH",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"status\": \"processing\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}/status",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}",
                "status"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Change order status to shipped",
          "request": {
            "method": "PATCH",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"status\": \"shipped\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}/status",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}",
                "status"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Change order status to completed",
          "request": {
            "method": "PATCH",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"status\": \"completed\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}/status",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}",
                "status"
              ]
            }
          },
          "response": []
        },
        {
          "name": "Cancel order",
          "request": {
            "method": "PATCH",
            "header": [
              {
                "key": "Accept",
                "value": "application/json"
              },
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"status\": \"cancelled\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/orders/{{orderId}}/status",
              "host": [
                "{{baseUrl}}"
              ],
              "path": [
                "orders",
                "{{orderId}}",
                "status"
              ]
            }
          },
          "response": []
        }
      ]
    }
  ]
}
```
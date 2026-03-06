# API для подачи и обработки заявок на займ

## Запуск проекта

**Требования:**
- Docker
- Docker Compose

**Параметры:**
- Сервер приложения: `http://localhost:80`
- База данных PostgreSQL: `localhost:5432`
  - Название БД: `loans`
  - Пользователь: `user`
  - Пароль: `password`

**Запуск:**

1. Запустить контейнеры:
```bash
docker-compose up -d
```

2. Установить зависимости:
```bash
docker-compose exec php composer install
```

3. Применить миграции:
```bash
docker-compose exec php php yii migrate --interactive=0
```

## Эндпоинты API

### POST /requests

Подача заявки на займ.

**Запрос:**
```json
{
  "user_id": 1,
  "amount": 3000,
  "term": 30
}
```

**Ответ (201):**
```json
{
  "result": true,
  "id": 42
}
```

**Ответ (400):**
```json
{
  "result": false
}
```

### GET /processor

Обработка ожидающих заявок.

**Параметры:**
- `delay` (int, опционально) - задержка обработки в секундах

**Ответ (200):**
```json
{
  "result": true
}
```

## Архитектура

Проект следует слоистой архитектуре:
- **Controllers** - прием HTTP запросов
- **Services** - бизнес-логика
- **Repositories** - работа с данными
- **Models** - ActiveRecord модели

Обработка заявок поддерживает параллельное выполнение с использованием `FOR UPDATE SKIP LOCKED`.

## Затраченное время

Примерно 3 часа.

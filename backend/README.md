# Backend API

PHP REST API для приложения Showcase Games.

## Требования

- PHP 7.4+
- SQLite3 (встроен в PHP)

## Запуск

1. Убедитесь, что вы находитесь в папке backend
2. Запустите PHP сервер:

```bash
php -S localhost:8000
```

API будет доступен по адресу: http://localhost:8000

## Endpoints

### GET /games
Возвращает список всех игр.

**Заголовки:**
```
Authorization: Basic demo-token-123
```

**Ответ:**
```json
[
  {
    "id": 1,
    "slug": "cyberpunk-2077",
    "name": "Cyberpunk 2077",
    "poster": "/images/cyberpunk-2077.jpg",
    "rating": 8.5
  }
]
```

### GET /game/{slug}
Возвращает детальную информацию об игре.

**Заголовки:**
```
Authorization: Basic demo-token-123
```

**Ответ:**
```json
{
  "id": 1,
  "slug": "cyberpunk-2077",
  "name": "Cyberpunk 2077",
  "description": "An open-world action-adventure story...",
  "released": "2020-12-10",
  "poster": "/images/cyberpunk-2077.jpg",
  "rating": 8.5
}
```

## База данных

Используется SQLite3. База данных создается автоматически при первом запуске в файле `games.db`.

В базе данных хранится 10 игр с полной информацией.

## Авторизация

Для демонстрации используется простой Basic токен: `demo-token-123`

Любой запрос с заголовком `Authorization: Basic xxx` будет принят. 
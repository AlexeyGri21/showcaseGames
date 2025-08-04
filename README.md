# Showcase Games

SPA приложение - витрина игр, реализованное с backend на PHP и frontend на React.

## Структура проекта

```
showcaseGames/
├── backend/           # PHP API
├── frontend/          # React приложение
└── readme.md         # Техническое задание
```

## Требования

- PHP 7.4+
- Node.js 14+
- npm или yarn

## Запуск приложения

### 1. Запуск Backend (PHP API)

1. Перейдите в папку backend:
```bash
cd backend
```

2. Запустите PHP сервер:
```bash
php -S localhost:8000
```

Backend будет доступен по адресу: http://localhost:8000

### 2. Запуск Frontend (React)

1. Перейдите в папку frontend:
```bash
cd frontend
```

2. Установите зависимости:
```bash
npm install
```

3. Запустите приложение:
```bash
npm start
```

Frontend будет доступен по адресу: http://localhost:3000

## API Endpoints

### GET /games
Возвращает список всех игр с базовой информацией.

**Заголовки:**
- Authorization: Basic demo-token-123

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
- Authorization: Basic demo-token-123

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

## Функциональность

### Frontend
- ✅ Адаптивная верстка
- ✅ Сборка на webpack
- ✅ React с hooks
- ✅ Верстка с нуля без UI-библиотек
- ✅ Главная страница (Каталог игр)
- ✅ Страница игры
- ✅ Сортировка по рейтингу

### Backend
- ✅ REST API на PHP
- ✅ SQLite база данных
- ✅ Basic авторизация
- ✅ Endpoint /games
- ✅ Endpoint /game/{slug}
- ✅ 10 игр в базе данных

## Технологии

**Backend:**
- PHP 7.4+
- SQLite3
- REST API

**Frontend:**
- React 18
- React Router DOM
- Webpack 5
- CSS3 (адаптивная верстка)

## Авторизация

Для демонстрации используется простой Basic токен: `demo-token-123`

В реальном проекте следует реализовать полноценную систему авторизации.
# Frontend React App

React приложение для витрины игр.

## Требования

- Node.js 14+
- npm или yarn

## Установка и запуск

1. Установите зависимости:
```bash
npm install
```

2. Запустите приложение:
```bash
npm start
```

Приложение будет доступно по адресу: http://localhost:3000

## Доступные скрипты

- `npm start` - Запуск в режиме разработки
- `npm run build` - Сборка для продакшена
- `npm run dev` - Запуск в режиме разработки (альтернатива)

## Структура проекта

```
frontend/
├── public/
│   ├── index.html
│   └── images/
├── src/
│   ├── components/
│   │   ├── Header.js
│   │   ├── GameCatalog.js
│   │   ├── GameCard.js
│   │   └── GameDetail.js
│   ├── styles/
│   │   ├── global.css
│   │   ├── App.css
│   │   ├── Header.css
│   │   ├── GameCatalog.css
│   │   ├── GameCard.css
│   │   └── GameDetail.css
│   ├── App.js
│   └── index.js
├── package.json
└── webpack.config.js
```

## Функциональность

- ✅ Адаптивная верстка
- ✅ Сборка на webpack
- ✅ React с hooks
- ✅ Верстка с нуля без UI-библиотек
- ✅ Главная страница (Каталог игр)
- ✅ Страница игры
- ✅ Сортировка по рейтингу

## Технологии

- React 18
- React Router DOM
- Webpack 5
- CSS3 (адаптивная верстка)
- Babel

## API

Приложение взаимодействует с backend API по адресу http://localhost:8000

Убедитесь, что backend запущен перед запуском frontend. 
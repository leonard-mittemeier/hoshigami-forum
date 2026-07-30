<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>
# Hoshigami Forum — форум на Laravel с реальным чатом (AI-Assisted Development)

**Версия:** 1.0.0  
**Автор:** Михаил Бирюков  
**GitHub:** [leonard-mittemeier](https://github.com/leonard-mittemeier)  
**Технологии:** Laravel 10.x, PHP 8.1+, MySQL, WebSocket (Node.js + Socket.io), Tailwind CSS

---

## 📌 Описание проекта

Полноценный форум с реальным чатом, системой тем и ответов, админ-панелью и уведомлениями. Проект демонстрирует глубокое владение Laravel, архитектурой MVC, WebSocket-соединениями и современными frontend-технологиями.

Проект создан с использованием **AI-Assisted Development (Vibe Coding)**, где часть кода была сгенерирована через ChatGPT и DeepSeek, а затем доработана для production-качества.

---

## 🚀 Основные возможности

- 📝 **Темы и ответы** — создание, редактирование, удаление
- 💬 **Реальный чат** — WebSocket (Node.js + Socket.io)
- 👤 **Авторизация** — регистрация, вход, роли (пользователь/админ)
- 🔔 **Уведомления** — о новых ответах и сообщениях
- 🛠️ **Админ-панель** — управление пользователями, темами, категориями
- 📱 **Адаптивный дизайн** — Tailwind CSS

---

## 🤖 AI-Assisted Development (Vibe Coding)

Этот проект построен с использованием методологии **Vibe Coding**. AI использовался для генерации кода, а я — для ревью, оптимизации и обеспечения production-качества.

### Как я использовал AI:

| Этап | Что делал AI | Что делал я |
|------|--------------|-------------|
| **Архитектура** | Предложил структуру MVC с WebSocket | Настроил сервисный слой и репозитории |
| **Модели и миграции** | Сгенерировал модели Eloquent и миграции | Оптимизировал связи (relationships) и индексы |
| **Контроллеры** | Написал базовые CRUD-контроллеры | Добавил валидацию, политики доступа, обработку ошибок |
| **Чат (WebSocket)** | Сгенерировал сервер на Node.js + Socket.io | Настроил аутентификацию, логирование, переподключение |
| **UI/Админка** | Создал шаблоны на Blade + Tailwind | Доработал UX, анимации, адаптивность |

### Пример промта, который я использовал:
"Создай форум на Laravel с:

Авторизацией (регистрация, вход, роли пользователь/админ)

Темы и ответы (CRUD)

Реальный чат с WebSocket (Node.js + Socket.io)

Уведомления о новых ответах

Админ-панель для управления пользователями и темами

Дизайн на Tailwind CSS с адаптивностью"

text

### Результаты AI-ассистированной разработки:

- ⏱️ **Сократил время разработки на 50%**
- 🧹 **Код соответствует PSR-12 стандартам**
- 🔒 **Безопасность внедрена на всех уровнях**
- 🚀 **Готов к деплою на production**

---

## 🛠️ Технологии

| Технология | Назначение |
|------------|------------|
| Laravel 10.x | PHP-фреймворк |
| PHP 8.1+ | Язык программирования |
| MySQL | База данных |
| Node.js + Socket.io | WebSocket-сервер для чата |
| Tailwind CSS | UI-фреймворк |
| Composer | Менеджер зависимостей |
| Git | Система контроля версий |

---

## 📁 Структура проекта
hoshigami-forum/
├── app/ # Модели, контроллеры, сервисы
├── bootstrap/ # Загрузчик фреймворка
├── chat-server/ # WebSocket-сервер (Node.js)
├── config/ # Конфигурационные файлы
├── database/ # Миграции и сидеры
├── public/ # Публичная директория
├── resources/ # Шаблоны, CSS, JS
├── routes/ # Маршруты (web, api, chat)
├── storage/ # Кеш, логи, загрузки
├── tests/ # Тесты
└── README.md # Документация

text

---

## 🚀 Установка и запуск

### 1. Клонировать репозиторий
```bash
git clone https://github.com/leonard-mittemeier/hoshigami-forum.git
cd hoshigami-forum
2. Установить зависимости PHP
bash
composer install
3. Настроить окружение
bash
cp .env.example .env
php artisan key:generate
Настройте параметры подключения к БД в .env

4. Запустить миграции
bash
php artisan migrate --seed
5. Установить зависимости Node.js
bash
npm install
6. Запустить WebSocket-сервер (в отдельном терминале)
bash
cd chat-server
npm install
node server.js
7. Запустить Laravel
bash
php artisan serve
📝 Планы по развитию
□ Добавить систему лайков
□ Реализовать поиск по форуму
□ Добавить приватные сообщения
□ Внедрить систему репутации
□ Добавить экспорт/импорт данных
👤 Автор
Михаил Бирюков
GitHub: leonard-mittemeier
Email: djonshepard27@gmail.com
Telegram: @John_ShepardSRX

📄 Лицензия
MIT License. Подробности в файле LICENSE.

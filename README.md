# Task Manager API — Документация (Swagger Style)

Базовый URL:
http://localhost:8877/api/

Аутентификация:
Bearer Token (Laravel Sanctum)
Заголовок:
Authorization: Bearer {token}

Middleware:
auth:sanctum — обязателен для всех CRUD операций и logout

------------------------------------------------------------
Содержание
------------------------------------------------------------
- Аутентификация
    - Регистрация
    - Авторизация
    - Выход (auth:sanctum)
- Управление задачами (auth:sanctum)
    - Получение списка задач
    - Создание задачи
    - Получение задачи по ID
    - Обновление задачи
    - Удаление задачи
- Технические особенности
- Запуск проекта
- Postman Collection

------------------------------------------------------------
Аутентификация
------------------------------------------------------------

Регистрация пользователя
POST /api/registration

Request Body:
{
"email": "user@example.com",
"password": "password123",
"gender": "male"
}

Response 200:
{
"message": "Registration successful for user email user@example.com"
}

------------------------------------------------------------

Авторизация пользователя
POST /api/login

Request Body:
{
"email": "user@example.com",
"password": "password123"
}

Response 200:
{
"user": {
"id": 1,
"email": "user@example.com",
"gender": "male"
},
"token": "1|EXAMPLE_TOKEN_VALUE"
}

------------------------------------------------------------

Выход из системы (auth:sanctum)
GET /api/logout

Response 200:
{
"message": "Successfully logged out"
}

------------------------------------------------------------
Управление задачами (все эндпоинты защищены middleware auth:sanctum)
------------------------------------------------------------

Получение списка задач
GET /api/tasks

Query параметры:
assigner_ids[] — массив ID исполнителей
statuses[] — planned, in_progress, done
ended_at_from — дата от
ended_at_to — дата до
sort_by — ended_at, created_at, title
sort_order — asc, desc

Response 200:
{
"data": [
{
"id": 1,
"title": "Task title",
"description": "Task description",
"status": "planned",
"ended_at": "2024-12-31",
"assigner": {
"id": 1,
"name": "User Name",
"email": "user@example.com"
},
"attachments": [
{
"url": "http://localhost:8877/storage/1/document.pdf",
"name": "document",
"file_name": "document.pdf",
"size": "2.5 MB",
"mime_type": "application/pdf"
}
]
}
]
}

------------------------------------------------------------

Создание задачи
POST /api/tasks
multipart/form-data

Form Data:
title (string, required)
description (string, required)
status (string, required)
assigner_id (integer, required)
ended_at (date, optional)
files[] (file, optional, max size 10MB)

Response 200:
{
"task": {
"id": 1,
"title": "Task title",
"description": "Task description",
"status": "planned",
"assigner_id": 1,
"ended_at": "2024-12-31"
},
"notification": {
"status": "sent",
"to": "assigner@example.com"
}
}

------------------------------------------------------------

Получение задачи по ID
GET /api/tasks/{id}

Response 200:
{
"id": 1, <>
"title": "Task title",
"description": "Task description",
"status": "planned",
"ended_at": "2024-12-31",
"assigner": {
"id": 1,
"name": "User Name",
"email": "user@example.com"
},
"attachments": [
{
"url": "http://localhost:8877/storage/1/document.pdf",
"name": "document",
"file_name": "document.pdf",
"size": "2.5 MB",
"mime_type": "application/pdf"
}
]
}

------------------------------------------------------------

Обновление задачи
PUT /api/tasks/{id}
multipart/form-data

Все поля необязательные.

Response 200:
{
"message": "Task updated successfully",
"task": {
"id": 1,
"title": "Updated title",
"description": "Updated description",
"status": "in_progress",
"assigner_id": 1,
"ended_at": "2024-12-20"
}
}

------------------------------------------------------------

Удаление задачи
DELETE /api/tasks/{id}

Response 200:
{
"message": "Task deleted successfully"
}

------------------------------------------------------------
Технические особенности
------------------------------------------------------------

Файлы:
- Максимальный размер: 10MB
- Поддерживаемые форматы: изображения, PDF, документы, текстовые, архивы
- Хранятся через spatie/laravel-medialibrary
- API возвращает полный URL для каждого файла

Email-уведомления:
- Отправляются при создании задачи исполнителю
- Сохраняются как HTML в директории /sended_messages/ 
- Есть пример и шаблон.

------------------------------------------------------------
Запуск проекта
------------------------------------------------------------
docker-compose up -d
docker exec -it service_app bash
php artisan migrate --seed

------------------------------------------------------------
Postman Collection
------------------------------------------------------------
Коллекция находится в корне проекта.

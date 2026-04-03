# ✅ Todo API — Laravel REST API

A clean, fully tested REST API for managing a To-Do list, built with **Laravel 11** and **SQLite** (switchable to MySQL).

---

## Stack

| Layer      | Technology          |
|------------|---------------------|
| Language   | PHP 8.2+            |
| Framework  | Laravel 11          |
| Database   | SQLite (default) / MySQL |
| Tests      | PHPUnit 11          |

---

## Quick Start

### 1. Clone & install dependencies

```bash
git clone https://github.com/YOUR_USERNAME/todo-api.git
cd todo-api
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Set up the database (SQLite — zero config)

```bash
touch database/database.sqlite
php artisan migrate
```

Optional — seed with sample data:
```bash
php artisan db:seed
```

### 4. Start the development server

```bash
php artisan serve
# API is now available at http://localhost:8000/api
```

---

## API Reference

Base URL: `http://localhost:8000/api`

All responses are JSON. Successful responses include `"success": true`; errors include `"success": false` and an `"errors"` object.

### Task object

```json
{
  "id": 1,
  "title": "Write tests",
  "description": "Cover all endpoints with PHPUnit.",
  "status": "in_progress",
  "created_at": "2024-01-15T10:30:00.000000Z",
  "updated_at": "2024-01-15T10:30:00.000000Z"
}
```

**Status values:** `pending` | `in_progress` | `done`

---

### Endpoints

#### `GET /api/tasks` — List all tasks

```bash
curl http://localhost:8000/api/tasks
```

**Response 200**
```json
{
  "success": true,
  "data": [ /* array of task objects */ ]
}
```

---

#### `POST /api/tasks` — Create a task

| Field         | Type   | Required | Notes                                    |
|---------------|--------|----------|------------------------------------------|
| `title`       | string | ✅ yes   | Max 255 characters                       |
| `description` | string | no       | Free text                                |
| `status`      | string | no       | `pending` (default) / `in_progress` / `done` |

```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title": "Buy groceries", "description": "Milk, eggs, bread", "status": "pending"}'
```

**Response 201**
```json
{
  "success": true,
  "message": "Task created successfully.",
  "data": { /* task object */ }
}
```

**Response 422 (validation error)**
```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "title": ["The title field is required."]
  }
}
```

---

#### `GET /api/tasks/{id}` — Get a single task

```bash
curl http://localhost:8000/api/tasks/1
```

**Response 200**
```json
{
  "success": true,
  "data": { /* task object */ }
}
```

**Response 404** — task not found.

---

#### `PUT /api/tasks/{id}` — Update a task

Send only the fields you want to change (all fields are optional).

```bash
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status": "done"}'
```

**Response 200**
```json
{
  "success": true,
  "message": "Task updated successfully.",
  "data": { /* updated task object */ }
}
```

---

#### `DELETE /api/tasks/{id}` — Delete a task

```bash
curl -X DELETE http://localhost:8000/api/tasks/1
```

**Response 200**
```json
{
  "success": true,
  "message": "Task deleted successfully."
}
```

---

## Running Tests

```bash
php artisan test
# or directly:
./vendor/bin/phpunit
```

All 12 feature tests cover:
- Listing tasks (empty & populated)
- Creating tasks (valid, title-only, missing title, invalid status)
- Retrieving a task (found & 404)
- Updating a task (valid data, empty title)
- Deleting a task (found & 404)

---

## Switching to MySQL

1. Create a MySQL database named `todo_api`.
2. Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. Run migrations:

```bash
php artisan migrate
```

---

## Project Structure

```
todo-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── TaskController.php      # CRUD logic
│   │   └── Requests/
│   │       ├── StoreTaskRequest.php    # Validation for POST
│   │       └── UpdateTaskRequest.php   # Validation for PUT
│   └── Models/
│       └── Task.php                    # Eloquent model
├── database/
│   ├── factories/TaskFactory.php       # Test data factory
│   ├── migrations/..._create_tasks_table.php
│   └── seeders/DatabaseSeeder.php      # Sample data
├── routes/
│   └── api.php                         # Route definitions
├── tests/
│   └── Feature/TaskApiTest.php         # 12 feature tests
├── .env.example
└── README.md
```

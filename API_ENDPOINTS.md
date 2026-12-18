# Article Management REST API

Base URL: `http://127.0.0.1:8000/api`

## Headers

Public requests:

```http
Accept: application/json
Content-Type: application/json
```

Protected requests:

```http
Accept: application/json
Authorization: Bearer <SANCTUM_TOKEN>
Content-Type: application/json
```

## Authentication

### Register

`POST /register`

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Returns status `201` with the regular-user details and a Sanctum token.

### Login

`POST /login`

```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

### Current User

`GET /me`

Requires authentication.

### Logout

`POST /logout`

Requires authentication. Deletes the current API token.

## Regular User Articles

| Method | Endpoint | Description |
|---|---|---|
| GET | `/articles/published` | Public approved articles |
| GET | `/articles` | Current user's articles |
| POST | `/articles` | Create pending article |
| GET | `/articles/{id}` | View owned article |
| PUT/PATCH | `/articles/{id}` | Update owned article |
| DELETE | `/articles/{id}` | Delete owned article |
| PATCH | `/articles/{id}/submit` | Submit owned article for approval |

Create/update body:

```json
{
  "title": "My Article",
  "description": "Article content",
  "content": "Article content"
}
```

Use `description` or `content`. The API stores both fields in the existing `body` database column.

## Admin Articles

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/articles` | All articles; optional `?status=pending` |
| GET | `/admin/articles/pending` | Pending articles |
| GET | `/admin/articles/approved` | Approved articles |
| GET | `/admin/articles/rejected` | Rejected articles |
| PATCH | `/admin/articles/{id}/approve` | Approve article |
| PATCH | `/admin/articles/{id}/reject` | Reject article |

Moderation body:

```json
{
  "admin_note": "Optional admin feedback"
}
```

## Admin Users

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/users` | All users |
| POST | `/admin/users` | Create user |
| GET | `/admin/users/{id}` | View user |
| PUT/PATCH | `/admin/users/{id}` | Update user |
| DELETE | `/admin/users/{id}` | Delete user |

Create user body:

```json
{
  "name": "Test Admin",
  "email": "testadmin@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": 1
}
```

Roles:

- `1` = Admin
- `2` = Regular User

## Controller Structure

```text
app/Http/Controllers/Api/
├── Auth/
│   └── AuthController.php
├── User/
│   └── ArticleController.php
└── Admin/
    ├── ArticleController.php
    └── UserController.php
```

- `Auth` contains registration, login, logout, and authenticated-user APIs.
- `User` contains regular-user article APIs.
- `Admin` contains admin-only article and user management APIs.

## Standard JSON Responses

```json
{
  "success": true,
  "message": "Operation successful.",
  "data": {}
}
```

Error responses use HTTP status codes:

- `401` Unauthenticated
- `403` Forbidden role or ownership violation
- `404` Resource not found
- `422` Validation error
- `500` Server error

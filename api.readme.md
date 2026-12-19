# Laravel Article Management API for Flutter

## Base URL

http://127.0.0.1:8000/api

For a physical phone, use your computer IP address instead of localhost. Example:

http://192.168.1.10:8000/api

## Common Headers

All API requests should include:

Accept: application/json

Protected endpoints also require:

Authorization: Bearer SANCTUM_TOKEN

Content-Type: application/json

## Standard Success Response

Success: true

Message: Operation description

Data: Response data

HTTP status: 200 for normal success or 201 for newly created resources

## Standard Error Responses

401 Unauthorized

Success: false

Message: Unauthenticated

Data: null

403 Forbidden

Success: false

Message: Forbidden. Admin access required or Regular user access required.

Data: null

422 Validation Error

Success: false

Message: The given data was invalid.

Data: Validation error details

404 Not Found

Success: false

Message: Resource not found.

Data: null

## Authentication APIs

### Register

POST /register

Required fields:

name

email

password

password_confirmation

Response status: 201

Success response:

Success: true

Message: Registration successful.

Data: Created regular user and Sanctum bearer token

The Flutter app should save the returned token securely and send it as a Bearer token for protected APIs.

### Login

POST /login

Required fields:

email

password

Response status: 200

Success response:

Success: true

Message: Login successful.

Data: Authenticated user and Sanctum bearer token

### Get Current User

GET /me

Authentication: Required

Response status: 200

Success response:

Success: true

Message: Authenticated user details.

Data: Current user details

### Logout

POST /logout

Authentication: Required

Response status: 200

Success response:

Success: true

Message: Logout successful.

Data: null

The Flutter app should remove the saved token after logout.

## Public Article APIs

### View Published Articles

GET /articles/published

Authentication: Not required

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: Published articles retrieved successfully.

Data: Paginated list of approved articles only

Each article includes:

id

user_id

title

description

content

body

status

admin_note

created_at

updated_at

author

## Regular User Article APIs

### View My Articles

GET /articles

Authentication: Required

Role: Regular User with role 2

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: My articles retrieved successfully.

Data: Paginated list of articles owned by the authenticated user

### Create Article

POST /articles

Authentication: Required

Role: Regular User with role 2

Required fields:

title

description or content or body

Response status: 201

Success response:

Success: true

Message: Article created successfully.

Data: Created article with pending status

The article status is automatically set to pending. A regular user cannot approve a new article.

### View My Article

GET /articles/{articleId}

Authentication: Required

Role: Regular User with role 2

Response status: 200

Success response:

Success: true

Message: Article retrieved successfully.

Data: Requested article

Forbidden if the article belongs to another user.

### Update My Article

PUT /articles/{articleId}

PATCH /articles/{articleId}

Authentication: Required

Role: Regular User with role 2

Optional or partial fields:

title

description or content or body

Response status: 200

Success response:

Success: true

Message: Article updated successfully.

Data: Updated article

Forbidden if the article belongs to another user.

### Delete My Article

DELETE /articles/{articleId}

Authentication: Required

Role: Regular User with role 2

Response status: 200

Success response:

Success: true

Message: Article deleted successfully.

Data: null

Forbidden if the article belongs to another user.

### Submit Article for Approval

PATCH /articles/{articleId}/submit

Authentication: Required

Role: Regular User with role 2

No request body is required.

Response status: 200

Success response:

Success: true

Message: Article submitted for admin approval.

Data: Updated article with pending status

Forbidden if the article belongs to another user.

## Admin Article APIs

### View All Articles

GET /admin/articles

Authentication: Required

Role: Admin with role 1

Optional pagination: ?page=1

Optional status filter: ?status=pending

Optional status filter: ?status=approved

Optional status filter: ?status=rejected

Response status: 200

Success response:

Success: true

Message: Articles retrieved successfully.

Data: Paginated list of articles

### View Pending Articles

GET /admin/articles/pending

Authentication: Required

Role: Admin with role 1

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: Pending articles retrieved successfully.

Data: Paginated pending articles

### View Approved Articles

GET /admin/articles/approved

Authentication: Required

Role: Admin with role 1

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: Approved articles retrieved successfully.

Data: Paginated approved articles

### View Rejected Articles

GET /admin/articles/rejected

Authentication: Required

Role: Admin with role 1

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: Rejected articles retrieved successfully.

Data: Paginated rejected articles

### Approve Article

PATCH /admin/articles/{articleId}/approve

Authentication: Required

Role: Admin with role 1

Optional field:

admin_note

Response status: 200

Success response:

Success: true

Message: Article approved successfully.

Data: Updated article with approved status

Approved articles become visible through the published articles endpoint.

### Reject Article

PATCH /admin/articles/{articleId}/reject

Authentication: Required

Role: Admin with role 1

Optional field:

admin_note

Response status: 200

Success response:

Success: true

Message: Article rejected successfully.

Data: Updated article with rejected status

Rejected articles are not visible through the published articles endpoint.

## Admin User APIs

### View All Users

GET /admin/users

Authentication: Required

Role: Admin with role 1

Optional pagination: ?page=1

Response status: 200

Success response:

Success: true

Message: Users retrieved successfully.

Data: Paginated list of all users

### Create User

POST /admin/users

Authentication: Required

Role: Admin with role 1

Required fields:

name

email

password

password_confirmation

role

Role values:

1 = Admin

2 = Regular User

Response status: 201

Success response:

Success: true

Message: User created successfully.

Data: Created user

Password is never returned in API responses.

### View Single User

GET /admin/users/{userId}

Authentication: Required

Role: Admin with role 1

Response status: 200

Success response:

Success: true

Message: User retrieved successfully.

Data: User details

### Update User

PUT /admin/users/{userId}

PATCH /admin/users/{userId}

Authentication: Required

Role: Admin with role 1

Optional fields:

name

email

password

password_confirmation

role

Role values:

1 = Admin

2 = Regular User

Response status: 200

Success response:

Success: true

Message: User updated successfully.

Data: Updated user

Password is never returned in API responses.

### Delete User

DELETE /admin/users/{userId}

Authentication: Required

Role: Admin with role 1

Response status: 200

Success response:

Success: true

Message: User deleted successfully.

Data: null

An admin cannot delete their own account.

## Flutter Authentication Flow

Call POST /register or POST /login.

Read the token from data.token.

Store the token using Flutter Secure Storage or another secure storage method.

Add the token to protected requests using Authorization: Bearer token.

After a 401 response, remove the saved token and navigate the user to login.

After a 403 response, show that the user is not allowed to perform the action.

After a 422 response, show validation errors returned by the API.

Use GET /me to restore or verify the current logged-in user after app startup.

## User and Admin Role Flow

Role 1 is Admin.

Role 2 is Regular User.

Regular users should use the /articles endpoints.

Regular users must not call /admin endpoints.

Admins should use the /admin/articles and /admin/users endpoints.

The server also blocks unauthorized role access even if the Flutter UI hides the admin options.

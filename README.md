## 📘 Laravel Blog API — Project Documentation

### 📌 Overview

This project is a **Laravel 12 RESTful API** for managing blog posts, categories, and comments.  
It includes secure user authentication using **Laravel Sanctum**, robust data validation using **Form Requests**, authorization using **Policies & Gates**, and soft deletes for categories . Comments support creation by users and moderation by admins.

---

### ✅ Key Features

* User registration, login, and logout using **Laravel Sanctum**
* CRUD operations for blog posts and categories
* Soft deletes and restore for categories
* Comments system with user posting and admin moderation
* Protected routes via `auth:sanctum` middleware
* Authorization using **Policies & Gates**
  * Admins can manage all posts, categories, and comments
  * Users can view posts, add comments, and delete their own comments
* Custom validation using `FormRequest` classes
* Automatic generation of `slug` and `meta_description` if not provided
* Pagination for posts 
---

### 🔐 Authentication Endpoints

| Method | Endpoint      | Description         |
| ------ | ------------- | ------------------ |
| POST   | /api/register | Register a new user |
| POST   | /api/login    | Log in user         |
| POST   | /api/logout   | Log out user        |

---

### ✏️ Blog Post Endpoints

| Method | Endpoint        | Description          |
| ------ | --------------- | -------------------- |
| GET    | /api/posts      | List all posts (paginated) |
| GET    | /api/posts/{post} | Show a specific post |
| POST   | /api/posts      | Create a new post (admin only) |
| PUT    | /api/posts/{post} | Update a post (admin only) |
| DELETE | /api/posts/{post} | Delete a post (admin only) |

---

### 🗂 Category Endpoints

| Method | Endpoint               | Description                     |
| ------ | ---------------------- | ------------------------------- |
| GET    | /api/categories        | List all categories            |
| GET    | /api/categories/{id}   | Show a specific category        |
| POST   | /api/categories        | Create a new category (admin)  |
| PUT    | /api/categories/{id}   | Update a category (admin)      |
| DELETE | /api/categories/{id}   | Soft delete category (admin)   |
| GET    | /api/categories-trash  | List soft-deleted categories   |
| POST   | /api/categories/{id}/restore | Restore soft-deleted category (admin) |
| DELETE | /api/categories/{id}/force-delete | Permanently delete category (admin) |

---

### 💬 Comments Endpoints

| Method | Endpoint                       | Description                          |
| ------ | ------------------------------ | ------------------------------------ |
| POST   | /api/posts/{post}/comments     | Add a comment to a post (user)       |
| DELETE | /api/comments/{comment}        | Delete a comment (owner or admin)    |
| GET    | /api/posts/{post}/comments     | List comments for a post  |

---

### 📋 Validation Logic

Form Requests used:

* `StorePostRequest`, `UpdatePostRequest`
* `StoreCategoryRequest`, `UpdateCategoryRequest`
* `StoreCommentRequest`.

Validation features:

* **prepareForValidation()**:
  * Automatically generates `slug` from `title` if not provided
  * Limits `meta_description` to 255 characters
  * Converts `is_published` to boolean

---

### 🛠 Custom Validation Rules

Custom rules created in `App\Rules`:

* `SlugValidation`: Ensures valid characters in the slug
* `FutureDate`: Ensures `publish_date` is in the future
---

### 🔒 Authorization

* Admins (`role === 'admin'`) can manage all posts, categories, and comments.
* Users can:
  * View posts and post details
  * Add comments
  * Delete only their own comments
* Implemented using **Policies & Gates**.

---
### 🕵️ Observers & Job Queues

#### Observers
- **Model Observers** are used to monitor events on important models, such as:
- `PostObserver` for monitoring the creation or update of posts.
- This allows automatic tasks to be performed when certain events occur, such as:
- Logging events
- Sending notifications
- Automatically updating related data

Here, when creating a new post or updating , the publish_date column is automatically filled by using the observer.

#### Job Queues
- **Laravel Jobs/Queues** are used to handle heavy or asynchronous tasks, such as:
- Sending notifications after a new comment is created.
- Processing images or media files associated with posts.
- Any operations that take a long time or put load on the server.
- This ensures better application performance and no delay in API responses.

**Note:** All jobs are executed using **queue:work**, and the appropriate queue driver such as `database` or `redis` can be enabled.

Here, when creating a new post, an email is sent by using SendPostPublishedEmail.

### 📦 Sample Postman Requests

#### Register:

```json
POST /api/register
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}

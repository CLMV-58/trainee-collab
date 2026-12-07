# Postman API Guide

Use this guide to test the API through the current Cloudflare Tunnel.

> The `trycloudflare.com` URL is temporary and may change when the tunnel restarts.

## Postman environment

Create an environment with these variables:

| Variable      | Initial value                                             |
| ------------- | --------------------------------------------------------- |
| `base_url`    | `https://custody-tourist-outputs-shame.trycloudflare.com` |
| `admin_token` | Leave empty; set after admin login                        |
| `user_token`  | Leave empty; set after user login                         |

For JSON requests, use these headers:

```text
Accept: application/json
Content-Type: application/json
```

For authenticated requests, select **Authorization → Bearer Token** and enter `{{admin_token}}` for Admin endpoints or `{{user_token}}` for User endpoints.

The API URLs below include Laravel's `/api` prefix. Replace `{id}` with the actual record ID and do not include the braces.

## Admin

### Auth

| Action        | Method | URL                                         | Bearer token      |
| ------------- | ------ | ------------------------------------------- | ----------------- |
| Login         | POST   | `{{base_url}}/api/admin/auth/login`         | None              |
| Logout        | POST   | `{{base_url}}/api/admin/auth/logout`        | `{{admin_token}}` |
| Refresh Token | POST   | `{{base_url}}/api/admin/auth/refresh-token` | `{{admin_token}}` |
| Check Login   | POST   | `{{base_url}}/api/admin/auth/check-login`   | `{{admin_token}}` |

For Login, select **Body → raw → JSON**:

```json
{
    "email": "admin@example.com",
    "password": "your-password"
}
```

Copy the `token` from the successful response into the `admin_token` environment variable.

### Admin accounts

All endpoints require `{{admin_token}}`.

| Action            | Method | URL                                          |
| ----------------- | ------ | -------------------------------------------- |
| List              | POST   | `{{base_url}}/api/admin/admins/`             |
| Create            | POST   | `{{base_url}}/api/admin/admins/create`       |
| Show              | POST   | `{{base_url}}/api/admin/admins/info/{id}`    |
| Update            | POST   | `{{base_url}}/api/admin/admins/edit/{id}`    |
| Delete            | POST   | `{{base_url}}/api/admin/admins/delete/{id}`  |
| Show Deleted List | POST   | `{{base_url}}/api/admin/admins/deleted`      |
| Restore           | POST   | `{{base_url}}/api/admin/admins/restore/{id}` |

Create body (**Body → raw → JSON**):

```json
{
    "name": "New Admin",
    "email": "new-admin@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

Update accepts one or more of `name`, `email`, and `password`. When changing the password, also include `password_confirmation`.

### Users managed by Admin

All endpoints require `{{admin_token}}`.

| Action            | Method | URL                                         |
| ----------------- | ------ | ------------------------------------------- |
| List              | POST   | `{{base_url}}/api/admin/users/`             |
| Create            | POST   | `{{base_url}}/api/admin/users/create`       |
| Show              | POST   | `{{base_url}}/api/admin/users/info/{id}`    |
| Update            | POST   | `{{base_url}}/api/admin/users/edit/{id}`    |
| Delete            | POST   | `{{base_url}}/api/admin/users/delete/{id}`  |
| Show Deleted List | POST   | `{{base_url}}/api/admin/users/deleted`      |
| Restore           | POST   | `{{base_url}}/api/admin/users/restore/{id}` |

Create body:

```json
{
    "name": "New User",
    "email": "new-user@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

Update accepts one or more of `name`, `email`, and `password`. When changing the password, also include `password_confirmation`.

### CMS pages

All endpoints require `{{admin_token}}`. Use the page's base path and append the action path in the table.

| Page       | Base path                            |
| ---------- | ------------------------------------ |
| Home Page  | `{{base_url}}/api/admin/cms/home`    |
| About Us   | `{{base_url}}/api/admin/cms/about`   |
| Contact Us | `{{base_url}}/api/admin/cms/contact` |

| Action            | Method | Append to base path |
| ----------------- | ------ | ------------------- |
| List              | POST   | `/`                 |
| Create            | POST   | `/create`           |
| Show              | POST   | `/info/{id}`        |
| Update            | POST   | `/edit/{id}`        |
| Delete            | POST   | `/delete/{id}`      |
| Show Deleted List | POST   | `/deleted`          |
| Restore           | POST   | `/restore/{id}`     |

For Create and Update, select **Body → raw → JSON**. The `title` and `content` fields are required for Create.

Home Page body:

```json
{
    "title": "Welcome",
    "content": "Home page content",
    "badge_text": "Optional badge",
    "primary_button_label": "Get started",
    "secondary_button_label": "Learn more",
    "featured_label": "Featured",
    "featured_title": "Featured content",
    "featured_link_label": "Read more"
}
```

About Us body:

```json
{
    "title": "About Us",
    "content": "About page content",
    "section_label": "Our story",
    "mission_title": "Our mission",
    "mission_content": "Mission details",
    "vision_title": "Our vision",
    "vision_content": "Vision details",
    "contact_button_label": "Contact us"
}
```

Contact Us CMS body:

```json
{
    "title": "Contact Us",
    "content": "Contact page content",
    "section_label": "Get in touch",
    "email": "contact@example.com",
    "phone": "+1 555 0100",
    "office": "Office address",
    "support_badge": "Support",
    "support_title": "How can we help?",
    "support_content": "Support details"
}
```

## User

### Auth

| Action        | Method | URL                                        | Bearer token     |
| ------------- | ------ | ------------------------------------------ | ---------------- |
| Login         | POST   | `{{base_url}}/api/user/auth/login`         | None             |
| Logout        | POST   | `{{base_url}}/api/user/auth/logout`        | `{{user_token}}` |
| Refresh Token | POST   | `{{base_url}}/api/user/auth/refresh-token` | `{{user_token}}` |
| Check Login   | POST   | `{{base_url}}/api/user/auth/check-login`   | `{{user_token}}` |

Login body (**Body → raw → JSON**):

```json
{
    "email": "user@example.com",
    "password": "your-password"
}
```

Copy the `token` from the successful response into the `user_token` environment variable.

### Articles

All endpoints require `{{user_token}}`.

| Action            | Method | URL                                           |
| ----------------- | ------ | --------------------------------------------- |
| List              | POST   | `{{base_url}}/api/user/articles/`             |
| Create            | POST   | `{{base_url}}/api/user/articles/create`       |
| Show              | POST   | `{{base_url}}/api/user/articles/info/{id}`    |
| Update            | POST   | `{{base_url}}/api/user/articles/edit/{id}`    |
| Delete            | POST   | `{{base_url}}/api/user/articles/delete/{id}`  |
| Show Deleted List | POST   | `{{base_url}}/api/user/articles/deleted`      |
| Restore           | POST   | `{{base_url}}/api/user/articles/restore/{id}` |

For Create, select **Body → form-data** and add:

| Key           | Type | Example                                                 |
| ------------- | ---- | ------------------------------------------------------- |
| `name`        | Text | `My article`                                            |
| `description` | Text | `Article description`                                   |
| `image`       | File | Choose a `.jpg`, `.jpeg`, or `.png` file (maximum 5 MB) |

For Update, `image` is optional.

### Contact Page

This endpoint does not require a bearer token. It is limited to 10 requests per minute.

| Action                 | Method | URL                        |
| ---------------------- | ------ | -------------------------- |
| Create contact message | POST   | `{{base_url}}/api/contact` |

Body (**Body → raw → JSON**):

```json
{
    "name": "Your Name",
    "email": "you@example.com",
    "subject": "Question",
    "content": "Your message here"
}
```

## Pagination

List endpoints accept optional `page` and `per_page` query parameters. For example:

```text
{{base_url}}/api/admin/admins/?page=1&per_page=10
```

`per_page` must be between 1 and 100.

## Quick checks

- `401` on a protected endpoint: check that you logged in with the matching account type and set the correct bearer token.
- `422`: check the request body and required fields.
- `404`: check the URL, action path, and `{id}` value.
- `502`: check that the Cloudflare Tunnel and its local application origin are running.

# ContainTrack Backend API

A RESTful API built with Lumen (Laravel micro-framework) for managing products with complete Swagger documentation, JWT authentication, and multi-company support.

## Features

- ✅ **User Registration & Authentication** (JWT tokens with refresh)
- ✅ **Multi-Company Support** (Company isolation)
- ✅ **Role-Based Access Control (RBAC)** (Super Admin, Admin, Manager, User)
- ✅ Product CRUD API (Create, Read, Update, Delete)
- ✅ Complete Swagger/OpenAPI documentation
- ✅ JSON response format
- ✅ Request validation
- ✅ RESTful architecture

## Requirements

- PHP >= 8.1
- Composer
- Database (MySQL, PostgreSQL, SQLite, etc.)

## Installation

1. **Clone the repository**

    ```bash
    cd /path/to/containtrack-backend
    ```

2. **Install dependencies**

    ```bash
    composer install
    ```

3. **Configure environment**

    ```bash
    cp .env.example .env
    ```

    Update your `.env` file with database credentials:

    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```

4. **Run migrations and seeders**

    ```bash
    # Option 1: Use the setup script
    ./setup_registration.sh

    # Option 2: Manual setup
    php artisan migrate:fresh
    php artisan db:seed --class=ACLSeeder
    php artisan db:seed --class=UserSeeder  # Optional: Creates test users
    ```

5. **Start the development server**
   🚀 Quick Start: Registration

New users can register with their company information:

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "company_name": "Acme Corporation",
    "name": "John Doe",
    "email": "john@acme.com",
    "password": "SecurePass123"
  }'
```

**Response (201 Created):**

```json
{
  "meAuthentication API

| Method | Endpoint                | Description                          | Auth Required |
| ------ | ----------------------- | ------------------------------------ | ------------- |
| POST   | `/api/auth/register`    | Register new company and user        | No            |
| POST   | `/api/auth/login`       | Login existing user                  | No            |
| POST   | `/api/auth/logout`      | Logout user (invalidate token)       | Yes           |
| POST   | `/api/auth/refresh`     | Refresh access token                 | Yes           |
| GET    | `/api/auth/me`          | Get authenticated user info          | Yes           |

#### ssage": "Registration successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@acme.com",
    "role": {
      "name": "Super Administrator",
      "slug": "super_admin"
    },
    "company": {
      "id": 1,
      "name": "Acme Corporation"
    }
  },
  "access_token": "eyJ0eXAiOiJKV1Qi...",
  "refresh_token": "abc123def456...",
  "token_type": "bearer",
  "expires_in": 900
}
```

📖 **Complete Registration Documentation:** See [REGISTRATION_API.md](REGISTRATION_API.md) for detailed documentation

🧪 **Testing:** Import [postman_collection.json](postman_collection.json) into Postman to test all scenarios

### ```bash

    php -S localhost:8000 -t public
    ```

## API Documentation

### Swagger UI

Access the interactive Swagger documentation at:

````Auth Required |
| ------ | -------------------- | ---------------------- | ------------- |
| GET    | `/api/products`      | Get all products       | Yes           |
| POST   | `/api/products`      | Create a new product   | Yes           |
| GET    | `/api/products/{id}` | Get a specific product | Yes           |
| PUT    | `/api/products/{id}` | Update a product       | Yes           |
| DELETE | `/api/products/{id}` | Delete a product       | Yes           |

#### ACL (Admin Only)

| Method | Endpoint   (Authenticated)

```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  -d '{
    "name": "Sample Product",
    "description": "This is a sample product",
    "price": 29.99,
    "quantity": 100,
    "sku": "PROD-001"
  }'
````

#### Get All Products (Authenticated)

└────────┬────────┘
│
▼
┌─────────────────────────────────────────┐
│ POST /api/auth/register │
│ { │
│ company_name, name, email, password │
│ } │
└────────┬─────────── (Authenticated)

```bash
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

#### Get Single Product (Authenticated)

```bash
curl http://localhost:8000/api/products/1 \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

#### Update a Product (Authenticated)

```bash
curl -X PUT http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  -d '{
    "name": "Updated Product",
    "price": 39.99,
    "quantity": 150
  }'
```

#### Delete a Product (Authenticated)

```bash
curl -X DELETE http://localhost:8000/api/products/1 \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
         │
         ▼
┌─────────────────┐
│   Dashboard     │
│  (Authenticated) │
└─────────────────┘
```

### Token Management

- **Access Token (JWT)**: Valid for 15 minutes, used for API authentication
- **Refresh Token**: Valid for 7 days, used to obtain new access tokens
- Include access token in requests: `Authorization: Bearer {access_token}`

### Example Requests

#### Register a New Company & User

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "company_name": "Tech Innovations Inc",
    "name": "Sarah Johnson",
    "email": "sarah@techinnovations.com",
    "password": "SecurePass123"
  }'
```

#### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "sarah@techinnovations.com",
    "pas├── AuthController.php         # Authentication & Registration
│   │   ├── ProductController.php      # Product API controller
│   │   ├── RoleController.php         # Role management
│   │   ├── ModuleController.php       # Module management
│   │   └── PermissionController.php   # Permission management
│   └── Models/
│       ├── User.php                   # User model with JWT
│       ├── Company.php                # Company model
│       ├── RefreshToken.php           # Refresh token model
│       ├── Product.php                # Product model
│       ├── Role.php                   # Role model
│       ├── Module.php                 # Module model
│       └── Permission.php             # Permission model
├── database/
│   ├── migrations/
│   │   ├── *_create_companies_table.php
│   │   ├── *_create_users_table.php
│   │   ├── *_add_company_id_to_users_table.php
│   │   ├── *_create_refresh_tokens_table.php
│   │   ├── *_create_roles_table.php
│   │   ├── *_create_products_table.php
│   │   └── ...
│   └── seeders/
│       ├── ACLSeeder.php              # Seeds roles & permissions
│       └── UserSeeder.php             # Seeds test users
├── routes/
│   └── web.php                        # API routes
├── config/
│   ├── swagger-lume.php               # Swagger configuration
│   └── jwt.php                        # JWT configuration
├── storage/
│   └── api-docs/
│       └── api-docs.json              # Generated Swagger JSON
├── REGISTRATION_API.md                # Registration endpoint documentation
├── IMPLEMENTATION_SUMMARY.md          # Implementation details
├── postman_collection.json            # Postman test collection
└── setup_registration.sh              # Database setup script
```

## Database Schema

### Core Tables

- **companies** - Company information
- **users** - User accounts with company and role associations
- **refresh_tokens** - Hashed refresh tokens for authentication
- **roles** - User roles (super_admin, admin, manager, user)
- **modules** - System modules (users, products, roles, etc.)
- **permissions** - Granular permissions (view, create, update, delete)
- **role_permissions** - Role to permission mapping
- **products** - Product catalog

### Roles Hierarchy

1. **Super Admin** - Company owner, full access to everything
2. **Admin** - Full system access within company
3. **Manager** - Limited management capabilities
4. **User** - Basic access, read-only operations

#### Create a Product

```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Sample Product",
    "description": "This is a sample product",
    "price": 29.99,
    "quantity": 100,
    "sku": "PROD-001"
  }'
```

#### Get All Products

```bash
curl http://localhost:8000/api/products
```

#### Get Single Product

```bash
curl http://localhost:8000/api/products/1
```

#### Update a Product

```bash
curl -X PUT http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Product",
    "price": 39.99,
    "quantity": 150
  }'
```

#### Delete a Product

```bash
curl -X DELETE http://localhost:8000/api/products/1
```

### Response Format

All API responses follow this JSON structure:

**Success Response:**

````jEnvironment Configuration

Update `.env` for JWT settings:

```env
JWT_SECRET=your-secret-key
JWT_TTL=15              # Access token: 15 minutes
JWT_REFRESH_TTL=10080   # Refresh token: 7 days (in minutes)
````

### Database Setup

```bash
# Fresh installation with seeders
./setup_registration.sh

# Or manual setup
php artisan migrate:fresh
php artisan db:seed --class=ACLSeeder
php artisan db:seed --class=UserSeeder
```

### Test Users (if UserSeeder is run)

After running seeders, these test accounts are available:

- **Admin**: admin@containtrack.com / admin123
- **Manager**: manager@containtrack.com / manager123
- **User**: john@containtrack.com / user123

### son

{
"success": true,
"message": "Operation successful",
"data": {}
}

````

**Error Response:**

```json
{
    "success": false,
    "message": "Error description",
    "errors": {}
}
````

## Regenerating Swagger Documentation

After making changes to API annotations, regenerate the documentation:

```bash
php artisan swagger-lume:generate
```

## Project Structure

```
containtrack-backend/
├── app/
│   ├── Http/Controllers/
│   │   └── ProductController.php    # Product API controller
│   └── Models/
│       └── Product.php               # Product model
├── database/
│   └── migrations/
│       └── *_create_products_table.php
├── routes/
│   └── web.php                       # API routes
├── config/
│   └── swagger-lume.php              # Swagger configuration
└── storage/
    └── api-docs/
        └── api-docs.json             # Generated Swagger JSON
```

## Development

### Running Tests

```bash
vendor/bin/phpunit
```

### Code Style

The project follows PSR-12 coding standards.

## License

The Lumen framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

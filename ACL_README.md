# Access Control List (ACL) System

This document describes the ACL system implemented in the application.

## Overview

The ACL system consists of:

- **Roles**: User roles (e.g., Admin, Manager, User)
- **Modules**: Functional groupings (e.g., Products, Users, Permissions)
- **Permissions**: Specific actions within modules (e.g., products.create, users.view)

## Database Structure

### Tables

1. `roles` - Stores user roles
2. `modules` - Groups related permissions
3. `permissions` - Specific access rights
4. `role_permissions` - Many-to-many relationship between roles and permissions
5. `users` - Updated with `role_id` foreign key

### Relationships

- User → Role (one-to-many)
- Role ↔ Permission (many-to-many)
- Module → Permission (one-to-many)

## Installation

### 1. Run Migrations

```bash
php artisan migrate
```

This will create the following tables:

- roles
- modules
- permissions
- role_permissions
- Add role_id to users table

### 2. Run Seeders

```bash
php artisan db:seed
```

This will populate:

- **3 Roles**: Administrator, Manager, User
- **5 Modules**: Users, Products, Roles, Modules, Permissions
- **20 Permissions**: CRUD operations for each module

**Default Permissions:**

- **Admin**: All permissions
- **Manager**: All product permissions + view permissions for others
- **User**: View permissions for products and users only

## API Endpoints

All ACL endpoints require authentication (`auth` middleware) and admin role (`admin` middleware).

### Roles

| Method | Endpoint          | Description         |
| ------ | ----------------- | ------------------- |
| GET    | `/api/roles`      | Get all roles       |
| POST   | `/api/roles`      | Create a new role   |
| GET    | `/api/roles/{id}` | Get a specific role |
| PUT    | `/api/roles/{id}` | Update a role       |
| DELETE | `/api/roles/{id}` | Delete a role       |

**Example Request - Create Role:**

```json
POST /api/roles
{
  "name": "Editor",
  "slug": "editor",
  "description": "Content editor role",
  "permission_ids": [1, 2, 3, 5]
}
```

### Modules

| Method | Endpoint            | Description           |
| ------ | ------------------- | --------------------- |
| GET    | `/api/modules`      | Get all modules       |
| POST   | `/api/modules`      | Create a new module   |
| GET    | `/api/modules/{id}` | Get a specific module |
| PUT    | `/api/modules/{id}` | Update a module       |
| DELETE | `/api/modules/{id}` | Delete a module       |

**Example Request - Create Module:**

```json
POST /api/modules
{
  "name": "Orders",
  "slug": "orders",
  "description": "Order management module"
}
```

### Permissions

| Method | Endpoint                       | Description                  |
| ------ | ------------------------------ | ---------------------------- |
| GET    | `/api/permissions`             | Get all permissions          |
| GET    | `/api/permissions?module_id=1` | Filter permissions by module |
| POST   | `/api/permissions`             | Create a new permission      |
| GET    | `/api/permissions/{id}`        | Get a specific permission    |
| PUT    | `/api/permissions/{id}`        | Update a permission          |
| DELETE | `/api/permissions/{id}`        | Delete a permission          |

**Example Request - Create Permission:**

```json
POST /api/permissions
{
  "module_id": 2,
  "name": "Approve Products",
  "slug": "products.approve",
  "description": "Ability to approve products",
  "role_ids": [1, 2]
}
```

## Usage in Code

### Check if User Has Role

```php
if (auth()->user()->hasRole('admin')) {
    // User is admin
}

if (auth()->user()->isAdmin()) {
    // Shortcut for admin check
}
```

### Check if User Has Permission

```php
if (auth()->user()->hasPermission('products.create')) {
    // User can create products
}
```

### Check Role's Permission

```php
$role = Role::find(1);
if ($role->hasPermission('users.delete')) {
    // Role has permission to delete users
}
```

### Get User's Role

```php
$user = auth()->user();
$role = $user->role; // Returns Role model or null
```

### Assign Role to User

```php
$user = User::find(1);
$user->role_id = 1; // Assign admin role
$user->save();
```

## Middleware

### AdminMiddleware

Protects routes that should only be accessible by administrators.

**Registration:**

```php
// In bootstrap/app.php
$app->routeMiddleware([
    'auth' => App\Http\Middleware\Authenticate::class,
    'admin' => App\Http\Middleware\AdminMiddleware::class,
]);
```

**Usage in Routes:**

```php
$router->group(['middleware' => ['auth', 'admin']], function () use ($router) {
    // Admin-only routes
});
```

## Swagger Documentation

All ACL endpoints are documented with Swagger/OpenAPI annotations.

To regenerate Swagger docs:

```bash
php artisan swagger-lume:generate
```

Access the documentation at: `/api/docs`

## Best Practices

1. **Slug Naming Convention**: Use dot notation for permissions (e.g., `module.action`)
2. **Auto-generated Slugs**: If you don't provide a slug, it will be auto-generated from the name
3. **Cascade Deletes**: Deleting a module will delete all its permissions
4. **Role Assignment**: Assign roles during user registration or by admin
5. **Permission Sync**: Use `sync()` to update role permissions instead of `attach()`

## Security Notes

- All ACL endpoints require authentication via JWT token
- Only users with admin role can access ACL management endpoints
- Users with `null` role_id have no permissions
- Deleting a role sets users' role_id to null (no permissions)

## Extending the System

### Add Custom Middleware for Permissions

```php
// Create PermissionMiddleware.php
public function handle($request, Closure $next, $permission)
{
    if (!auth()->user()->hasPermission($permission)) {
        return response()->json([
            'success' => false,
            'message' => 'Insufficient permissions'
        ], 403);
    }
    return $next($request);
}
```

### Use in Routes

```php
$router->get('sensitive-data', [
    'middleware' => ['auth', 'permission:data.view'],
    'uses' => 'DataController@index'
]);
```

## Troubleshooting

### Issue: "Unauthorized. Admin access required"

- Verify the user has admin role assigned
- Check if role_id is set in users table
- Ensure the role's slug is 'admin'

### Issue: Permission changes not reflected

- Clear application cache
- Ensure permissions are synced, not just attached
- Reload the user's role relationship

### Issue: Migration errors

- Check if tables already exist
- Ensure migrations run in correct order (check timestamps)
- Drop all tables and migrate fresh if needed: `php artisan migrate:fresh`

## Testing

Create a test admin user:

```php
$adminRole = Role::where('slug', 'admin')->first();
$user = User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => app('hash')->make('password'),
    'role_id' => $adminRole->id
]);
```

Then login and test the endpoints!

# User-Role Relationship Documentation

## Overview

The ACL system implements a **one-to-many** relationship between Users and Roles:

- **One User has One Role** (at a time)
- **One Role has Many Users**

## Database Structure

### Users Table

```sql
users
├── id (Primary Key)
├── name
├── email
├── password
├── role_id (Foreign Key -> roles.id, nullable)
├── created_at
└── updated_at
```

### Roles Table

```sql
roles
├── id (Primary Key)
├── name
├── slug
├── description
├── created_at
└── updated_at
```

### Relationship Diagram

```
┌──────────┐         ┌──────────┐
│  Users   │  N:1    │  Roles   │
├──────────┤ ───────>├──────────┤
│ role_id  │         │ id       │
└──────────┘         └──────────┘
```

## Model Relationships

### User Model

**Location:** `app/Models/User.php`

```php
// User belongs to one Role (one-to-many relationship)
public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}

// Helper method: Check if user has a specific role
public function hasRole(string $roleSlug): bool
{
    return $this->role && $this->role->slug === $roleSlug;
}

// Helper method: Check if user is admin
public function isAdmin(): bool
{
    return $this->hasRole('admin');
}

// Helper method: Check if user has permission
public function hasPermission(string $permissionSlug): bool
{
    return $this->role && $this->role->hasPermission($permissionSlug);
}
```

### Role Model

**Location:** `app/Models/Role.php`

```php
// Role has many Users (one-to-many relationship)
public function users(): HasMany
{
    return $this->hasMany(User::class);
}

// Role has many Permissions (many-to-many relationship)
public function permissions(): BelongsToMany
{
    return $this->belongsToMany(Permission::class, 'role_permissions');
}
```

## API Endpoints

### Authentication Endpoints (Return Role Info)

#### 1. Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@containtrack.com",
  "password": "admin123"
}
```

**Response:**

```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "System Administrator",
        "email": "admin@containtrack.com",
        "role_id": 1,
        "role": {
            "id": 1,
            "name": "Administrator",
            "slug": "admin",
            "description": "Full system access"
        }
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### 2. Get Current User

```http
GET /api/me
Authorization: Bearer {token}
```

**Response includes role information**

### User-Role Management Endpoints (Admin Only)

All endpoints require `Authorization: Bearer {admin_token}`

#### 1. Get All Users with Roles

```http
GET /api/users
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "System Administrator",
            "email": "admin@containtrack.com",
            "role_id": 1,
            "role": {
                "id": 1,
                "name": "Administrator",
                "slug": "admin",
                "description": "Full system access"
            }
        }
    ]
}
```

#### 2. Get Specific User with Role

```http
GET /api/users/{id}
```

#### 3. Assign Role to User

```http
POST /api/users/{id}/assign-role
Content-Type: application/json

{
  "role_id": 2
}
```

**Response:**

```json
{
    "success": true,
    "message": "Role assigned successfully",
    "data": {
        "id": 5,
        "name": "John Doe",
        "email": "john@containtrack.com",
        "role_id": 2,
        "role": {
            "id": 2,
            "name": "Manager",
            "slug": "manager"
        }
    }
}
```

#### 4. Remove Role from User

```http
DELETE /api/users/{id}/remove-role
```

**Sets `role_id` to `null` - user will have no permissions**

#### 5. Get Users by Role

```http
GET /api/users/by-role/{roleId}
```

**Response:**

```json
{
    "success": true,
    "data": {
        "role": {
            "id": 1,
            "name": "Administrator",
            "slug": "admin",
            "description": "Full system access"
        },
        "users": [
            {
                "id": 1,
                "name": "System Administrator",
                "email": "admin@containtrack.com"
            }
        ]
    }
}
```

## Usage Examples

### In Code

#### Assign Role to User

```php
$user = User::find(1);
$adminRole = Role::where('slug', 'admin')->first();

$user->role_id = $adminRole->id;
$user->save();
```

#### Get User's Role

```php
$user = User::find(1);
$role = $user->role; // Returns Role model or null

if ($user->role) {
    echo $user->role->name; // "Administrator"
    echo $user->role->slug; // "admin"
}
```

#### Get All Users with Specific Role

```php
$adminRole = Role::where('slug', 'admin')->first();
$admins = $adminRole->users; // Collection of User models
```

#### Check User's Role

```php
$user = auth()->user();

// Method 1: Using helper method
if ($user->hasRole('admin')) {
    // User is admin
}

// Method 2: Using isAdmin shortcut
if ($user->isAdmin()) {
    // User is admin
}

// Method 3: Direct comparison
if ($user->role && $user->role->slug === 'admin') {
    // User is admin
}
```

#### Check User's Permissions

```php
$user = auth()->user();

if ($user->hasPermission('products.create')) {
    // User can create products
}
```

### In Controllers

```php
public function someProtectedMethod()
{
    $user = auth()->user();

    // Check if user has role
    if (!$user->hasRole('manager')) {
        return response()->json([
            'error' => 'Insufficient privileges'
        ], 403);
    }

    // Proceed with action
}
```

### Create Middleware for Specific Roles

```php
// app/Http/Middleware/ManagerMiddleware.php
public function handle($request, Closure $next)
{
    if (!auth()->user()->hasRole('manager')) {
        return response()->json([
            'success' => false,
            'message' => 'Manager access required'
        ], 403);
    }
    return $next($request);
}
```

## Test Users (After Seeding)

| Email                    | Password   | Role          | Description                      |
| ------------------------ | ---------- | ------------- | -------------------------------- |
| admin@containtrack.com   | admin123   | Administrator | Full system access               |
| manager@containtrack.com | manager123 | Manager       | Product management + view access |
| john@containtrack.com    | user123    | User          | View only access                 |
| jane@containtrack.com    | user123    | User          | View only access                 |
| bob@containtrack.com     | user123    | User          | View only access                 |

## Migration Order

The relationship is established through these migrations:

1. **2026_03_11_000000_create_users_table.php** - Creates users table
2. **2026_03_11_130000_create_roles_table.php** - Creates roles table
3. **2026_03_11_130400_add_role_id_to_users_table.php** - Adds foreign key relationship

## Important Notes

1. **Nullable Role**: Users can exist without a role (`role_id = null`), but they won't have any permissions
2. **Cascade Delete**: When a role is deleted, all users with that role will have their `role_id` set to `null`
3. **One Role Only**: Each user can have only ONE role at a time
4. **Admin Protection**: Use `admin` middleware to protect ACL management endpoints
5. **Eager Loading**: Always use `->load('role')` or `->with('role')` to avoid N+1 queries

## Setup Instructions

```bash
# Run migrations
php artisan migrate

# Seed database with roles and users
php artisan db:seed

# Regenerate Swagger docs
php artisan swagger-lume:generate
```

## Common Queries

```php
// Get all admins
$admins = User::whereHas('role', function($q) {
    $q->where('slug', 'admin');
})->get();

// Get users without roles
$usersWithoutRoles = User::whereNull('role_id')->get();

// Count users per role
$role = Role::withCount('users')->find(1);
echo $role->users_count;

// Get user with role and permissions
$user = User::with('role.permissions')->find(1);
```

## Troubleshooting

### Issue: "role_id does not exist"

**Solution:** Run migrations: `php artisan migrate`

### Issue: "Role relationship returns null"

**Solution:** Check if user has a role assigned: `$user->role_id` should not be null

### Issue: "Cannot access ACL endpoints"

**Solution:** Ensure user has admin role: `$user->role->slug === 'admin'`

### Issue: "hasPermission() always returns false"

**Solution:**

1. Check if user has a role assigned
2. Check if role has permissions attached
3. Use correct permission slug format: `module.action`

#!/bin/bash

# Registration System Setup Script
# This script sets up the database for the registration system

echo "=================================="
echo "ContainTrack Registration Setup"
echo "=================================="
echo ""

# Check if PHP artisan is available
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed or not in PATH"
    exit 1
fi

echo "✓ PHP found"

# Fresh migration (WARNING: This will drop all tables)
echo ""
echo "⚠️  WARNING: This will drop all existing tables and data!"
read -p "Do you want to continue? (yes/no): " confirm

if [ "$confirm" != "yes" ]; then
    echo "Setup cancelled."
    exit 0
fi

echo ""
echo "📦 Running fresh migrations..."
php artisan migrate:fresh

if [ $? -ne 0 ]; then
    echo "❌ Migration failed"
    exit 1
fi

echo "✓ Migrations completed successfully"

# Run seeders
echo ""
echo "🌱 Running ACL seeder..."
php artisan db:seed --class=ACLSeeder

if [ $? -ne 0 ]; then
    echo "❌ ACL seeding failed"
    exit 1
fi

echo "✓ ACL seeder completed"

echo ""
echo "🌱 Running User seeder (optional)..."
php artisan db:seed --class=UserSeeder

if [ $? -ne 0 ]; then
    echo "⚠️  User seeding failed (this is optional)"
fi

echo ""
echo "=================================="
echo "✅ Setup completed successfully!"
echo "=================================="
echo ""
echo "Database tables created:"
echo "  - companies"
echo "  - users (with company_id)"
echo "  - roles (including super_admin)"
echo "  - modules"
echo "  - permissions"
echo "  - role_permissions"
echo "  - refresh_tokens"
echo ""
echo "You can now test the registration endpoint:"
echo "  POST http://localhost:8000/api/auth/register"
echo ""
echo "See REGISTRATION_API.md for detailed documentation"
echo ""

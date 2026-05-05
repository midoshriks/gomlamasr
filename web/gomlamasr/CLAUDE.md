# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview
This is a Laravel 10 e-commerce application called "gomlamasr" - a multi-vendor marketplace with separate interfaces for customers, merchants, and administrators.

## Development Commands

### Core Laravel Commands
- `php artisan serve` - Start development server
- `php artisan migrate` - Run database migrations  
- `php artisan db:seed` - Seed database with sample data
- `php artisan config:clear` - Clear configuration cache
- `php artisan cache:clear` - Clear application cache
- `php artisan route:clear` - Clear route cache
- `php artisan view:clear` - Clear compiled views

### Testing
- `vendor/bin/phpunit` - Run PHPUnit tests
- `php artisan test` - Run tests using Artisan

### Code Quality
- `vendor/bin/pint` - Format code using Laravel Pint

## Application Architecture

### Multi-User System
The application supports three distinct user types with separate authentication guards:
- **Customers** (web guard) - End users who purchase products
- **Merchants** (merchant guard) - Vendors who sell products  
- **Admins** (admin guard) - Platform administrators

### Route Structure
Routes are organized by user type:
- `routes/front.php` - Customer-facing routes
- `routes/merchant.php` - Merchant dashboard routes (prefixed with `/merchant`)
- `routes/admin.php` - Admin panel routes (prefixed with `/admin`)
- Route files are further split into feature-specific files in `routes/admin/` and `routes/merchant/` directories

### Controller Organization
Controllers follow the same user-type organization:
- `app/Http/Controllers/Front/` - Customer controllers
- `app/Http/Controllers/Merchant/` - Merchant controllers  
- `app/Http/Controllers/Admin/` - Admin controllers
- `app/Http/Controllers/Api/` - API controllers

### Core Models
- `User` - Customer accounts (soft deletes, Passport tokens)
- `Merchant` - Vendor accounts (stored in `merchant_users` table)
- `Product` - Products with categories, images, and inventory
- `Category` - Product categorization (supports subcategories)
- `Inventory` - Product stock and variants
- `Order` - Customer orders with products
- `Area` - Geographic areas for delivery

### Key Features
- **Multi-vendor marketplace** with separate merchant dashboards
- **Product management** with categories, brands, and inventory tracking
- **Order management** with returns support
- **Payment processing** with multiple payment methods
- **Geographic delivery** with states, cities, and areas
- **Image management** with polymorphic image relationships
- **Balance adjustments** for merchant accounts
- **Soft deletes** on most models for data integrity

### Authentication & Authorization
- Uses Laravel Passport for API authentication
- Role-based permissions system
- Separate middleware for each user type (Admin, Merchant, User)
- Social login integration

### Database
- MySQL database
- Uses Laravel migrations
- Recent migrations include area management and balance adjustments
- Supports soft deletes across models

### File Structure
- `public/uploads/` - User uploaded files (products, categories, merchants, users)
- `resources/views/` - Blade templates organized by user type
- `resources/lang/` - Multi-language support (Arabic/English)
- `storage/framework/views/` - Compiled Blade templates

### Important Configuration
- Custom encryption key defined in `config/app.php`
- Multi-guard authentication setup
- File upload handling for product images and user avatars
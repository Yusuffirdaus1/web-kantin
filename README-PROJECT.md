# Web Kantin - Multi-Store Marketplace

A comprehensive multi-store marketplace web application built with Laravel 12, MySQL, and Bootstrap 5 (Blade templates). This platform enables multiple sellers to manage their stores, buyers to place orders, and administrators to monitor the entire marketplace.

## 🚀 Features

### 👥 Role-Based System
- **Admin**: Platform management, user management, store monitoring, and comprehensive reports
- **Seller**: Multi-store management, product management, order processing, and revenue reports
- **Buyer**: Browse stores, shopping cart, order placement, payment proof upload, and order tracking

### 🛍️ Multi-Store Marketplace
- One seller can manage multiple stores
- Each buyer order is limited to products from one store
- Buyers can browse all active stores and products

### 📦 Order Management & Status Flow
```
PENDING → WAITING_SELLER_CONFIRMATION → PROCESSING → READY_OR_SHIPPED → COMPLETED
          ↓                              ↓
        CANCELED                      REJECTED
```

**Status Descriptions:**
- **PENDING**: Order created, awaiting payment proof
- **WAITING_SELLER_CONFIRMATION**: Buyer uploaded payment proof, awaiting seller confirmation
- **PROCESSING**: Seller confirmed order, stock reduced
- **READY_OR_SHIPPED**: Order ready for pickup/shipped
- **COMPLETED**: Buyer confirmed receipt
- **REJECTED**: Seller rejected order (before processing)
- **CANCELED**: Buyer canceled order (before processing)

### 💰 Smart Stock Management
- Stock is only reduced when seller confirms order (status → PROCESSING)
- Uses database transactions with `lockForUpdate()` to prevent race conditions
- Automatic stock validation before confirmation

### 📊 Revenue & Reports
- Revenue calculated from COMPLETED orders only
- Sellers view revenue for their stores
- Admins view platform-wide revenue with store-level filtering
- Date range filtering for reports
- Order history with comprehensive filters

## 🛠️ Tech Stack

- **Framework**: Laravel 12
- **PHP**: 8.2+
- **Database**: MySQL with InnoDB engine
- **Frontend**: Blade Templates + Bootstrap 5
- **Storage**: Laravel Storage (public disk) for image uploads
- **Authentication**: Laravel built-in with role-based access control

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7+ or MariaDB
- Node.js & NPM (for asset compilation)

## 🔧 Installation & Setup

### 1. Clone & Install Dependencies

```bash
# Navigate to project directory
cd c:\laragon\www\web-kantin

# Install Composer dependencies
composer install

# Install NPM dependencies
npm install
```

### 2. Environment Configuration

The `.env` file is already configured for database `web-kantin`. Verify the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web-kantin
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup

```bash
# Create database (if using Laragon, MySQL should already be running)
# In MySQL CLI or phpMyAdmin, run:
# CREATE DATABASE `web-kantin`;

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan migrate --seed
```

### 4. Storage Link

```bash
# Create symbolic link for public storage
php artisan storage:link
```

### 5. Application Key

The application key is already set in `.env`. If you need to regenerate:

```bash
php artisan key:generate
```

### 6. Compile Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👤 Default Login Credentials

After running `php artisan migrate --seed`, you can login with:

### Admin
- **Email**: admin@webkantin.com
- **Password**: password

### Seller
- **Email**: seller@webkantin.com
- **Password**: password

### Buyer
- **Email**: buyer@webkantin.com
- **Password**: password

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # Admin controllers
│   │   ├── Seller/             # Seller controllers
│   │   ├── Auth/               # Authentication controllers
│   │   ├── BuyerOrderController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   └── StoreFrontController.php
│   ├── Middleware/
│   │   └── CheckRole.php       # Role-based middleware
│   └── Requests/               # Form request validators
├── Models/
│   ├── User.php
│   ├── Store.php
│   ├── Product.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Payment.php
│   └── CartItem.php
├── Policies/                   # Authorization policies
│   ├── StorePolicy.php
│   ├── ProductPolicy.php
│   ├── OrderPolicy.php
│   └── CartItemPolicy.php
└── Services/
    └── OrderNumberService.php  # Order number generator

database/
├── migrations/                 # Database schema
└── seeders/
    └── DatabaseSeeder.php      # Sample data

routes/
└── web.php                     # All application routes
```

## 🗄️ Database Schema

### Users
- Core user table with role-based authentication (`admin`, `seller`, `buyer`)

### Stores
- Multi-store support for sellers
- Active/inactive status management

### Products
- SKU unique within each store
- Stock tracking
- Photo upload support
- Active/inactive status

### Orders
- Unique order number format: `ORD-YYYYMMDD-0001`
- Comprehensive status tracking
- Linked to one store and one buyer

### Order Items
- Snapshot of product price at order time
- Quantity and line total calculation

### Payments
- One payment proof per order
- Image upload with buyer name

### Cart Items
- Per-buyer cart management
- Single-store constraint per checkout

## 🔐 Authorization & Security

### Middleware
- **role:admin** - Admin-only routes
- **role:seller** - Seller routes
- **role:buyer** - Buyer routes

### Policies
- **StorePolicy**: Sellers manage only their own stores
- **ProductPolicy**: Sellers manage only products in their stores
- **OrderPolicy**: Role-based access to orders
- **CartItemPolicy**: Buyers manage only their own cart

### Transaction Safety
- All stock updates use `DB::transaction()` with `lockForUpdate()`
- Prevents race conditions in concurrent orders
- Validates stock availability before confirmation

## 🌐 Routes Overview

### Public Routes
- `GET /` - Landing page / store listing
- `GET /stores` - Browse all stores
- `GET /stores/{store}` - View store catalog with search

### Buyer Routes (Authenticated)
- Cart management (`/cart`)
- Checkout (`/checkout`)
- Order management (`/my/orders`)
- Payment proof upload
- Order cancellation & confirmation

### Seller Routes (Authenticated)
- Dashboard (`/seller/dashboard`)
- Store CRUD (`/seller/stores`)
- Product CRUD (`/seller/stores/{store}/products`)
- Order management (`/seller/orders`)
- Revenue reports (`/seller/reports/revenue`)
- Order history (`/seller/reports/history`)

### Admin Routes (Authenticated)
- Dashboard (`/admin/dashboard`)
- User management (`/admin/users`)
- Store monitoring (`/admin/stores`)
- Order monitoring (`/admin/orders`)
- Platform reports (`/admin/reports/revenue`, `/admin/reports/history`)

## 📝 Business Logic Highlights

### Order Number Generation
```php
Format: ORD-YYYYMMDD-0001
- Daily sequence counter
- Unique order identification
- Database lock prevents duplicates
```

### Stock Reduction Transaction
```php
// Seller confirms order
DB::transaction(function() use($order) {
    // Lock order and products
    $order = Order::lockForUpdate()->find($id);
    
    foreach ($order->items as $item) {
        $product = Product::lockForUpdate()->find($item->product_id);
        
        // Validate stock
        if ($product->stock < $item->qty) {
            throw new Exception("Insufficient stock");
        }
        
        // Reduce stock
        $product->decrement('stock', $item->qty);
    }
    
    // Update status
    $order->update(['status' => 'PROCESSING']);
});
```

### Cart Single-Store Constraint
- Buyer cannot add products from different stores to cart
- Must checkout or clear cart before switching stores
- Ensures clean order-to-store relationships

## 🎨 Frontend (Views)

**Note**: Controllers and backend logic are fully implemented. Blade views need to be created for the UI. The project uses Bootstrap 5 for responsive design.

Required views structure:
```
resources/views/
├── auth/                      # Login, Register
├── layouts/                   # Main layout, navbar, sidebar
├── storefront/                # Public store listing & catalog
├── cart/                      # Shopping cart
├── checkout/                  # Checkout process
├── buyer/orders/              # Buyer order management
├── seller/                    # Seller dashboard & management
│   ├── dashboard.blade.php
│   ├── stores/
│   ├── products/
│   ├── orders/
│   └── reports/
└── admin/                     # Admin panel
    ├── dashboard.blade.php
    ├── users/
    ├── stores/
    ├── orders/
    └── reports/
```

## 🚨 Key Implementation Notes

1. **Storage Configuration**: Make sure to run `php artisan storage:link` for image uploads
2. **Database Transactions**: Stock updates use database locking to prevent overselling
3. **File Uploads**: Payment proofs and product photos stored in `storage/app/public/`
4. **Authorization**: All sensitive actions protected by policies and middleware
5. **Revenue Calculation**: Only COMPLETED orders count toward revenue

## 🔄 Order Workflow Example

1. **Buyer** browses stores and adds products to cart
2. **Buyer** proceeds to checkout → Order created with status `PENDING`
3. **Buyer** uploads payment proof → Status changes to `WAITING_SELLER_CONFIRMATION`
4. **Seller** reviews payment proof and confirms → Status `PROCESSING` + stock reduced
5. **Seller** marks order ready → Status `READY_OR_SHIPPED`
6. **Buyer** confirms receipt → Status `COMPLETED` (revenue counted)

## 📞 Support & Development

For questions or issues:
1. Check migrations are run: `php artisan migrate:status`
2. Verify database connection: `php artisan db:show`
3. Clear cache if needed: `php artisan optimize:clear`

## 📄 License

This project is built on Laravel framework. Laravel is open-sourced software licensed under the MIT license.

---

**Built with ❤️ using Laravel 12 + Bootstrap 5**

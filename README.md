# iMart Enterprise API

iMart is a robust, scalable Enterprise Resource Planning (ERP) and E-commerce backend built with Laravel 12. It provides a unified API for managing products, orders, inventory, financial transactions, and user hierarchies across multiple roles.

## 🚀 Key Features

### 👤 Identity & Access Management
- **Sanctum Authentication**: Secure API token management.
- **RBAC (Role-Based Access Control)**: Powered by Spatie Permissions.
  - **Roles**: `super admin`, `admin`, `operator`, `distributor`, `customer`, `accountant`, `product_manager`.
- **OTP Verification**: Integrated SMS service for phone and password verification.

### 📦 Product & Inventory Management
- **Multi-level Categories**: Standard and Combo categories.
- **Product Variants**: Support for attributes, variants, and stock management.
- **Bulk Operations**: Import/Export products and categories via Excel.
- **Combo Products**: Group multiple products into marketable combos.

### 🛒 Order & Sales Flow
- **Flexible Ordering**: Support for direct purchases and distributor-led orders.
- **Cart & Wishlist**: Persistent cart for users/guests and wishlist management.
- **Order Intelligence**: Automated tax/shipping calculation and stock deduction.
- **Coupon System**: Discount management with validation logic.
- **Payment Gateway**: Integrated with Razorpay.
- **Address Management**: Multiple shipping and billing addresses per user.
- **Order Tracking**: Status management from `pending` to `delivered`.

### 📊 Reporting & Analytics
- **PDF Invoices**: Auto-generated PDF invoices for orders.
- **Excel Exports**: Bulk export for Products and Categories.
- **Activity Logs**: detailed audit trails for core models (Product, Order, etc.).
- **Financial Reporting**: Admin dashboards for financial overview.

### 💰 Financial System
- **Wallet System**: Track balances and transaction history.
- **Payout Requests**: Management of withdrawal requests for distributors/vendors.

### 📍 Location & Logistics
- **Geographic Hierarchy**: Manage States, Districts, Cities, and Zones.
- **Profession Tracking**: Role-specific profession data for users.

## 🛠 Technology Stack

- **Framework**: [Laravel 12.x](https://laravel.com)
- **Authentication**: [Laravel Sanctum](https://laravel.com/docs/sanctum)
- **Permissions**: [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- **Database**: MySQL / SQLite (Test)
- **Excel Handling**: [Laravel Excel (Maatwebsite)](https://docs.laravel-excel.com)
- **PDF Generation**: [DomPDF](https://github.com/barryvdh/laravel-dompdf)
- **Frontend Tooling**: [Vite](https://vitejs.dev) with [TailwindCSS 4.0](https://tailwindcss.com)

## 🛠 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd imart
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**:
   ```bash
   cp .env.example .env
   # Update your DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
   php artisan key:generate
   ```

4. **Database Initialization**:
   ```bash
   php artisan migrate --seed
   ```

5. **Run Development Server**:
   ```bash
   # Using the custom dev script (concurrently runs server, queue, vite)
   npm run dev
   ```

## 🧪 Testing

The project includes a comprehensive verification suite:

```bash
# Run all tests
php artisan test

# Run the core API verification test
php artisan test tests/Feature/ApiAllTest.php
```

## 📁 Project Structure

- `app/Http/Controllers/Api`: Core API logic and controllers.
- `app/Repositories`: Repository pattern implementation for data persistence.
- `app/Services`: Business logic layer.
- `database/seeders`: Role, Permission, and Demo data seeders.
- `routes/api.php`: Version-less, unified enterprise routing.
- `tests/Feature`: Automated API verification tests.

## 📝 License

This project is licensed under the MIT License.

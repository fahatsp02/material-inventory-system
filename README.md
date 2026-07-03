# Material Inventory System

A Laravel-based Material Inventory Management System to manage Categories, Materials, and Material Transactions with automatic Current Balance calculation.

---

## Features

### Category Management
- Create Category
- View Categories
- Update Category
- Soft Delete Category

### Material Management
- Create Material
- View Materials
- Update Material
- Soft Delete Material
- Search Materials
- Filter Materials by Category

### Material Transaction Management
- Add Inward Quantity (+)
- Add Outward Quantity (-)
- View Transactions
- Soft Delete Transactions
- Search Transactions
- Filter Transactions by Category and Material

### Inventory Calculation
Current Balance is automatically calculated using:

```text
Current Balance = Opening Balance + Sum of All Transactions
```

Example:

```text
Opening Balance = 100

Transactions:
+25
-10

Current Balance = 115
```

---

## Project Structure

### Models
- Category
- Material
- MaterialTransaction

### Controllers
- CategoryController
- MaterialController
- MaterialTransactionController

### Form Requests
#### Category
- StoreCategoryRequest
- UpdateCategoryRequest

#### Material
- StoreMaterialRequest
- UpdateMaterialRequest

#### Material Transaction
- StoreMaterialTransactionRequest
- UpdateMaterialTransactionRequest

### Resources
- CategoryResource
- MaterialResource
- MaterialTransactionResource

### Services
- MaterialTransactionService

### Seeders
- CategorySeeder
- MaterialSeeder
- MaterialTransactionSeeder

### Views
#### Dashboard
- dashboard.blade.php

#### Categories
- index.blade.php
- create.blade.php
- edit.blade.php

#### Materials
- index.blade.php
- create.blade.php
- edit.blade.php

#### Material Transactions
- index.blade.php
- create.blade.php
- edit.blade.php

---

## Technologies Used

- Laravel 12
- PHP 8.x
- MySQL
- Bootstrap 5
- Eloquent ORM

---

## Installation

Clone Repository:

```bash
git clone https://github.com/fahatsp02/material-inventory-system.git
```

Install Dependencies:

```bash
composer install
```

Copy Environment File:

```bash
cp .env.example .env
```

Generate Application Key:

```bash
php artisan key:generate
```

Run Migrations & Seeders:

```bash
php artisan migrate:fresh --seed
```

Start Server:

```bash
php artisan serve
```

---

## Seeder Data

### Categories
- Raw Material
- Finish Goods
- Spares
- Machines
- Others

### Materials
- 2 Materials under each category

### Transactions
- Positive and Negative sample transactions for testing inventory calculations

---

## Development Time

| Module | Time Taken |
|----------|------------|
| Backend Development | 3 Hours |
| Frontend Development | 4.5 Hours |
| Total Time | 7.5 Hours |

---

## Author

**Fahat Pawaskar**

Laravel Developer

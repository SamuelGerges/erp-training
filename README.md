# ERP Training Demo
Laravel 10 – Custom HMVC Architecture

---

## Overview

ERP Training Demo is a modular Laravel 10 project built using a custom HMVC architecture (without external module packages).

The goal of this project is to demonstrate how HR operations integrate with Financial accounting processes inside an ERP system.

This demo focuses on:

- Vacation Management (HR)
- General Ledger (Financial)
- Double-Entry Accounting
- Employee Account Statements
- Modular HMVC Structure

---

## Business Idea Behind the Demo

This project demonstrates a real ERP flow:

1. An employee submits a vacation request.
2. The system calculates vacation cost.
3. A GL Journal entry is automatically generated.
4. Two journal lines are created:
    - Debit: Vacation Expense
    - Credit: Vacation Payable
5. The movement appears in the Employee Account Statement.

This shows how operational HR events impact financial records using proper accounting principles.

---

## Modules Included

### HR Module
- Employees
- Vacation Requests
- Vacation duration calculation

### Financial Module
- Chart of Accounts (Hierarchical structure)
- GL Journals
- GL Journal Lines (Double-entry accounting)
- Automatic posting from Vacation module
- Employee Account Statement Report

---

## Architecture

This project uses a custom modular HMVC structure:

```
Erp/
 ├── Core/
 ├── HR/
 ├── Vacation/
 └── Financial/
```

Each module contains:

```
App/
Database/
routes/
resources/views/
Providers/
```

Modules are registered via custom Service Providers.

---

## Custom Module Generator

You can create a new ERP module using:

```bash
php artisan make:erp-module ModuleName --all
```

This generates:

- Model
- Controller
- Migration
- Routes
- Service Provider
- Views directory
- Database directory

Inside:

```
Erp/ModuleName/
```

---

## Installation

### 1. Clone Repository

```bash
git clone git@github.com:SamuelGerges/erp-training.git
cd erp-training
```

---

### 2. Install Dependencies

```bash
composer install
composer update
```

---

### 3. Environment Setup

```bash
cp .env.example .env
```

Update database credentials in `.env`.

---

### 4. Create Database

Create a MySQL database manually:

```
erp_training
```

---

### 5. Run Migrations

```bash
php artisan migrate
```

---

### 6. Seed Demo Data

```bash
php artisan db:seed
```

Seeder will generate:

- Employees
- Chart of Accounts tree
- Financial structure

---

### 7. Run Application

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000
```

---

## Authentication

The project uses Laravel Breeze for authentication.

After login, the user is redirected to:

```
/dashboard
```

---

## Key Technical Concepts

- Custom HMVC Architecture
- Modular Service Providers
- Double Entry Accounting System
- Database Transactions
- Eloquent Relationships
- Running Balance Calculation
- Hierarchical Chart of Accounts
- Cross-module integration (HR → Financial)

---

## Educational Purpose

This demo is designed for:

- ERP system learning
- Accounting system implementation
- Laravel modular architecture practice
- Understanding operational-to-financial system integration

---

## Author

Samuel Gerges  
GitHub: https://github.com/SamuelGerges

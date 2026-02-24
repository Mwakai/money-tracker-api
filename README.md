# Money Tracker API

A RESTful API built with Laravel that allows users to manage multiple wallets and track income and expense transactions. This is a backend-only application designed to be consumed by a frontend client.

---

## Requirements

- PHP 8.1+
- Laravel 12
- MySQL
- Composer

---

## Setup

**1. Clone the repository**
```bash
git clone <repository-url>
cd money-tracker-api
```

**2. Install dependencies**
```bash
composer install
```

**3. Copy the environment file and configure your database**
```bash
cp .env.example .env
```

Update the following values in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=money_tracker_api
DB_USERNAME=root
DB_PASSWORD=
```

**4. Generate application key**
```bash
php artisan key:generate
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Start the development server**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

---

## API Endpoints

All endpoints are prefixed with `/api` and return JSON.

### Users

#### Create a user
```
POST /api/users
```
Request body:
```json
{
    "name": "John Doe",
    "email": "john@example.com"
}
```

#### View user profile
Returns all wallets, each wallet's balance, and the total balance across all wallets.
```
GET /api/users/{user}
```

---

### Wallets

#### Create a wallet
```
POST /api/users/{user}/wallets
```
Request body:
```json
{
    "name": "Business Wallet"
}
```

#### View a wallet
Returns the wallet's balance and all its transactions.
```
GET /api/wallets/{wallet}
```

---

### Transactions

#### Add a transaction
```
POST /api/wallets/{wallet}/transactions
```
Request body:
```json
{
    "type": "income",
    "amount": 1500.00
}
```

> `type` must be either `income` or `expense`. `amount` must be a positive number.

---

## Response Format

All responses follow this structure:

```json
{
    "data": {},
    "message": "Success message",
    "status": 200
}
```

---

## Database Structure

```
users
├── id
├── name
├── email (unique)
└── timestamps

wallets
├── id
├── user_id (FK → users)
├── name
└── timestamps

transactions
├── id
├── wallet_id (FK → wallets)
├── type (income | expense)
├── amount (decimal)
└── timestamps
```

---

## Balance Calculation

Balances are calculated dynamically from transactions — nothing is stored:

- **Wallet balance** = sum of income − sum of expenses for that wallet
- **User total balance** = sum of all wallet balances

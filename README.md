<p align="center">
  <img src="public/favicon.svg" alt="SendHome icon" width="96" height="96">
</p>

<h1 align="center">SendHome</h1>

<p align="center">Cashier remittance simulation</p>

A university web project that simulates a worker abroad sending dollars home, where a local cashier delivers Egyptian pounds to the family's wallet.

> **Simulation only.** No real money, bank, InstaPay or Vodafone Cash is connected. Running a real service like this in Egypt would require Central Bank of Egypt licensing.

## The problem
Families receiving a monthly allowance can lose part of it to fees and tips. This demo shows every fee before the money is sent and keeps a record of each step.

## Features
| Role | What they can do |
|---|---|
| **Sender** | Register, manage recipients, send money with a live fee preview, follow transactions, cancel before sending |
| **Cashier** | Search waiting senders, accept a request, mark it as sent, pause availability |
| **Receiver** | See incoming money and confirm receipt |
| **Admin** | Totals, full transaction details and ledger, CSV export, users, cashiers, rate and fees |

Also: role-based login, receipts, profile and password change, dark mode, interactive background and responsive pages.

## How a transfer works
```mermaid
flowchart TD
    A[Created] -->|sender simulates payment| B[Looking for a cashier]
    B -->|cashier accepts, balance reserved| C[Cashier accepted]
    C -->|cashier sends| D[Sent to wallet]
    D -->|receiver confirms| E[Completed]
    A --> X[Cancelled]
    B --> X
    C --> X
```

### Fee example (default settings, editable by the admin)
| Item | EGP |
|---|---|
| $200 at 50 EGP per dollar | 10,000 |
| Platform fee (1%) | -100 |
| Cashier fee (1%) | -100 |
| **Received in wallet** | **9,800** |

## Built with
- **Backend:** PHP 8.3+, Laravel 13, `laravel/ui`
- **Frontend:** Blade (HTML), Bootstrap 5, CSS, JavaScript, Vite, Sass
- **Database:** MySQL / MariaDB (XAMPP)
- **Tests:** PHPUnit with in-memory SQLite

## Getting started (Windows with XAMPP)

### Requirements
- XAMPP with PHP 8.3 or newer
- Composer, Node.js LTS and Git
- In `php.ini`, enable: `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `zip`

### Installation
1. Clone the repository:
   ```powershell
   git clone YOUR_REPO_URL remittance-demo
   cd remittance-demo
   ```
2. Install packages and create your local settings file:
   ```powershell
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   ```
3. Start MySQL in XAMPP, create an empty database, and add your own connection details to your local settings file. Never commit that file.
4. Create the tables, load the starting data and run:
   ```powershell
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```
5. Open http://127.0.0.1:8000

## Running the tests
```powershell
npm run build
php artisan test
```
The tests cover page loading for each role, login role matching, fee amounts, the full transfer journey, cancellation, double sending and access by the wrong cashier.

## Project structure
```text
app/
  Http/
    Controllers/
      Admin/          Dashboard, users, cashiers, settings, transfers
      Auth/           Login with role check
      Cashier/        Dashboard, waiting requests, sending
      Recipient/      Incoming money and confirmation
      Sender/         Dashboard, recipients, transfers
      PageController, ProfileController, TransferViewController
    Middleware/       EnsureRole (limits pages by role)
    Requests/         StoreRecipient, StoreTransfer, SendTransfer
  Models/             User, Recipient, Cashier, Setting, Transfer, StatusLog, LedgerEntry
  Policies/           TransferPolicy, RecipientPolicy
  Services/           FeeCalculator, TransferStatus, CashierAssigner
bootstrap/app.php     Registers the role middleware
database/
  migrations/         Table definitions
  seeders/            Starting data
public/
  css/demo.css        Visual styles
  js/demo.js          Fee preview, dark mode, interactive background
resources/views/
  admin/  auth/  cashier/  sender/  public/  profile/
  transfers/          List, details and receipt
  layouts/  partials/ Shared page parts
  errors/             403, 404, 419, 500
routes/web.php        All addresses
tests/Feature/        Automated tests
```

## Database
```mermaid
erDiagram
    USERS ||--o| CASHIERS : "may be"
    USERS ||--o{ RECIPIENTS : "adds as sender"
    USERS ||--o{ TRANSFERS : sends
    RECIPIENTS ||--o{ TRANSFERS : receives
    CASHIERS |o--o{ TRANSFERS : handles
    TRANSFERS ||--o{ STATUS_LOGS : records
    TRANSFERS ||--o{ LEDGER_ENTRIES : records
```
`SETTINGS` holds the exchange rate and fee percentages.

## Design decisions
- Money is stored as whole cents and piasters to avoid rounding errors.
- Each transfer keeps its own rate and fees, so later changes do not alter old receipts.
- Balance changes use database transactions and row locks.
- Demo wallet numbers must start with `DEMO-`.



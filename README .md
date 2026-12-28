# SendHome: cashier remittance simulation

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
2. Install packages and create the settings file:
   ```powershell
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   ```
3. Start MySQL in XAMPP and create a database named `remittance_demo`.
4. In `.env`, set these lines (remove any `#` in front of them):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=remittance_demo
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Build and run:
   ```powershell
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```
6. Open http://127.0.0.1:8000

## Running the tests
```powershell
npm run build
php artisan test
```
The tests cover page loading for each role, login role matching, fee amounts, the full transfer journey, cancellation, double sending and access by the wrong cashier.

## Project structure
```text
app/
  Http/Controllers/   Sender, Cashier, Recipient, Admin, Auth
  Http/Middleware/    EnsureRole
  Http/Requests/      Form validation
  Models/             User, Recipient, Cashier, Setting, Transfer, StatusLog, LedgerEntry
  Policies/           Who may access each record
  Services/           FeeCalculator, TransferStatus, CashierAssigner
database/             Migrations and demo data seeder
resources/views/      Blade pages
public/css, public/js Visual styles and interaction
routes/web.php        All addresses
tests/Feature/        Automated tests
```

## Design decisions
- Money is stored as whole cents and piasters to avoid rounding errors.
- Each transfer keeps its own rate and fees, so later changes do not alter old receipts.
- Balance changes use database transactions and row locks.
- Demo wallet numbers must start with `DEMO-`.




# Trading API - CLAUDE.md

## Instructions for Claude
- Do NOT explain code unless explicitly asked to.
- Companion Flask bot lives at `C:\Users\Xlythe\trading-flask` (use `cd` via CLI to work in it). Entry hook: `C:\Users\Xlythe\trading-flask\src\hooks.py`. The Flask bot POSTs trade events to this trading-api.
- When asked to create a table or add/modify columns, ALWAYS complete the full migration workflow via CLI:
  1. Create the migration file (`php artisan make:migration ...` or write directly under `database/migrations/`)
  2. Edit the migration `up()` / `down()` methods with the schema changes
  3. Update or create the related Eloquent model(s) in `app/Models/` (fillable, casts, relationships)
  4. Run `php artisan migrate` from the CLI to push the migration — do not stop at file creation
  5. Verify success from command output; if it fails, fix and re-run

## Project Overview

Laravel 8 REST API for trading on Binance and other exchanges (MEXC, etc.).

- **Stack**: PHP (Laravel 8), MySQL, Laravel Sanctum (API auth)
- **Database**: `trading_db` — MySQL via WAMP (root, no password)
- **MySQL binary**: `C:\wamp64\bin\mysql\mysql9.1.0\bin\mysql.exe`
- **Base URL**: `http://localhost/trading-api/public`
- **API Playground**: `http://localhost/trading-api/public/dev/api-playground`

## API Routes

### Public
| Method | Path | Controller |
|---|---|---|
| POST | `/api/register` | `AuthController@register` |
| POST | `/api/login` | `AuthController@login` |

### Auth:sanctum
| Method | Path | Controller |
|---|---|---|
| POST | `/api/logout` | `AuthController@logout` |
| GET | `/api/user` | `AuthController@user` |
| GET | `/api/binance/accounts` | `BinanceController@accounts` |
| GET | `/api/binance/positions` | `BinanceController@positions` |
| GET | `/api/binance/past-positions` | `BinanceController@pastPositions` |
| GET | `/api/binance/transactions` | `BinanceController@transactions` |

### Dev (local only)
| Method | Path |
|---|---|
| GET | `/dev/api-playground` |
| POST | `/dev/api-playground/token` |

## Controllers

- `App\Http\Controllers\Api\AuthController` — register, login, logout, user
- `App\Http\Controllers\Api\BinanceController` — accounts/positions/past-positions/transactions scoped to `uni_id`
- `App\Http\Controllers\Dev\ApiPlaygroundController` — local-only playground

## Database Schema

### `users`
PK: `id` (int). `uni_id` (UUID) is the FK used across all trading tables. Auto-generated on create.

### `binance_accounts`
PK: `api_key` (string). FK `uni_id` → `users.uni_id`.
- `demo`: 1=paper/testnet, 0=live
- `enabled`: 1=enabled, 0=disabled
- `deleted_at`: NULL = active (manual soft-delete)

### `binance_positions`
Open positions. FK `api_key` → `binance_accounts.api_key`.
- `update_time`: Binance ms timestamp
- `position_amt`: positive=long, negative=short

### `binance_pastpositions`
Closed positions. FK `api_key` → `binance_accounts.api_key`.
- `side`: tinyint (BUY/SELL close direction)
- `order_id`: Binance orderId string

### `binance_transactions`
Deposit/withdrawal history. FK `api_key` → `binance_accounts.api_key`.
- `type`: DEPOSIT or WITHDRAWAL
- `amount`: positive for deposit, negative for withdrawal
- `transaction_time`: Binance ms timestamp

## Models

| Model | Table | PK |
|---|---|---|
| `User` | `users` | `id` |
| `BinanceAccount` | `binance_accounts` | `api_key` (string) |
| `BinancePosition` | `binance_positions` | `id` |
| `BinancePastPosition` | `binance_pastpositions` | `id` |
| `BinanceTransaction` | `binance_transactions` | `id` |

## Conventions

- `decimal(20,8)` for all price/amount columns
- `uni_id` UUID scopes all data per user
- Exchange tables prefixed: `binance_*`, future: `mexc_*`
- No `updated_at` on trading tables
- `AppServiceProvider::boot()` sets `Schema::defaultStringLength(191)` for MySQL compat

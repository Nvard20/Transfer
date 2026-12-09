# Arev Transfer

Airport transfer booking site: Laravel 13 + MySQL, Blade pages with the original CSS/JS.
The old static version is kept in the `static-site` branch.

## Roles

| Role | Can do |
|---|---|
| `super_admin` | everything: bookings, zones, prices, cars, hotels, tours, users |
| `admin` | bookings: status, assign driver, car plate, notes |
| `driver` | `/driver`: own trips, start / complete |
| `partner` | `/partner`: book for its own hotel, see that hotel's bookings |
| `customer` | book and pay (login required), `/account` |

Sign-up always creates a `customer`. Other roles are given in **Admin → Users**.
The `super_admin` role can not be created or given from the site: it is added by hand in the database (below).

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_* in .env, then:
php artisan migrate --seed
php artisan serve
```

In `local`, the seeder also adds demo users (password `password`):
`admin@arev.test`, `driver@arev.test`, `driver2@arev.test`, `partner@arev.test`, `customer@arev.test`.

## Creating a super admin

1. Make a password hash:

   ```bash
   php artisan tinker --execute="echo Hash::make('YOUR-PASSWORD');"
   ```

2. Insert the user in MySQL (paste the hash):

   ```sql
   INSERT INTO users (name, email, password, role, is_active, email_verified_at, created_at, updated_at)
   VALUES ('Super Admin', 'you@example.com', '<hash>', 'super_admin', 1, NOW(), NOW(), NOW());
   ```

   To make an existing account super admin: `UPDATE users SET role = 'super_admin' WHERE email = 'you@example.com';`

## Payments

`PAYMENT_GATEWAY` in `.env`:

- `fake`: a local test page, no money moves (default for development).
- `ameria`: Ameriabank vPOS. Set `AMERIA_CLIENT_ID`, `AMERIA_USERNAME`, `AMERIA_PASSWORD` from the bank.
  With `AMERIA_TEST_MODE=true` it uses the bank's test server and charges 10 AMD.

A booking is marked paid only after the server asks the bank for the payment status.

## Tests

Tests use a separate MySQL database `transfer_test` (see `phpunit.xml`):

```bash
php artisan test
```

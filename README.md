# Car4Rent — Car Rental Management System (PHP + MySQL)

**Car4Rent** is a simple car rental web application built with **PHP (no framework)** and **MySQL**.

It provides:

- Public pages to browse cars and view car details
- Client registration + login
- Car rental requests (queued with date range + pricing)
- Rented cars page for clients (view/cancel/extend)
- Admin dashboard to manage cars, users, and the rental queue (confirm/approve/decline/delete)

> Note: This repo expects you to set up the database locally and configure MySQL credentials.

---

## Features

### Client (User)
- Register account
- Login
- View available cars (with manufacturer filter + keyword search)
- View car details
- Start a rental request from the car details page. This submits `carId`, `startDate`, `endDate` **plus your account email/password** in one form — you don't need to be logged in first, the rent action logs you in as part of submitting it.
- Auto-calculated total days and total price (`TotalDays * cars.Price`)
- View rented cars (requests) and manage them (cancel/extend)
- Print a rental record as PDF (via `js/Print.js` + jsPDF)

### Admin
- Login using the credentials in `view/Admin/account.json`
- View rental queue with user + car details
- Confirm/approve/decline rentals (status updates in DB)
- Manage cars (add/edit/delete + upload image)
- Manage users (delete users, blocked if they have active rentals)

---

## How the project works (request flow + responsibilities)

This application is implemented as a small "router + controller + model + views" setup — no framework, no autoloader, just `index.php` including everything it needs per request.

### Request lifecycle (top-level)

Every request goes through the same pipeline before branching into client or admin logic:

```mermaid
flowchart LR
    A([Browser]) --> B["index.php<br/>includes html/Header.html"]
    B --> C["Controller::getWeb()<br/>reads $_REQUEST['command']"]
    C --> D["Model<br/>mysqli + business logic"]
    D --> E[("MySQL<br/>cars / users / rental_queue")]
    E -->|AFTER UPDATE trigger| F["update_car_status<br/>flips car back to Available"]
```

### Client / public flow

```mermaid
flowchart TD
    Start(["?command=..."]) --> Home["home / about<br/>include html/*.html"]

    Start --> Browse["viewCars / searchCars&keyword=.."]
    Browse --> BrowseM["Model::getAvailableCarList()<br/>Model::searchCar()"]
    BrowseM --> BrowseV["view/viewCars.php<br/>filter dropdown + car grid"]

    Start --> Details["viewCarDetails&ID=.."]
    Details --> DetailsM["Model::getCarDetails()"]
    DetailsM --> DetailsV["view/viewCarDetails.php<br/>'Rent This Car' modal"]

    Start --> Register["register"]
    Register --> RegisterM["Model::registerUser()"]

    Start --> Login["login (POST)"]
    Login --> LoginM["Model::getUserByEmailAndPassword()"]
    LoginM --> LoginS["set $_SESSION['userId']"]
    LoginS --> LoginR["redirect -> RentedCars"]

    Start --> Rent["startRent (POST)<br/>carId, startDate, endDate, email, password"]
    Rent --> RentM["Model::addToRentalQueue()<br/>Status = 'Pending'"]
    RentM --> RentS["set $_SESSION['userId']"]
    RentS --> RentR["redirect -> RentedCars"]

    Start --> Rented["RentedCars<br/>requires $_SESSION['userId']"]
    Rented --> RentedM["Model::getRentedCarsByUserId()"]
    RentedM --> RentedV["view/RentedCars.php"]
    RentedV --> Cancel["POST cancelRental<br/>-> Model::cancelRental()"]
    RentedV --> Extend["POST extendRental<br/>-> Model::updateRentalEndDateAndPricing()"]
    RentedV --> Print["Print button<br/>-> js/Print.js + jsPDF"]
```

### Admin flow

```mermaid
flowchart TD
    AStart(["?command=..."]) --> ALogin["login (POST)"]
    ALogin --> ACheck["checkAdminLogin()<br/>reads view/Admin/account.json"]
    ACheck -->|match| ASession["set $_SESSION['admin'] = true"]
    ASession --> ARedirect["redirect -> adminPage"]
    ACheck -->|no match| AClientLogin["falls through to normal client login check"]

    AStart --> APage["adminPage<br/>requires $_SESSION['admin'] === true"]
    APage --> APageM["Model::getRentalQueue()<br/>Model::getUserList()<br/>Model::getCarList()"]
    APageM --> APageV["view/Admin/mainPage.php<br/>tabs: Rental Queue / Users / Cars"]

    APageV --> ACars["insertCar / updateCar / deleteCar<br/>-> Model + image saved to uploads/"]
    APageV --> AQueue["confirmRental / deleteRental / updateRental<br/>-> Model"]
    APageV --> AUsers["updateUser / deleteUser<br/>-> Model, blocked if user has active rentals"]
```

### Detailed flow (what happens per feature)

#### 1) Entry point + routing
- `index.php` prints the page header, includes `html/Header.html`, then includes `controller/controller.php`.
- `Controller::getWeb()` reads `$_REQUEST['command']` and routes using a `switch` statement.
- For each route, the controller may:
  - call methods on `Model` (DB + business rules)
  - `include(...)` a PHP/HTML page from `view/` or `html/`.
- `Controller`'s constructor calls `session_start()` and instantiates `Model`, so a DB connection is opened on every request.

#### 2) Browse cars
- `?command=viewCars`:
  - `Model::getAvailableCarList()` returns cars where `Status='Available'`.
  - `view/viewCars.php` renders a manufacturer filter dropdown and a grid of car cards.
- `?command=searchCars&keyword=...`:
  - `Model::searchCar($keyword)` searches by `Model` or `Manufacturer`.
  - The same `view/viewCars.php` page renders results.

#### 3) View car details + rent
- `?command=viewCarDetails&ID=...`:
  - `Model::getCarDetails($id)` returns a single car record.
  - `view/viewCarDetails.php` shows details and a "Rent This Car" modal.
- Renting submits to `?command=startRent` (POST) with `carId`, `startDate`, `endDate`, `email`, `password`:
  - The controller looks up the user via `Model::getUserByEmailAndPassword()` — the account must already exist.
  - `TotalDays` is computed from the date diff, `TotalPrice = TotalDays * cars.Price` (via `Model::getCarPriceById()`).
  - `Model::addToRentalQueue(...)` inserts into `rental_queue` with `Status='Pending'`.
  - On success, `$_SESSION['userId']` is set and the user is redirected to `?command=RentedCars`. If the email/password doesn't match a user, it redirects to `?command=register` instead.

#### 4) Rented cars (client)
- `?command=RentedCars` (requires `$_SESSION['userId']`, otherwise redirects to login):
  - `view/RentedCars.php` loads rentals using `Model::getRentedCarsByUserId($userId)`.
  - Each rental row provides actions:
    - **Cancel** → POST `?command=cancelRental` (controller calls `Model::cancelRental()`)
    - **Extend** → POST `?command=extendRental` (controller calls `Model::updateRentalEndDateAndPricing()`)
    - **Print** uses `js/Print.js` + jsPDF to export the record.

#### 5) Admin dashboard
- Admin login goes through the same `?command=login` route as clients:
  - The controller checks the submitted email/password against `view/Admin/account.json` first (`checkAdminLogin()`).
  - If it matches, `$_SESSION['admin'] = true` and the browser is redirected to `?command=adminPage`.
  - If not, it falls back to the normal client login check.
- `?command=adminPage` (requires `$_SESSION['admin'] === true`, otherwise redirects to login):
  - Controller fetches `rentalQueue`, `users`, and `cars` via `Model`.
  - `view/Admin/mainPage.php` displays 3 tabs: Rental Queue, Users, Cars.
- Admin actions are performed by routing back to the controller with commands like:
  - `?command=confirmRental&QueueID=...`
  - `?command=deleteRental&QueueID=...`
  - `?command=deleteCar&CarID=...`
  - `?command=insertCar` / `?command=updateCar` (POST, car fields + image upload)
  - `?command=updateUser` (POST) / `?command=deleteUser&UserID=...` (GET, blocked if the user has active rentals)

---

## Tech Stack

- **PHP** (no framework)
- **MySQL** (via `mysqli`, prepared statements)
- **HTML/CSS/JavaScript** (static pages + custom CSS per page)
- **jsPDF** (client-side PDF export for rented-car records)

---

## Project Structure (high level)

- `index.php` — entry point and router launcher
- `controller/controller.php` — routing + request handling (`Controller` class)
- `model/model.php` — database layer + business logic (`Model` class)
- `html/` — static page fragments (`Header.html`, `Footer.html`, `HomePage.html`, `About Us.html`)
- `view/` — dynamic UI pages:
  - `login.php`, `register.php`, `viewCars.php`, `viewCarDetails.php`, `RentedCars.php`, `addCars.php`, `editCars.php`
  - `Admin/mainPage.php` — admin dashboard (3 tabs)
  - `Admin/account.json` — admin credentials (plain JSON, see below)
- `css/` — one stylesheet per page/section
- `js/Print.js` — jsPDF-based print/export for rented cars
- `images/` — bundled sample/static images (home page, about, etc.)
- `uploads/` — car photos uploaded through the admin add/edit-car forms (must be writable)
- `Newsalakyan.sql` — database schema (`cars`, `users`, `rental_queue`) + the `update_car_status` trigger

---

## Database Setup

1. Create/import the database using `Newsalakyan.sql`.
2. The SQL creates a database named **`salakyan`** and the three required tables: `cars`, `users`, `rental_queue`.
3. `rental_queue` has foreign keys to `users` and `cars` with `ON DELETE CASCADE`.

### MySQL Connection
DB credentials are set directly in:
- `model/model.php`

Find this line:
```php
$this->db = new mysqli("localhost", "root", "", "salakyan");
```
Replace `root` / password with your local MySQL credentials.

### Trigger behavior (car availability)
The SQL defines a trigger `update_car_status` on `rental_queue` updates. When a rental row is updated so that `Status = 'Confirmed'` and `RentEndDate <= CURRENT_DATE`, the trigger sets the linked car's `Status` back to `'Available'`.

---

## Run Locally

### Using PHP built-in server (quick test)
From the project directory:

```bash
php -S localhost:8000
```

Then open:
- `http://localhost:8000/index.php`

> If you use XAMPP/WAMP, place the project under your web root (e.g. `htdocs/Car4Rent`) and access it via your local server instead.

---

## Admin Credentials

Admin login goes through the normal `?command=login` form, but is checked against `view/Admin/account.json` (plain-text JSON, not a DB table):

```json
{
  "email": "admin@example.com",
  "password": "adminpassword"
}
```

Change these values before deploying anywhere beyond your own machine.

---

## Important Notes / Caveats

- Passwords for both users and the admin account are stored and compared as **plain text** in the current code (`users.Password`, `view/Admin/account.json`). For anything beyond local testing, switch to `password_hash()` / `password_verify()`.
- Ensure `uploads/` is writable so car image uploads work.
- Renting a car (`startRent`) asks for email/password inline — the account must already be registered; there's no "guest checkout."
- This project uses query-string routing via `?command=...` — there's no `.htaccess`/pretty-URL rewriting.
- No `LICENSE` file is currently in the repo — add one if you want the terms below to be enforceable.

---

## Screens / Routes (by command)

The controller routes requests like:
- `?command=home`
- `?command=about`
- `?command=viewCars`
- `?command=searchCars&keyword=...`
- `?command=viewCarDetails&ID=...`
- `?command=login`
- `?command=register`
- `?command=adminPage`
- `?command=RentedCars`

Admin/customer mutations:
- `?command=startRent` (POST)
- `?command=cancelRental` (POST)
- `?command=extendRental` (POST)
- `?command=confirmRental&QueueID=...` (GET)
- `?command=deleteRental&QueueID=...` (GET)
- `?command=insertCar` / `?command=updateCar` (POST)
- `?command=deleteCar&CarID=...` (GET)
- `?command=updateUser` (POST) / `?command=deleteUser&UserID=...` (GET)

---

## License

MIT (or replace with your preferred license — no `LICENSE` file exists in the repo yet).

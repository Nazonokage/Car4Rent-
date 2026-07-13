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
- View available cars
- View car details
- Start a rental request with:
  - Start date
  - End date
  - Auto-calculated total days and total price
- View rented cars (requests) and manage them (cancel/extend depending on UI/actions)

### Admin
- Login using `view/Admin/account.json`
- View rental queue with user + car details
- Confirm/approve/decline rentals (status updates in DB)
- Manage cars (add/edit/delete + upload image)
- Manage users (delete users if no active rentals)

---

## How the project works (request flow + responsibilities)

This application is implemented as a small “router + controller + model + views” setup.

### High-level Mermaid diagram

```mermaid
flowchart TD
    U[Browser] -->|HTTP request to index.php| I[index.php]
    I --> C[controller/controller.php (Controller->getWeb())]
    C --> M[model/model.php (Model)
    (MySQL queries + business logic)]

    C -->|include view/html| V1[HTML fragments in html/]
    C -->|render pages| V2[Pages in view/]

    subgraph Public / Client
      C --> R1[command=home/about]
      C --> R2[command=viewCars/searchCars -> view/viewCars.php]
      C --> R3[command=viewCarDetails -> view/viewCarDetails.php]
      C --> R4[command=register -> view/register.php]
      C --> R5[command=login -> view/login.php]
      C --> R6[command=startRent -> insert into rental_queue]
      C --> R7[command=RentedCars -> view/RentedCars.php]
      R7 -->|POST cancelRental| C
      R7 -->|POST extendRental| C
    end

    subgraph Admin
      C --> A1[command=login (admin check)
      uses view/Admin/account.json]
      C --> A2[command=adminPage -> view/Admin/mainPage.php]
      A2 -->|GET/POST actions| C
      C -->|insertCar/updateCar/deleteCar| M
      C -->|confirmRental/deleteRental/updateRental| M
      C -->|updateUser/deleteUser| M
    end

    M --> DB[(MySQL: cars, users, rental_queue)]
    DB -->|trigger| DBT[Trigger update_car_status
    (auto availability logic)]
```

### Detailed flow (what happens per feature)

#### 1) Entry point + routing
- `index.php` prints the page header, includes `html/header.html`, then includes `controller/controller.php`.
- `Controller->getWeb()` reads `$_REQUEST['command']` and routes using a `switch` statement.
- For each route, the controller may:
  - call methods on `Model` (DB + business rules)
  - `include(...)` a PHP/HTML page from `view/` or `html/`.

#### 2) Browse cars
- `?command=viewCars`:
  - `Model->getAvailableCarList()` returns cars where `Status='Available'`.
  - `view/viewCars.php` renders a manufacturer filter dropdown and a grid of car cards.
- `?command=searchCars&keyword=...`:
  - `Model->searchCar($keyword)` searches by `Model` or `Manufacturer`.
  - The same `view/viewCars.php` page renders results.

#### 3) View car details + rent
- `?command=viewCarDetails&ID=...`:
  - `Model->getCarDetails($id)` returns a single car record.
  - `view/viewCarDetails.php` shows details and a “Rent This Car” modal.
- Renting submits to `?command=startRent` (POST):
  - Controller calculates `TotalDays` by date diff and `TotalPrice = TotalDays * cars.Price`.
  - `Model->addToRentalQueue(...)` inserts into `rental_queue` with `Status='Pending'`.
  - On success, session `$_SESSION['userId']` is set and the user is redirected to `?command=RentedCars`.

#### 4) Rented cars (client)
- `?command=RentedCars`:
  - `view/RentedCars.php` loads rentals using `Model->getRentedCarsByUserId($userId)`.
  - Each rental row provides actions:
    - **Cancel** → POST `?command=cancelRental` (controller calls `Model->cancelRental()`)
    - **Extend** → POST `?command=extendRental` (controller calls `Model->updateRentalEndDateAndPricing()`)
    - **Print** uses `js/Print.js` + jsPDF.

#### 5) Admin dashboard
- Admin login:
  - Controller checks admin credentials by reading `view/Admin/account.json`.
  - If correct, sets `$_SESSION['admin']=true` and redirects to `?command=adminPage`.
- `?command=adminPage`:
  - Controller fetches `rentalQueue`, `users`, and `cars` via `Model`.
  - `view/Admin/mainPage.php` displays 3 tabs: Rental Queue, Users, Cars.
- Admin actions are performed by routing back to the controller with commands like:
  - `?command=confirmRental&QueueID=...`
  - `?command=deleteRental&QueueID=...`
  - `?command=deleteCar&CarID=...`
  - `?command=insertCar` / `?command=updateCar` (car + image upload)
  - `?command=updateUser` / `?command=deleteUser`

---

## Tech Stack

- **PHP**
- **MySQL**
- **HTML/CSS/JavaScript** (static pages + custom CSS)
- **mysqli** for database access

---

## Project Structure (high level)

- `index.php` - entry point and router launcher
- `controller/controller.php` - routing + request handling
- `model/model.php` - database layer + business logic
- `html/` - page fragments (header/footer/home/about)
- `view/` - UI pages (login/register/admin pages/car pages)
- `css/` - styling files
- `images/` - sample images
- `uploads/` - uploaded/attached car images
- `Newsalakyan.sql` - database schema + trigger

---

## Database Setup

1. Create/import the database using `Newsalakyan.sql`.
2. The SQL creates a database named: **`salakyan`** and the required tables.
3. Ensure the tables exist:
   - `cars`
   - `users`
   - `rental_queue`

### MySQL Connection
DB credentials are currently set in:
- `model/model.php`

Find this line:
```php
$this->db = new mysqli("localhost", "root", "", "salakyan");
```
Replace `root` / password if needed.

### Trigger behavior (car availability)
The SQL defines a trigger `update_car_status` on `rental_queue` updates.
When a rental is updated to `Confirmed` and `RentEndDate <= CURRENT_DATE`, the trigger sets the linked car `Status` back to `'Available'`.

---

## Run Locally

### Using PHP built-in server (quick test)
From the project directory:

```bash
php -S localhost:8000
```

Then open:
- `http://localhost:8000/index.php`

> If you use XAMPP/WAMP, place the project under your web root (e.g. `htdocs/Car4Rent`) and access it via your local server.

---

## Admin Credentials

Admin login is read from:
- `view/Admin/account.json`

This file must contain keys like:
- `email`
- `password`

---

## Important Notes / Caveats

- Passwords in `users` appear to be stored and compared as plain values in current code. For production use, hash passwords with `password_hash()` / `password_verify()`.
- Ensure `uploads/` is writable so image uploads work.
- This project uses query-string routing via `?command=...`.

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
- `?command=updateUser` / `?command=deleteUser&UserID=...` (GET)

---

## License

MIT (or replace with your preferred license).


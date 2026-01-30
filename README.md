# Ride Booking API

A simple **ride-booking backend** built with **Laravel**, exposing JSON APIs for **passengers** and **drivers**, and a **Blade-based admin panel** to view rides.

This project is designed as a clean, scalable MVP suitable for **mobile apps**, **technical assignments**, and **interview submissions**.

---

## Features

### Passenger APIs

* Create a ride request (pickup & destination coordinates)
* Approve a driver who claimed the ride
* Mark a ride as completed

### Driver APIs

* Update current latitude/longitude
* Fetch nearby pending ride requests
* Claim/request a ride
* Mark a ride as completed

### Ride Completion Logic

A ride is marked **COMPLETED** only when:

* Passenger has completed **AND**
* Driver has completed

### Admin Panel (Blade)

* View all rides (paginated)
* View ride details:

  * Passenger
  * Driver
  * Pickup & destination coordinates
  * Ride status
  * Timestamps (claimed, approved, completed)

---

## Tech Stack

* **Laravel**
* **PHP 8.2+**
* **SQLite**
* **Blade**
* **Bootstrap 5**


> No authentication system is implemented (by requirement).
> Instead, access is restricted via **headers**, **URL keys**, and **sessions**.

---

## Project Structure

```
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── Api/
 │   │   │   ├── PassengerRideController.php
 │   │   │   └── DriverRideController.php
 │   │   └── Admin/
 │   │       └── RideController.php
 │   └── Middleware/
 │       ├── RequireActorId.php
 │       └── AdminKeyMiddleware.php
 ├── Models/
 │   ├── User.php
 │   ├── Ride.php
 │   └── DriverLocation.php
 └── Services/
     └── RideService.php
```

---

## Setup Instructions

### Clone the repository

```bash
git clone <repo-url>
cd ride-booking
```

### Install dependencies

```bash
composer install
```

### Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

ADMIN_KEY=dev
SESSION_DRIVER=file
```

Create SQLite file:

```bash
touch database/database.sqlite
```

---

### Run migrations & seed demo data

```bash
php artisan migrate:fresh --seed
```

This seeds:

* 1 Passenger
* 1 Driver
* Pending / Claimed / Active / Completed rides

---

### Start the server

```bash
php artisan serve
```

App will be available at:

```
http://127.0.0.1:8000
```

---

## API Access Rules (No Auth)

### Passenger & Driver APIs

Access is restricted using a header:

```
X-Actor-Id: <user_id>
```

* Passenger endpoints → Passenger user ID
* Driver endpoints → Driver user ID

---

### Admin Panel Access

Admin panel is protected using:

* **First access** via URL key
* **Subsequent access** via session

#### First time:

```
http://127.0.0.1:8000/admin/rides?admin_key=some-secret
```

#### After login:

```
http://127.0.0.1:8000/admin/rides
```



---

## API Endpoints

### Passenger

| Method | Endpoint                             | Description    |
| ------ | ------------------------------------ | -------------- |
| POST   | `/api/passenger/rides`               | Create ride    |
| POST   | `/api/passenger/rides/{id}/approve`  | Approve driver |
| POST   | `/api/passenger/rides/{id}/complete` | Complete ride  |

### Driver

| Method | Endpoint                          | Description     |
| ------ | --------------------------------- | --------------- |
| POST   | `/api/driver/location`            | Update location |
| GET    | `/api/driver/rides/nearby`        | Nearby rides    |
| POST   | `/api/driver/rides/{id}/claim`    | Claim ride      |
| POST   | `/api/driver/rides/{id}/complete` | Complete ride   |

---

## API Response Format

### Success

```json
{
  "success": true,
  "data": { ... }
}
```

### Error

```json
{
  "success": false,
  "error": {
    "code": "RIDE_STATE_CONFLICT",
    "message": "Ride cannot be approved in current status."
  }
}
```

### HTTP Status Codes

* `200` OK
* `201` Created
* `403` Forbidden
* `404` Not Found
* `409` Conflict (invalid state transition)
* `422` Validation error

---

## API Testing (Postman)

* Full Postman **collection + environment** provided
* Includes:

  * Happy path flow
  * Negative test cases
* Import JSON files into Postman and run with **Collection Runner**

---

## Nearby Ride Search (SQLite-Safe)

Since SQLite does not support trigonometric SQL functions, nearby search uses:

1. **Bounding box filter (SQL)**
2. **Haversine distance calculation (PHP)**

This works on:

* SQLite (dev)
* MySQL / PostgreSQL (prod)

---

## Design Decisions

* **Service Layer (`RideService`)**

  * Handles all state transitions
  * Uses DB transactions + `lockForUpdate()`
* **No Auth (per requirement)**

  * Actor headers for APIs
  * Session-based admin access
* **Factories & Seeders**

  * Easy reset and testing
* **Blade Admin**

  * No frontend framework

---

## Author

**Amit Kumar Gupta**
PHP/Laravel Developer

---

## License

This project is for educational and evaluation purposes.

---
# DriveNow Car Rental

![DriveNow homepage](docs/screenshots/homepage.jpg)

**DriveNow** is a responsive car-rental management system built with **PHP and MySQL**. It supports customer registration, availability search, reservations, payments, car administration, and operational reports in one lightweight web application.

## Features

- User registration and login with role-based access
- Search by office, category, transmission, fuel, seats, year, and price
- Date-based availability checking to prevent overlapping reservations
- Reservation lifecycle: reserve, pick up, return, cancel, and pay
- Admin car management with photo uploads and status updates
- Customer and reservation reporting dashboards
- Responsive desktop and mobile interface
- Demo offices, customers, cars, reservations, and payments included

## Screenshots

| Homepage | Login | Registration |
|---|---|---|
| ![Homepage](docs/screenshots/homepage.jpg) | ![Login](docs/screenshots/login.jpg) | ![Registration](docs/screenshots/register.jpg) |

## Technology Stack

- PHP 8+
- MySQL / MariaDB
- PDO
- HTML5 and CSS3
- JavaScript-free server-rendered interface
- XAMPP for local development

## Project Structure

```text
car_rentalV2/
|-- app/                 # PHP application pages and shared helpers
|-- public/
|   |-- css/             # Application styles
|   `-- images/          # Hero, authentication, and vehicle photos
|-- database/
|   `-- schema.sql       # Database schema and demo data
|-- docs/
|   `-- screenshots/     # README preview images
|-- index.php            # Redirect entry point
`-- README.md
```

## Database Design

```mermaid
erDiagram
    OFFICE ||--o{ CAR : manages
    CUSTOMER ||--o{ RESERVATION : creates
    CAR ||--o{ RESERVATION : is_reserved
    RESERVATION ||--o| PAYMENT : receives

    OFFICE {
        int office_id PK
        string name
        string city
    }
    CUSTOMER {
        int customer_id PK
        string name
        string email UK
        string password
        string role
    }
    CAR {
        int car_id PK
        string plate_id UK
        string brand
        string model
        int office_id FK
        string status
    }
    RESERVATION {
        int reservation_id PK
        int customer_id FK
        int car_id FK
        date pickup_date
        date return_date
        string status
        decimal total
    }
    PAYMENT {
        int payment_id PK
        int reservation_id FK
        decimal amount
        string method
    }
```

## Installation

### Requirements

- XAMPP or a PHP/MySQL development environment
- PHP 8.0 or newer
- MySQL 8 / MariaDB
- Modern web browser

### XAMPP Setup

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `car_rentalV2` folder into `C:\xampp\htdocs\`.
3. Open [phpMyAdmin](http://localhost/phpmyadmin).
4. Import `database/schema.sql`.
5. Visit [http://localhost/car_rentalV2](http://localhost/car_rentalV2).

The schema creates the `car_rental` database, all required tables, demo accounts, offices, vehicles, reservations, and payments.

### Database Configuration

The default connection in `app/inc.php` is:

```php
$pdo = new PDO(
    'mysql:host=localhost;dbname=car_rental;charset=utf8mb4',
    'root',
    ''
);
```

Update the host, database name, username, or password if your MySQL installation differs.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@drivenow.com` | `admin123` |
| Customer | `sara@mail.com` | `1234` |

## Core Workflows

### Customer

1. Register or sign in.
2. Select pick-up and return dates.
3. Apply fleet filters.
4. Reserve an available vehicle.
5. View reservations and record payment.
6. Pick up, cancel, or return a reservation according to status.

### Administrator

1. Sign in with the admin account.
2. Add or update vehicles and their status.
3. Upload a vehicle photo.
4. Review all customer reservations.
5. Open operational reports and database summaries.

## Development Notes

- Passwords are stored as SHA-256 hashes in the demo schema.
- Availability is checked against existing reservations before insertion.
- The application is intended as an educational/demo project; harden authentication, authorization, CSRF protection, file validation, and database credentials before production use.
- Replace demo credentials and do not expose real customer or payment data.

## Container Deployment

The repository includes a production-ready PHP/Apache Docker image. Supply one of these database variable sets when deploying:

| Variable | Description |
|---|---|
| `MYSQLHOST` or `DB_HOST` | MySQL host |
| `MYSQLPORT` or `DB_PORT` | MySQL port |
| `MYSQLDATABASE` or `DB_NAME` | Database name |
| `MYSQLUSER` or `DB_USER` | Database user |
| `MYSQLPASSWORD` or `DB_PASSWORD` | Database password |

The container waits for MySQL and imports `database/schema.sql` on startup.

## License

This project is provided for educational use. Review and replace third-party vehicle and interface images before commercial distribution.

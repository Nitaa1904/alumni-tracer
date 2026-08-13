# Alumni Tracer

A web-based Alumni Tracer Study application built with Laravel to manage alumni data and monitor alumni outcomes after graduation.

This project was developed as a portfolio project to demonstrate practical experience in Laravel web application development, including authentication, CRUD operations, data validation, filtering, statistical dashboards, CSV export, automated testing, and Docker-based deployment configuration.

## Features

### Authentication
- Login
- Registration
- Logout
- Email verification
- Password reset
- Profile management

### Dashboard
- Total alumni statistics
- Working alumni statistics
- Entrepreneur statistics
- Further study statistics
- Unemployed alumni statistics

### Alumni Management
- Add alumni
- View alumni list
- View alumni details
- Edit alumni data
- Delete alumni data
- Search alumni by name
- Filter alumni by faculty
- Pagination

### Tracer Study
- Track alumni status after graduation
- Company / institution information
- Position information
- Employment field
- Search by alumni name
- Filter by alumni status
- Tracer Study statistics

### Data Export
- Export Tracer Study data to CSV

### Validation
- Required field validation
- Email format validation
- Unique email validation
- Faculty validation
- Alumni status validation
- Graduation year validation

### Automated Testing
- Authentication testing
- Registration testing
- Email verification testing
- Password reset testing
- Profile testing
- Authorization testing
- Alumni CRUD testing
- Alumni validation testing
- Tracer Study testing
- Statistical testing
- Filtering testing
- CSV export testing

## Tech Stack

| Technology | Usage |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Web application framework |
| Laravel Breeze | Authentication scaffolding |
| Blade | Server-side templating |
| Tailwind CSS | UI styling |
| Alpine.js | Frontend interactions |
| Vite | Frontend asset bundling |
| Pest | Automated testing |
| Faker | Test data generation |
| PostgreSQL | Database |
| Docker | Application containerization |
| Apache | Web server |

## Application Structure

```text
Alumni Tracer
│
├── Authentication
│   ├── Login
│   ├── Register
│   ├── Email Verification
│   ├── Password Reset
│   └── Profile Management
│
├── Dashboard
│   └── Alumni Statistics
│
├── Alumni Management
│   ├── List
│   ├── Detail
│   ├── Create
│   ├── Edit
│   ├── Delete
│   ├── Search
│   ├── Faculty Filter
│   └── Pagination
│
└── Tracer Study
    ├── Statistics
    ├── Name Filter
    ├── Status Filter
    └── CSV Export
````

## Key Implementation

### Authentication

The application provides a complete authentication flow including:

* User registration
* Login and logout
* Email verification
* Password reset
* Profile management
* Protected application pages

### Alumni Data Management

The application implements CRUD functionality for alumni records with validation and relationship handling.

Users can:

* Create alumni records
* View detailed alumni information
* Update alumni records
* Delete alumni records
* Search alumni by name
* Filter alumni by faculty
* Navigate data using pagination

### Tracer Study

Tracer Study data is integrated with alumni records to provide information about alumni outcomes after graduation.

The system supports several alumni statuses:

* Working
* Entrepreneurship
* Further Study
* Not Working

The Tracer Study page provides summary statistics, filtering, and CSV export functionality.

### Data Validation

Form requests are validated before data is stored or updated.

Validation includes:

* Required fields
* Email format
* Email uniqueness
* Faculty relationship
* Alumni status
* Graduation year format

Validation errors are displayed directly on the form to provide feedback to users.

## Automated Testing

The project uses **Pest** for automated feature testing.

The latest test run produced:

```text
Tests:       38 passed
Assertions:  97
Failed:      0
```

The test suite covers:

* Authentication
* Registration
* Email verification
* Password reset
* Profile management
* Authorization
* Alumni CRUD
* Input validation
* Tracer Study
* Statistics
* Filtering
* CSV export

The automated tests help verify that the application's main workflows continue to function correctly after changes.

## Docker

The project includes a Dockerfile with a multi-stage build.

### Frontend Build

The first stage uses Node.js to:

1. Install frontend dependencies
2. Build Vite assets
3. Generate the production frontend build

### Laravel Application

The second stage uses PHP with Apache to:

1. Install required PHP extensions
2. Configure Apache rewrite support
3. Install Composer dependencies
4. Copy the Laravel application
5. Copy the generated frontend assets
6. Configure Laravel storage and cache permissions

The container is configured to serve the Laravel application from the `public` directory.

## Local Installation

### Requirements

Make sure the following are installed:

* PHP 8.2+
* Composer
* Node.js
* npm
* PostgreSQL

### 1. Clone the Repository

```bash
git clone https://github.com/Nitaa1904/alumni-tracer.git
cd alumni-tracer
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure Environment

Copy the example environment file:

**Windows:**

```bash
copy .env.example .env
```

**Linux / macOS:**

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 5. Configure Database

Update the database configuration in `.env` according to your PostgreSQL environment.

Run the migrations:

```bash
php artisan migrate
```

### 6. Build Frontend Assets

For development:

```bash
npm run dev
```

### 7. Run Laravel

In another terminal:

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Running Tests

Run the complete automated test suite with:

```bash
php artisan test
```

Or run Pest directly:

```bash
./vendor/bin/pest
```

## Project Highlights

* Built with Laravel 12
* Complete authentication flow
* CRUD-based alumni management
* Relationship-based faculty filtering
* Tracer Study management
* Statistical dashboard
* Search and filtering
* CSV data export
* Server-side validation
* Automated feature testing with Pest
* 38 passing tests and 97 assertions
* Docker deployment configuration
* Responsive web interface using Tailwind CSS

## Screenshots

### Login

The application provides a dedicated authentication page for users to securely access the Alumni Tracer system.
![Login Page](public/images/Login.png)

### Dashboard

The dashboard provides an overview of alumni conditions after graduation through statistical cards and quick access to major application features.
![Login Page](public/images/Dashboard.png)

### Alumni Management

The Alumni Management page provides search, faculty filtering, pagination, and CRUD operations for alumni records.
![Login Page](public/images/Alumni Manajement.png)

### Alumni Form

The alumni form handles both alumni information and Tracer Study data with server-side validation.
![Login Page](public/images/Alumni Form.png)

### Tracer Study

The Tracer Study page provides statistical summaries, search and status filtering, alumni outcome information, and CSV export functionality.
![Login Page](public/images/Tracer Study.png)

## Purpose

This project was developed as a portfolio project to demonstrate practical software engineering skills in:

* Laravel web development
* Backend application development
* Database integration
* Authentication and authorization
* Form validation
* CRUD implementation
* Data filtering
* Automated testing
* Application deployment configuration

## Author

**Nita Fitrotul Mar’ah**

Software Engineering Graduate
Telkom University Purwokerto

* GitHub: [https://github.com/Nitaa1904](https://github.com/Nitaa1904)
* LinkedIn: [https://linkedin.com/in/nitafitrotul](https://linkedin.com/in/nitafitrotul)
* Portfolio: [https://nitaportfolio.vercel.app](https://nitaportfolio.vercel.app)


# PUPCurvey

<img src="public/pupcurvey-logo.png" alt="PUPCurvey Logo" width="120">

====

PUPCurvey is a survey management and engagement platform built for the Polytechnic University of the Philippines. PUPCurvey enables students to discover, answer, and track surveys while earning redeemable points. PUPCurvey equips professors and administrators with tools to manage surveys, review submissions, and oversee user accounts.

====

## Table of Contents

====

- [Overview](#overview)
- [Technical Stack](#technical-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [Running the Application](#running-the-application)
- [Building Frontend Assets](#building-frontend-assets)
- [Database Setup](#database-setup)
- [Notification System](#notification-system)
- [User Roles](#user-roles)
- [Contributing](#contributing)
- [License](#license)

====

## Overview

====

PUPCurvey is a Laravel-based web application designed for the PUP community. The system connects students with survey opportunities, tracks participation through a points-based wallet, and provides administrative oversight for survey lifecycle management.

Core capabilities:

- Students browse available surveys filtered by program, year level, and availability
- Students answer surveys and earn points credited to their wallet
- Students redeem points with professors through the wallet system
- Professors manage their assigned surveys and review student redemptions
- Administrators oversee all users, adjust points, and manage system settings
- Real-time notifications via Reverb websockets for points earned and redeemed events

====

## Technical Stack

====

| Layer | Technology |
|-------|------------|
| Backend | Laravel PHP Framework |
| Frontend | Blade Templates, Tailwind CSS, Alpine.js |
| Styling | Custom CSS with PUP Maroon and Gold theme |
| Real-time | Laravel Reverb (WebSockets) |
| Database | MySQL / MariaDB |
| Queue | Database-driven notification queue |
| Assets | Vite for frontend bundling |

====

## Project Structure

====

```
PUPCURVEY/
├── app/
│   ├── Filament/                 # Admin panel resources and pages
│   ├── Http/
│   │   ├── Controllers/          # Request handlers
│   │   └── Middleware/           # HTTP middleware
│   ├── Models/                   # Eloquent models
│   ├── Notifications/            # Notification classes
│   ├── Policies/                 # Authorization policies
│   └── Providers/                # Service providers
├── config/                       # Application configuration
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Database seeders
├── public/                       # Public assets
├── resources/
│   ├── css/                      # Stylesheets
│   ├── js/                       # JavaScript
│   └── views/                    # Blade templates
├── routes/                       # Route definitions
├── tests/                        # Feature and unit tests
└── vite.config.js                # Vite configuration
```

====

## Installation

====

PUPCurvey requires PHP, Composer, Node.js, and a MySQL/MariaDB database.

```powershell
composer install
php artisan key:generate
php artisan reverb:install
npm install
npm run build
```

====

## Environment Configuration

====

Copy `.env.example` to `.env` and configure the following variables:

```ini
APP_NAME=PUPCurvey
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pupcurvey
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=reverb
REVERB_APP_ID=...
REVERB_APP_KEY=...
REVERB_APP_SECRET=...
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

The `.env` file is excluded from version control for security. PUPCurvey does not track `.env` in Git.

====

## Running the Application

====

Start the Laravel development server and the Reverb WebSocket server in separate terminals:

```powershell
php artisan serve
php artisan reverb:start
```

PUPCurvey is accessible at `http://localhost:8000`.

====

## Building Frontend Assets

====

Rebuild CSS and JavaScript assets after modifying frontend files:

```powershell
npm run build
```

For development with hot-reloading:

```powershell
npm run dev
```

====

## Database Setup

====

Run migrations and seeders to initialize the database:

```powershell
php artisan migrate --seed
```

PUPCurvey seeders create demo users, professors, surveys, and wallet transactions for testing.

====

## Notification System

====

PUPCurvey persists notifications in the database and broadcasts them via Reverb. Live notifications appear when:

- Points are earned after completing a survey
- Points are redeemed with a professor
- Survey status changes (approved, rejected)

Private channel authorization is defined in `routes/channels.php`. The sidebar displays an unread notification count badge for authenticated users.

====

## User Roles

====

| Role | Capabilities |
|------|-------------|
| Student | Browse and answer surveys, view wallet, redeem points |
| Professor | Manage surveys, review redemptions, view dashboard |
| Admin | Manage all users, adjust points, configure system settings |

====

## Contributing

====

PUPCurvey welcomes contributions. Follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/feature-name`)
3. Commit changes (`git commit -m "Description"`)
4. Push to the branch (`git push origin feature/feature-name`)
5. Open a Pull Request

====

## License

====

PUPCurvey is developed for the Polytechnic University of the Philippines.

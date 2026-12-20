# Facility Reservation System

A web-based facility reservation system designed for fitness centers and other facility rental businesses. The application supports basketball court and gymnasium reservations, with an administrative interface for managing reservations, users, facility settings, and customer communications.

## Project Overview

The system was built as a web application with Progressive Web App (PWA) support. Customers can access the reservation platform through a browser and install the application on supported devices.

The application includes separate customer-facing and administrator-facing areas.

## Key Features

### Customer Features

- User registration and login
- Google sign-in using OAuth 2.0 to retrieve basic profile information
- Email-based account verification using one-time verification codes
- Password reset through email
- Facility reservation for:
  - Basketball Court
  - Gymnasium
- Basketball Court reservation options for individual and group bookings
- Reservation details and status tracking
- Cash and GCash payment method selection / payment information
- Customer feedback and facility ratings
- Helpdesk messaging with the administrator
- Facility announcements and reservation information
- Installable PWA experience on supported browsers and devices

### Administrator Features

- Dashboard for reservation and facility monitoring
- Reservation management, including status updates and cancellations
- Walk-in reservation creation
- Account management for customers and administrators
- Account status management, including disabling accounts
- Administrative password reset and account updates
- Facility configuration, including rates, capacity, and reservation requirements
- Announcement management
- GCash account details and QR image management
- Customer feedback viewing
- Helpdesk conversation management

## Technical Implementation

- The helpdesk chat refreshes messages through periodic AJAX requests (polling); it is not implemented with WebSockets.
- Google sign-in uses the Google API PHP Client and requests the user's email and profile scopes.
- Email notifications and verification messages are handled using PHPMailer.
- PWA support is configured through a web app manifest and a service worker. The current service worker applies a Network First strategy to image requests; this should not be described as full offline support.

## Technology Stack

| Area | Technologies |
|------|--------------|
| Backend | PHP |
| Frontend | HTML, CSS, JavaScript, jQuery |
| Database | MySQL / MariaDB |
| Authentication | PHP sessions, Google OAuth 2.0 |
| Email | PHPMailer, SMTP |
| PWA | Web App Manifest, Service Worker |
| PHP dependencies | Composer, Google API PHP Client, Monolog |

## Database

The application uses tables for account records and roles, facility configuration, basketball court reservations, gymnasium reservations, e-wallet configuration, announcements, customer feedback, and helpdesk conversations.

The original database export is excluded from this repository because it contains establishment-specific information. A sanitized database schema and sample data may be prepared separately for local development.

## Screenshots

### Customer Interface

![Customer Dashboard with Install App strip](screenshots/dash-w-user-pwa-strip.png)
![Customer Dashboard without Install App strip](screenshots/dash-w-user-wo-pwa-strip.png)
![Helpdesk Chat Page](screenshots/helpdesk.png)
![Reservation Initial Page](screenshots/res-init.png)
![Reservation Form - Basketball](screenshots/res-bball.png)
![Reservation Form - Gymnasium](screenshots/res-gym.png)
![Reservation E-Wallet Info](screenshots/res-ewallet-info.png)
![Tracker Page](screenshots/tracker.png)
![Tracker Reservation Info](screenshots/tracker-info.png)
![Tracker Feedback Form](screenshots/tracker-feed.png)
![Tracker Feedback Info](screenshots/tracker-feed-info.png)
![About Page](screenshots/about.png)
![Profile Page](screenshots/profile.png)

### Administrator Panel Interface

![Dashboard Page](screenshots/admin-dash.png)
![Helpdesk Chat Page](screenshots/admin-help.png)
![Reservation Management](screenshots/admin-res-panel.png)
![Reservation Management](screenshots/admin-res-panel-manual.png)
![Reservation Management](screenshots/admin-res-info.png)
![Settings Management](screenshots/admin-settings.png)
![Settings Management](screenshots/admin-settings-1.png)
![Account Management](screenshots/admin-accounts.png)
![Feedback Page](screenshots/admin-feed.png)


### Login & Registration Interface

![Login Page](screenshots/login.png)
![Registration Page](screenshots/register.png)
![Reset Password Page](screenshots/reset.png)
![Reset Password Page](screenshots/reset-pass.png)

### Progressive Web App Samples

![PWA Sample For Login](screenshots/pwa-login.png)
![PWA Sample For Dashboard](screenshots/pwa-dash.png)

## Local Setup

### Requirements

- PHP with MySQLi extension
- MySQL or MariaDB
- Composer
- Web server (Apache recommended)

### Installation

1. Clone or download this repository.
2. Place the project inside your web server's document root.
3. Install the required PHP dependencies:

  ```bash
  composer install
  ```

4. Create a MySQL/MariaDB database.
5. Import the sanitized database schema and sample data once available.
6. Configure the database connection and third-party service credentials.
7. Configure Google OAuth and SMTP settings if you intend to use Google sign-in and email verification.
8. Access the application through your local web server.

**Note:** The application requires database configuration and third-party service credentials before all features can function. PHPMailer is included in the project source under the `phpmailer/` directory.

## Security and Configuration Notice

This repository contains an anonymized portfolio version of the original application.

- All production credentials have been replaced with demo or placeholder values.
- Configure your own database, SMTP, and Google OAuth credentials before running the application.
- Do not use production payment QR codes or private account details.
- The repository excludes original customer records and establishment-specific information.
- Review all configuration files before deploying the application.

A `.gitignore` file does not hide secrets that are already committed to Git history.

## Project Status

Completed portfolio showcase project. The hosted demo uses an anonymized configuration, while this repository contains a separate version intended for source code review and local setup.

## License

No open-source license is provided. Public visibility of this repository does not automatically grant permission to reuse, redistribute, or deploy the source code or client-owned assets.

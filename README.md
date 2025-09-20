# Odds Subscription Platform

A simple PHP-based web application for managing user subscriptions, payments, and access to premium content.

## Features
- User registration and authentication
- Subscription management (Free, Standard, Premium plans)
- Payment simulation for upgrades
- User dashboard with plan-based access codes
- Transaction history
- Admin management of subscribers

## Folder Structure
```
admin/                # Admin tools and subscriber management
auth/                 # Authentication and subscription logic
    create_checkout_session.php
    subscription_success.php
    register.php
    ...
db/                   # Database connection
    db.php
home/                 # User dashboard and main pages
    index.php
    logout.php
    subscribe.php
    user_dashboard.php
```

## Setup
1. Clone the repository:
   ```
   git clone https://github.com/yourusername/odds-subscription-platform.git
   ```
2. Import the `betting_marketplace` database and configure credentials in `db/db.php`.
3. Place the project in your web server directory (e.g., `htdocs` for XAMPP).
4. Access via `http://localhost/Odds/home/index.php`.

## Requirements
- PHP 7+
- MySQL
- Web server (Apache recommended)

## License
MIT

## Author
Your Name

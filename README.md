## URL Shortener – Backend Assignment (Sembark)

This project is developed as part of the Backend Developer Assignment for Sembark.
The primary focus of this assignment is backend logic, including role-based authorization, company-level isolation, and restricted URL shortener behavior, implemented using Laravel.

The UI is intentionally kept minimal to emphasize backend correctness and rule enforcement.

## Tech Stack
- Framework: Laravel 12.49.0
- Language: PHP 8.4.1
- Database: MySQL
- Authentication: Laravel session-based authentication
- UI: Blade templates (HTML only)


## Project Summary
- Single application supporting multiple companies
- Each company can have multiple users
- Users operate strictly under assigned roles
- Short URL creation and visibility are fully role-restricted
- Short URLs are not publicly resolvable, as per assignment rules

## Roles Supported
- SuperAdmin
- Admin
- Member

## Default 
Role                Email                  Password
SuperAdmin      super@admin.com             12345
Admin           admin@company.com           12345
Member	        member@company.com          12345

## Roles
- SuperAdmin
- Admin
- Member
- Sales
- Manager


## Assignment Rules Covered
✔ Laravel 10/11/12 used as base framework
✔ MySQL used as database
✔ SuperAdmin created using raw SQL seeder
✔ Role-based authentication & authorization
✔ Invitation restrictions enforced
✔ Admin / Member / SuperAdmin cannot create short URLs
✔ Role-based URL visibility rules implemented
✔ Each company isolated from others
✔ Short URLs are not publicly resolvable
✔ /s/{code} always returns 404 (blocked intentionally)

## Application Flow
1. SuperAdmin
  - Logs in using seeded credentials
  - Invites new companies
  - Cannot create or view short URLs
2. Admin
  - Belongs to a single company
  - Can view short URLs created by other companies
  - Cannot create short URLs
  - Cannot invite Admin or Member roles
3. Member
  - Can view short URLs not created by themselves\
  - Cannot create short URLs

## URL Shortener Behavior
  - Short codes are randomly generated
  - Stored internally in the database
  - Public access (/s/{code}) is disabled
  - Any attempt to access short URL publicly returns 404

## Project Setup (Local)
 - git clone https://github.com/Mrsaini1610/sembark-url-shortener.git
 - cd sembark-url-shortener
 - composer install
 - cp .env.example .env
 - php artisan key:generate
 - php artisan migrate --seed
 - php artisan serve

## Notes
- UI is intentionally minimal (no CSS)
- No external APIs used
- Focus strictly on backend assignment requirements

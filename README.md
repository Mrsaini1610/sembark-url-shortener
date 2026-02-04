# URL Shortener – Backend Assignment

## Tech Stack
- Laravel 12.49.0
- MySQL
- PHP 8.4.1

## Setup Steps
1. git clone
2. composer install
3. cp .env.example .env
4. php artisan key:generate
5. php artisan migrate --seed
6. php artisan serve

## Default 
Role                Email                  Password
SuperAdmin      super@admin.com             12345
Admin           admin@company.com           12345
Sales	        sales@company.com           12345
Manager	        manager@company.com         12345
Member	        member@company.com          12345

## Roles
- SuperAdmin
- Admin
- Member
- Sales
- Manager


## Assignment Rules Covered
- Role-based authentication & authorization
- Invitation restrictions enforced
- Admin/Member/SuperAdmin cannot create short URLs
- Role-based URL listing visibility
- Short URLs are not publicly resolvable
- `/s/{code}` redirects to original URL
- SuperAdmin created using raw SQL seeder


## Testing
Manual testing can be done via browser.
Role-based dashboards render different data as per assignment rules.


## AI Usage Disclosure
- ChatGPT was used for syntax validation and structure review.
- Core logic, role rules, and flow were implemented manually.


## Notes
- UI is intentionally minimal (HTML only)
- Focus is on backend logic as per assignment requirements

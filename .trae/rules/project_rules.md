1. Code Style
Indentation: 4 spaces (PSR-12 standard).
Naming Conventions:
Database table: snake_case plural (example: data_services).
Column/field: snake_case singular (example: vehicle_name, rupiah, date).
Model: Singular PascalCase (example: DataService).
Filament Resource: PascalCase + Resource (example: DataServiceResource).
Use type-hinting and return type declarations in PHP.
Add PHPDoc for important functions.

2. Languages ​​& Frameworks
Backend: Laravel 11 (PHP 8.2).
Admin Panel: FilamentPHP 3.2.
Database: MySQL.
Frontend Styling (Filament): TailwindCSS (default from Filament).
Optional: You can use Spatie packages (Media Library, Settings, Permission) if needed.

3. Framework & Plugin Rules
Authentication & RBAC: Always use Filament Shield.
User management: Use Filament Breezy for profiles and 2FA.
File/media upload: Use the Filament Spatie Media Library.
Settings: Use Spatie Settings + the Filament Settings plugin.
All UI resources/admins should be grouped in the relevant Sidebar Menu Group (e.g., "Vehicle Data").

4. API & Integration Rules
All APIs must be protected with Filament Shield (RBAC).
Default API format: JSON (camelCase keys).
Avoid using external APIs unless they are configured in .env (e.g., Google Login, Resend Email).

5. Migration & Database Rules
Use Laravel migrations for all schema changes.
Add indexes to frequently used fields for queries (e.g., dates).
If there are relationships between tables, use foreign keys with onDelete('cascade').

6. Project Structure Rules
All new features must be created as Filament Resources (ready-to-use CRUD).
Resources must have: Form schema + Table schema + Filter/Sort by at least date.
If there are calculations (e.g., Total per date), use Filament Table Aggregates.
With these rules, the AI ​​Agent will always:
Generate Laravel + Filament code according to standards.
Be consistent in database naming and structure.
Always create CRUD using Filament Resources.
Maintain security using Shield (RBAC).
# Dodoma Furniture CRM

A lightweight customer relationship management system for furniture and sofa shops in Dodoma.

## Technology
- PHP (procedural and simple helper functions)
- MySQLi with prepared statements
- MySQL / MariaDB
- Bootstrap 5 CDN and Chart.js CDN
- No Laravel, Composer, Node.js, paid APIs or external backend services

## Local XAMPP setup
1. Copy the `crm` folder into `C:\\xampp\\htdocs\\crm`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database.sql`.
4. Edit `config.php` with your local database settings (default XAMPP values are already set).
5. Visit `http://localhost/crm/`.
6. Sign in using **admin** / **admin123** and create staff accounts. Change the default password after first sign-in.

## InfinityFree setup
1. Create a MySQL database in the InfinityFree control panel.
2. Import `database.sql` into that database using phpMyAdmin.
3. Update `crm/config.php` with the exact MySQL hostname, database name, username and password shown in the hosting panel.
4. Add GitHub repository Actions secrets `FTP_USERNAME` and `FTP_PASSWORD`.
5. Confirm that the FTP target directory is the Maestroy website document root before running the manual workflow **Replace Maestroy website with Dodoma Furniture CRM**.
6. Run the workflow from the `dodoma-furniture-crm` branch. It replaces the files in the configured target directory.

The deployment workflow is manual-only and uses a clean deployment because this site is intended to replace the previous Maestroy FYP website. Do not run it until the FTP directory is verified.

## Customer segments
- VIP: lifetime purchases >= TZS 2,000,000
- Regular: lifetime purchases >= TZS 500,000
- New: below TZS 500,000 or no purchases yet
- Inactive: last purchase was more than 365 days ago (takes priority)

## Security
- Passwords use PHP password_hash/password_verify.
- Prepared MySQLi statements are used for user-entered data.
- CSRF tokens protect POST forms.
- Session IDs are regenerated after login.
- Customer deletion is blocked when sales or follow-up history exists, preserving business records.

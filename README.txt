SECURE CARE PORTAL - LOCAL SETUP
=================================

This is a starter academic project based on your proposal, with additional scholarship
and internship opportunity listings. Use dummy/sample patient information only.

1. Copy the folder "secure-care-portal" into:
   C:\xampp\htdocs\

2. Start Apache and MySQL from XAMPP Control Panel.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

4. Click Import, choose database/schema.sql from this project, then click Import/Go.
   This creates a NEW database named secure_care_portal.
   It does NOT delete your old scholarsync database.

5. Open config/config.php and confirm:
   DB_HOST = localhost
   DB_NAME = secure_care_portal
   DB_USER = root
   DB_PASS = '' (default XAMPP; change if you have set a MySQL password)

6. Configure APP_ENCRYPTION_KEY:
   Generate a 64-character hexadecimal key using PHP:
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   Copy the output into APP_ENCRYPTION_KEY in config/config.php.
   Keep this key private and do not change it after saving encrypted records,
   or those records cannot be decrypted.

7. Open:
   http://localhost/secure-care-portal/

8. Create a staff account from "Create account", then sign in.

CURRENT STARTER FEATURES
- Home page and responsive layout
- Patient symptom intake with server-side validation
- AES-256-GCM encryption for patient name and phone after key setup
- Password hashing and login
- CSRF token checks on POST forms
- Scholarship and internship listings
- Basic audit logging for signed-in actions

IMPORTANT LIMITATIONS
- This is a coursework starter, not a production medical system.
- Use dummy patient data only. It is not a diagnosis or emergency service.
- Do not deploy publicly or enter real patient information.
- Role labels exist in the database, but full role-based authorization,
  record viewing/editing, integrity verification, rate limiting, lockout,
  and session inactivity timeout still need to be implemented and tested.
- The encryption key is configured locally; production key management needs
  a secure environment secret or dedicated key-management service.
- The proposal described browser-side encryption; this starter currently uses
  PHP OpenSSL AES-256-GCM server-side encryption for the two identity fields.

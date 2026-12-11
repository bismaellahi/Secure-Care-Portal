<?php
// Update these values if your local MySQL setup uses a different username/password.
define('DB_HOST', 'localhost');
define('DB_NAME', 'secure_care_portal');
define('DB_USER', 'root');
define('DB_PASS', '');

// Generate a private 32-byte key for local coursework use before enabling encryption.
// Example: php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
define('APP_ENCRYPTION_KEY', 'REPLACE_WITH_64_HEX_CHARACTERS_BEFORE_USING_ENCRYPTION');
define('APP_NAME', 'Secure Care Portal');

<?php
// DB credentials.
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','library');

// ...existing code...

// SMTP settings for sending notification emails (replace with real credentials)
define('SMTP_HOST','smtp.gmail.com');        // SMTP server
define('SMTP_USER','yourgmail@gmail.com');  // SMTP username (your email)
define('SMTP_PASS','your_app_password_here'); // SMTP password (Gmail App Password)
define('SMTP_PORT',587);                    // SMTP port (587 for TLS)
define('SMTP_FROM','yourgmail@gmail.com');  // From address used in emails
define('SMTP_FROM_NAME','Library Admin');   // From name

// Establish database connection.
try
{
    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
    exit("Error: " . $e->getMessage());
}
?>
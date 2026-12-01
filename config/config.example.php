<?php
// Copy this file to config.php on your PHP host. Never commit config.php.
// Generate a password hash using: php -r "echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
return [
  'db' => ['host'=>'localhost','name'=>'mira_studio','user'=>'root','password'=>'','charset'=>'utf8mb4'],
  'mail' => ['from'=>'website@localhost','to'=>'you@localhost'],
  'admin' => ['username'=>'admin','password_hash'=>'$2y$10$.19T.AzgqN7VWjTJiviHlePMyLPXdIUUMD/bejCgSOggpaRSIFZ.S'],
  'allowed_origin' => 'https://localhost',
];

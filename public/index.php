<?php

use flight\Session;

require '../vendor/autoload.php';

Flight::path(__DIR__ . '/../app/controllers/');
Flight::path(__DIR__ . '/../app/helpers/');

//db
$config = include __DIR__ . '/../app/config/database.php';
Flight::register('db', PDO::class, ["{$config['driver']}:host={$config['host']};dbname={$config['database']}", $config['username'], $config['password']]);

//session
Flight::register('session', Session::class, [ [
    'save_path' => __DIR__ . '/../store/sessions/',    // Directory for session files
    'prefix' => 'ses_',                                // Prefix for session files
    'encryption_key' => 'A32ByteLongEncryptionKey!',   // Enable encryption (32 bytes recommended for AES-256-CBC)
    'auto_commit' => true,                             // Disable auto-commit for manual control
    'start_session' => true,                           // Start session automatically (default: true)
    'test_mode' => false,                              // Enable test mode for development
    'serialization' => 'json',                         // Serialization method: 'json' (default) or 'php' (legacy)
] ]);

// single page application
Flight::route('/', ['HomePage', 'index']);

// api routes
Flight::group('/api/users', function () {
    Flight::post('/register', ['Users', 'register']);
    Flight::post('/login', ['Users', 'login']);
    Flight::route('/logout', ['Users', 'logout']);
    Flight::route('GET /', ['Users', 'show']);
    Flight::put('/', ['Users', 'update']);
});

Flight::start();

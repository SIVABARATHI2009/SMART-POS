<?php

declare(strict_types=1);

const APP_NAME = 'FINCROP TECHNOLOGY – Smart Business OS';
const SESSION_TIMEOUT = 1800;

$env = [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('DB_NAME') ?: 'smart_pos',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'currency' => 'INR'
];

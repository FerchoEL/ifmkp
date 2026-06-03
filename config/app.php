<?php

return [
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'url' => env('APP_URL', 'http://127.0.0.1:8888'),
    'session_name' => env('SESSION_NAME', 'verif_session'),
    'session_save_path' => env('SESSION_SAVE_PATH', sys_get_temp_dir()),
];

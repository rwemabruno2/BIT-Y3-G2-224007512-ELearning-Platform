<?php
return [
    'db_host' => getenv('ELEARN_DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('ELEARN_DB_NAME') ?: 'e_learning',
    'db_user' => getenv('ELEARN_DB_USER') ?: 'root',
    'db_pass' => getenv('ELEARN_DB_PASS') !== false ? getenv('ELEARN_DB_PASS') : '',
];

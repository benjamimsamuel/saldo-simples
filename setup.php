<?php

// Nunca trocar a chave ou apagar dados em uma instalação existente.
if (!file_exists('.env')) {
    copy('.env.example', '.env');
}
$env = file_get_contents('.env');
if (preg_match('/^APP_KEY=[ \t]*\r?$/m', $env)) {
    $key = 'base64:'.base64_encode(random_bytes(32));
    file_put_contents('.env', preg_replace('/^APP_KEY=[ \t]*/m', 'APP_KEY='.$key, $env));
}
if (!file_exists('database/database.sqlite')) {
    touch('database/database.sqlite');
}

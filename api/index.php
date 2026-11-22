<?php

// Compiled Blade views are disposable and may be shared by warm requests.
$views = sys_get_temp_dir().'/questify/views';
if (!is_dir($views) && !mkdir($views, 0700, true) && !is_dir($views)) {
    throw new RuntimeException('Unable to initialize the Blade cache.');
}

$_ENV['VIEW_COMPILED_PATH'] = $_SERVER['VIEW_COMPILED_PATH'] = $views;
foreach (['APP_PACKAGES_CACHE' => 'packages.php', 'APP_SERVICES_CACHE' => 'services.php'] as $key => $file) {
    $_ENV[$key] = $_SERVER[$key] = dirname($views).'/'.$file;
}

require __DIR__.'/../public/index.php';

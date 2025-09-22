<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

// Проверяем хэш пароля
$password = 'admin123';
$hash = '$2y$13$4oO2G8qV6wX1yL9zR5tN.uJ7hK3mP5sR2wX8qV1tL6zN9pB3cM7y';

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";
echo "Verification: " . (password_verify($password, $hash) ? 'SUCCESS' : 'FAILED') . "\n";

// Генерируем новый хэш, если нужно
$newHash = password_hash($password, PASSWORD_DEFAULT);
echo "New hash: " . $newHash . "\n";
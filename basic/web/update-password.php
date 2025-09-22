<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config));

// Обновляем пароль администратора
$user = \app\models\User::findOne(['username' => 'admin']);
if ($user) {
    $user->password = 'admin123';
    if ($user->save()) {
        echo "Password updated successfully!\n";
        echo "New hash: " . $user->password_hash . "\n";
    } else {
        echo "Error: " . print_r($user->errors, true) . "\n";
    }
} else {
    echo "User 'admin' not found!\n";
}
<?php
namespace app\commands;

use yii\console\Controller;
use app\models\User;
use app\models\Group;

class UserController extends Controller
{
    public function actionCheckPassword($username, $password)
    {
        $user = User::findOne(['username' => $username]);
        if ($user) {
            echo "User found: " . $user->username . "\n";
            echo "Password verification: " . ($user->validatePassword($password) ? 'SUCCESS' : 'FAILED') . "\n";
            echo "Stored hash: " . $user->password_hash . "\n";
        } else {
            echo "User not found!\n";
        }
    }

    public function actionResetAdminPassword()
    {
        $user = User::findOne(['username' => 'admin']);
        if ($user) {
            $user->password = 'admin123';
            if ($user->save()) {
                echo "Password reset successfully!\n";
            } else {
                echo "Error: " . print_r($user->errors, true) . "\n";
            }
        } else {
            echo "Admin user not found!\n";
        }
    }
}
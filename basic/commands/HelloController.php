<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use app\models\User;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class HelloController extends Controller
{
    /**
     * This command echoes what you have entered as the message.
     * @param string $message the message to be echoed.
     * @return int Exit code
     */
    public function actionIndex($message = 'hello world')
    {
        echo $message . "\n";

        return ExitCode::OK;
    }

    public function actionRandomString()
    {
        echo \Yii::$app->security->generateRandomString("admin123");
    }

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

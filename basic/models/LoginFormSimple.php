<?php
namespace app\models;

use Yii;
use yii\base\Model;

class LoginFormSimple extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
        ];
    }

    public function login()
    {
        // Простая проверка для тестирования
        if ($this->username === 'admin' && $this->password === 'admin123') {
            $user = User::findOne(['username' => 'admin']);
            if ($user) {
                return Yii::$app->user->login($user, $this->rememberMe ? 3600*24*30 : 0);
            }
        }
        return false;
    }
}
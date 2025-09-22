<?php

namespace app\controllers;

use app\models\LoginForm;
use Yii;
use yii\web\Controller;
use app\models\User;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'index'],
                'rules' => [
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            Yii::debug('User is already logged in: ' . Yii::$app->user->id, 'auth');
            return $this->goHome();
        }

        $model = new LoginForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::debug('AJAX login attempt for user: ' . $model->username, 'auth');

            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            if (!$model->validate()) {
                Yii::debug('Validation failed: ' . print_r($model->errors, true), 'auth');
                return [
                    'success' => false,
                    'errors' => $model->getErrors(),
                    'message' => 'Ошибка валидации'
                ];
            }

            if ($model->login()) {
                Yii::debug('Login successful for user: ' . $model->username, 'auth');
                return [
                    'success' => true,
                    'message' => 'Успешный вход в систему',
                    'redirect' => Yii::$app->getHomeUrl()
                ];
            } else {
                Yii::debug('Login failed for user: ' . $model->username, 'auth');
                return [
                    'success' => false,
                    'errors' => $model->getErrors(),
                    'message' => 'Ошибка входа'
                ];
            }
        }

        Yii::debug('Regular login page load', 'auth');
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
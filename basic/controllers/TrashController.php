<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Trash;
use yii\web\Response;

class TrashController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            // Только администраторы могут управлять корзиной
                            return Yii::$app->user->identity->group_id == 1;
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $trashItems = Trash::getTrashItems();

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'content' => $this->renderAjax('index', [
                    'folders' => $trashItems['folders'],
                    'files' => $trashItems['files'],
                ])
            ];
        }

        return $this->render('index', [
            'folders' => $trashItems['folders'],
            'files' => $trashItems['files'],
        ]);
    }

    public function actionRestore()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $type = Yii::$app->request->post('type');
        $id = Yii::$app->request->post('id');

        if (Trash::restoreItem($type, $id)) {
            return ['success' => true, 'message' => 'Элемент восстановлен'];
        } else {
            return ['success' => false, 'message' => 'Ошибка при восстановлении'];
        }
    }

    public function actionPurge()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $type = Yii::$app->request->post('type');
        $id = Yii::$app->request->post('id');

        if (Trash::purgeItem($type, $id)) {
            return ['success' => true, 'message' => 'Элемент полностью удален'];
        } else {
            return ['success' => false, 'message' => 'Ошибка при удалении'];
        }
    }

    public function actionEmpty()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Trash::emptyTrash()) {
            return ['success' => true, 'message' => 'Корзина очищена'];
        } else {
            return ['success' => false, 'message' => 'Ошибка при очистке корзины'];
        }
    }
}
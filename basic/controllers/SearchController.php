<?php
namespace app\controllers;

use app\models\GroupFolderPermission;
use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\DocumentSearch;
use app\models\Folder;

class SearchController extends Controller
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
                    ],
                ],
            ],
        ];
    }


    public function actionIndex()
    {
        $searchModel = new DocumentSearch();

        // Загружаем параметры из GET запроса
        $searchModel->load(Yii::$app->request->get());

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (Yii::$app->request->isAjax || Yii::$app->request->get('ajax')) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            try {
                $content = $this->renderAjax('@app/views/search/_results', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                ]);

                return [
                    'success' => true,
                    'content' => $content,
                    'totalCount' => $dataProvider->getTotalCount()
                ];
            } catch (\Exception $e) {
                return [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $this->render('@app/views/search/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionGlobal()
    {
        $searchModel = new DocumentSearch();

        if (Yii::$app->request->isPost) {
            $searchModel->query = Yii::$app->request->post('query');

            if ($searchModel->validate(['query'])) {
                return $this->redirect(['index', 'DocumentSearch' => [
                    'query' => $searchModel->query
                ]]);
            }
        }

        return $this->redirect(['site/index']);
    }

    public function actionCheckFolderAccess($folder_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            // Используем собственный метод проверки доступа вместо вызова приватного метода другого контроллера
            $hasAccess = $this->checkFolderAccess($folder_id);

            return ['has_access' => $hasAccess];
        } catch (\Exception $e) {
            Yii::error('Error in checkFolderAccess: ' . $e->getMessage(), 'search');
            return ['has_access' => false, 'error' => $e->getMessage()];
        }
    }

    private function checkFolderAccess($folder_id, $permission = 'read')
    {
        $user = Yii::$app->user->identity;

        // Администраторы имеют полный доступ
        if ($user->group_id === 1) {
            return true;
        }

        // Проверяем права через группу пользователя
        $access = GroupFolderPermission::find()
            ->where(['group_id' => $user->group_id, 'folder_id' => $folder_id])
            ->one();

        // Если права не найдены, доступ запрещен
        if (!$access) {
            return false;
        }

        switch ($permission) {
            case 'read':
                return in_array($access->permission, ['read', 'write', 'full']);
            case 'write':
                return in_array($access->permission, ['write', 'full']);
            case 'full':
                return $access->permission === 'full';
            default:
                return false;
        }
    }
}
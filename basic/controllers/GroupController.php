<?php

namespace app\controllers;

use app\models\Group;
use app\models\GroupFolderPermission;
use app\models\Folder;
use app\models\GroupSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;
use yii\helpers\ArrayHelper;

class GroupController extends Controller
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
                            // Только администраторы могут управлять группами
                            return Yii::$app->user->identity->group_id == 1;
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-multiple' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new GroupSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'content' => $this->renderAjax('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                ])
            ];
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                ])
            ];
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Group();

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return [
                        'success' => true,
                        'message' => 'Группа успешно создана',
                        'id' => $model->id
                    ];
                } else {
                    return [
                        'success' => false,
                        'errors' => $model->errors,
                        'form' => $this->renderAjax('_form', [
                            'model' => $model,
                        ])
                    ];
                }
            }

            return [
                'form' => $this->renderAjax('_form', [
                    'model' => $model,
                ])
            ];
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Группа успешно создана.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return [
                        'success' => true,
                        'message' => 'Группа успешно обновлена'
                    ];
                } else {
                    return [
                        'success' => false,
                        'errors' => $model->errors,
                        'form' => $this->renderAjax('_form', [
                            'model' => $model,
                        ])
                    ];
                }
            }

            return [
                'form' => $this->renderAjax('_form', [
                    'model' => $model,
                ])
            ];
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Группа успешно обновлена.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Нельзя удалить стандартные группы
        if (in_array($model->id, [1, 2, 3])) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Нельзя удалить стандартную группу'
                ];
            }
            Yii::$app->session->setFlash('error', 'Нельзя удалить стандартную группу.');
            return $this->redirect(['index']);
        }

        // Проверяем, есть ли пользователи в этой группе
        if ($model->users) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Невозможно удалить группу, так как в ней есть пользователи.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Невозможно удалить группу, так как в ней есть пользователи.');
            return $this->redirect(['index']);
        }

        if ($model->delete()) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'Группа успешно удалена.'
                ];
            }
            Yii::$app->session->setFlash('success', 'Группа успешно удалена.');
        } else {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Ошибка при удалении группы.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Ошибка при удалении группы.');
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }

        return $this->redirect(['index']);
    }

    public function actionDeleteMultiple()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $ids = Yii::$app->request->post('ids', []);
        $successCount = 0;
        $errorMessages = [];

        foreach ($ids as $id) {
            try {
                $model = $this->findModel($id);

                // Нельзя удалить стандартные группы
                if (in_array($model->id, [1, 2, 3])) {
                    $errorMessages[] = "Нельзя удалить стандартную группу '{$model->name}'";
                    continue;
                }

                // Проверяем, есть ли пользователи в группе
                if ($model->users) {
                    $errorMessages[] = "В группе '{$model->name}' есть пользователи";
                    continue;
                }

                if ($model->delete()) {
                    $successCount++;
                } else {
                    $errorMessages[] = "Ошибка при удалении группы '{$model->name}'";
                }
            } catch (NotFoundHttpException $e) {
                $errorMessages[] = "Группа с ID {$id} не найдена";
            }
        }

        if ($successCount > 0) {
            return [
                'success' => true,
                'message' => "Удалено групп: {$successCount}",
                'deletedCount' => $successCount
            ];
        } else {
            return [
                'success' => false,
                'message' => implode(', ', $errorMessages)
            ];
        }
    }

    public function actionPermissions($id)
    {
        $group = $this->findModel($id);
        $folders = Folder::find()->all();
        $permissions = ArrayHelper::map(
            GroupFolderPermission::find()->where(['group_id' => $id])->all(),
            'folder_id',
            'permission'
        );

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if (Yii::$app->request->isPost) {
                $postPermissions = Yii::$app->request->post('permissions', []);
                $applyRecursive = Yii::$app->request->post('apply_recursive', false);

                // Удаляем старые права
                GroupFolderPermission::deleteAll(['group_id' => $id]);

                // Сохраняем новые права
                foreach ($postPermissions as $folderId => $permission) {
                    if (!empty($permission)) {
                        $perm = new GroupFolderPermission();
                        $perm->group_id = $id;
                        $perm->folder_id = $folderId;
                        $perm->permission = $permission;

                        if ($perm->save() && $applyRecursive) {
                            // Применяем права рекурсивно ко всем подпапкам
                            $folder = Folder::findOne($folderId);
                            if ($folder) {
                                $permissionData = [
                                    'group_id' => $id,
                                    'permission' => $permission
                                ];
                                $folder->applyPermissionsToChildren([$permissionData]);
                            }
                        }
                    }
                }

                return [
                    'success' => true,
                    'message' => 'Права доступа успешно сохранены'
                ];
            }

            return [
                'content' => $this->renderAjax('permissions', [
                    'group' => $group,
                    'folders' => $folders,
                    'permissions' => $permissions,
                ])
            ];
        }

        if (Yii::$app->request->isPost) {
            $postPermissions = Yii::$app->request->post('permissions', []);

            GroupFolderPermission::deleteAll(['group_id' => $id]);

            foreach ($postPermissions as $folderId => $permission) {
                if (!empty($permission)) {
                    $perm = new GroupFolderPermission();
                    $perm->group_id = $id;
                    $perm->folder_id = $folderId;
                    $perm->permission = $permission;
                    $perm->save();
                }
            }

            Yii::$app->session->setFlash('success', 'Права доступа успешно сохранены.');
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('permissions', [
            'group' => $group,
            'folders' => $folders,
            'permissions' => $permissions,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Group::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая группа не найдена.');
    }
}
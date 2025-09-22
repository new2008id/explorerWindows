<?php

namespace app\controllers;

use app\models\User;
use app\models\Group;

use app\models\UserSearch;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Только авторизованные пользователи
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new User();
        $model->scenario = User::SCENARIO_CREATE;
        $groups = ArrayHelper::map(Group::find()->all(), 'id', 'name');

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return ['success' => true, 'message' => 'Пользователь успешно создан'];
                } else {
                    return [
                        'success' => false,
                        'errors' => $model->errors,
                        'form' => $this->renderAjax('_form', [
                            'model' => $model,
                            'groups' => $groups
                        ])
                    ];
                }
            }

            // GET запрос - возвращаем форму
            return [
                'form' => $this->renderAjax('_form', [
                    'model' => $model,
                    'groups' => $groups
                ])
            ];
        }

        // Для не-AJAX запросов (на всякий случай)
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'groups' => $groups
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = User::SCENARIO_UPDATE;
        $groups = ArrayHelper::map(Group::find()->all(), 'id', 'name');

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($model->load(Yii::$app->request->post())) {
                if ($model->save()) {
                    return ['success' => true, 'message' => 'Пользователь успешно обновлен'];
                } else {
                    return [
                        'success' => false,
                        'errors' => $model->errors,
                        'form' => $this->renderAjax('_form', [
                            'model' => $model,
                            'groups' => $groups
                        ])
                    ];
                }
            }

            // GET запрос - возвращаем форму
            return [
                'form' => $this->renderAjax('_form', [
                    'model' => $model,
                    'groups' => $groups
                ])
            ];
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'groups' => $groups
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Нельзя удалить самого себя
        if ($model->id === Yii::$app->user->id) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Вы не можете удалить свой собственный аккаунт.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Вы не можете удалить свой собственный аккаунт.');
            return $this->redirect(['index']);
        }

        if ($model->delete()) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'Пользователь успешно удален.'
                ];
            }
            Yii::$app->session->setFlash('success', 'Пользователь успешно удален.');
        } else {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Ошибка при удалении пользователя.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Ошибка при удалении пользователя.');
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }

        return $this->redirect(['index']);
    }

    public function actionActivate($id)
    {
        $model = $this->findModel($id);
        $model->status = User::STATUS_ACTIVE;

        if ($model->save()) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'Пользователь активирован.'
                ];
            }
            Yii::$app->session->setFlash('success', 'Пользователь активирован.');
        } else {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Ошибка при активации пользователя.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Ошибка при активации пользователя.');
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }

        return $this->redirect(['index']);
    }

    public function actionDeactivate($id)
    {
        $model = $this->findModel($id);

        // Нельзя деактивировать самого себя
        if ($model->id === Yii::$app->user->id) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Вы не можете деактивировать свой собственный аккаунт.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Вы не можете деактивировать свой собственный аккаунт.');
            return $this->redirect(['index']);
        }

        $model->status = User::STATUS_DELETED;

        if ($model->save()) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'Пользователь деактивирован.'
                ];
            }
            Yii::$app->session->setFlash('success', 'Пользователь деактивирован.');
        } else {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => 'Ошибка при деактивации пользователя.'
                ];
            }
            Yii::$app->session->setFlash('error', 'Ошибка при деактивации пользователя.');
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемый пользователь не найден.');
    }

    public function actionRegisterAjax()
    {
        // Устанавливаем формат ответа как JSON
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return [
                'success' => false,
                'message' => 'Метод не поддерживается'
            ];
        }

        $model = new User();
        $model->scenario = User::SCENARIO_CREATE;

        // Получаем данные из POST запроса
        $postData = Yii::$app->request->post();

        try {
            // Заполняем модель данными
            $model->username = $postData['username'] ?? '';
            $model->email = $postData['email'] ?? '';
            $model->full_name = $postData['full_name'] ?? '';
            $model->status = User::STATUS_ACTIVE;

            // Устанавливаем пароль
            if (!empty($postData['password'])) {
                $model->setPassword($postData['password']);
                $model->generateAuthKey();
            } else {
                return [
                    'success' => false,
                    'message' => 'Пароль не может быть пустым'
                ];
            }

            // Определяем группу
            $isAdmin = isset($postData['is_admin']) && $postData['is_admin'] == 1;

            if ($isAdmin) {
                $model->group_id = 1; // Администраторы
            } else {
                // Для обычных пользователей используем группу по умолчанию
                $model->group_id = $postData['group_id'] ?? 2; // По умолчанию - пользователи
            }

            // Валидация и сохранение
            if ($model->validate()) {
                if ($model->save()) {
                    // Успешное создание пользователя
                    return [
                        'success' => true,
                        'message' => 'Пользователь успешно создан',
                        'user_id' => $model->id
                    ];
                } else {
                    Yii::error('Ошибка сохранения пользователя: ' . print_r($model->errors, true));
                    return [
                        'success' => false,
                        'message' => 'Ошибка при сохранении пользователя',
                        'errors' => $model->errors
                    ];
                }
            } else {
                // Возвращаем ошибки валидации
                return [
                    'success' => false,
                    'message' => 'Ошибки валидации',
                    'errors' => $model->errors
                ];
            }
        } catch (\Exception $e) {
            Yii::error('Ошибка создания пользователя: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Произошла ошибка при создании пользователя: ' . $e->getMessage()
            ];
        } catch (\Throwable $e) {
            Yii::error('Критическая ошибка создания пользователя: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Критическая ошибка при создании пользователя'
            ];
        }
    }

    public function actionCheckUsername()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $username = Yii::$app->request->post('username');
        $userId = Yii::$app->request->post('user_id', null); // для редактирования

        if (empty($username)) {
            return ['available' => false, 'message' => 'Имя пользователя не может быть пустым'];
        }

        $query = User::find()->where(['username' => $username]);

        // Исключаем текущего пользователя при редактировании
        if ($userId) {
            $query->andWhere(['!=', 'id', $userId]);
        }

        $exists = $query->exists();

        return [
            'available' => !$exists,
            'message' => $exists ? 'Имя пользователя уже занято' : 'Имя пользователя доступно'
        ];
    }

    public function actionCheckEmail()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $email = Yii::$app->request->post('email');
        $userId = Yii::$app->request->post('user_id', null); // для редактирования

        if (empty($email)) {
            return ['available' => false, 'message' => 'Email не может быть пустым'];
        }

        $query = User::find()->where(['email' => $email]);

        // Исключаем текущего пользователя при редактировании
        if ($userId) {
            $query->andWhere(['!=', 'id', $userId]);
        }

        $exists = $query->exists();

        return [
            'available' => !$exists,
            'message' => $exists ? 'Email уже используется' : 'Email доступен'
        ];
    }

    public function actionDeleteMultiple()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $ids = Yii::$app->request->post('ids', []);
        $currentUserId = Yii::$app->user->id;
        $successCount = 0;
        $errorMessages = [];

        if (empty($ids)) {
            return [
                'success' => false,
                'message' => 'Не выбраны пользователи для удаления'
            ];
        }

        foreach ($ids as $id) {
            try {
                $model = $this->findModel($id);

                // Нельзя удалить самого себя
                if ($model->id === $currentUserId) {
                    $errorMessages[] = "Вы не можете удалить свой собственный аккаунт (ID: {$id})";
                    continue;
                }

                if ($model->delete()) {
                    $successCount++;
                } else {
                    $errorMessages[] = "Ошибка при удалении пользователя {$model->username} (ID: {$id})";
                }
            } catch (NotFoundHttpException $e) {
                $errorMessages[] = "Пользователь с ID {$id} не найден";
            } catch (\Exception $e) {
                $errorMessages[] = "Ошибка при удалении пользователя с ID {$id}: " . $e->getMessage();
            }
        }

        if ($successCount > 0) {
            $message = "Успешно удалено пользователей: {$successCount}";
            if (!empty($errorMessages)) {
                $message .= ". Ошибки: " . implode(', ', $errorMessages);
            }

            return [
                'success' => true,
                'message' => $message,
                'deletedCount' => $successCount
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Не удалось удалить ни одного пользователя. ' . implode(', ', $errorMessages)
            ];
        }
    }
}
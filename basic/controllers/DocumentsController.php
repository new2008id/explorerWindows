<?php

namespace app\controllers;

use app\models\GroupFolderPermission;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Folder;
use app\models\File;

class DocumentsController extends Controller
{
    private $allowedVideoMimeTypes = [
        'video/mp4',
        'video/x-msvideo',
        'video/quicktime',
        'video/x-ms-wmv',
        'video/x-flv',
        'video/webm',
        'video/x-matroska'
    ];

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

    public function actionIndex($folder_id = null)
    {
        $currentFolder = $folder_id ? Folder::findOne($folder_id) : $this->getRootFolder();

        if (!$currentFolder) {
            throw new \yii\web\NotFoundHttpException('Папка не найдена');
        }

        if (!$this->checkFolderAccess($currentFolder->id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        $folders = Folder::find()
            ->where(['parent_id' => $currentFolder->id])
            ->andWhere(['deleted_at' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $files = File::find()
            ->where(['folder_id' => $currentFolder->id, 'deleted_at' => null])
            ->andWhere(['deleted_at' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();

        if (Yii::$app->request->isAjax) {
            // Для AJAX: возвращаем только HTML содержимого (без layout)
            Yii::$app->response->format = \yii\web\Response::FORMAT_HTML;
            return $this->renderPartial('_content', [  // Новый partial-view для содержимого
                'currentFolder' => $currentFolder,
                'folders' => $folders,
                'files' => $files,
                'breadcrumbs' => $this->getBreadcrumbs($currentFolder),
            ]);
        }

        return $this->render('@app/views/document/index', [
            'currentFolder' => $currentFolder,
            'folders' => $folders,
            'files' => $files,
            'breadcrumbs' => $this->getBreadcrumbs($currentFolder),
        ]);
    }

    private function getRootFolder()
    {
        // Ищем корневую папку (где parent_id IS NULL)
        $rootFolder = Folder::find()->where(['parent_id' => null])->one();

        // Если корневой папки нет, создаем ее
        if (!$rootFolder) {
            $rootFolder = new Folder();
            $rootFolder->name = 'Корневая папка';
            $rootFolder->parent_id = null;
            $rootFolder->path = '/';
            $rootFolder->created_at = time();
            $rootFolder->created_by = 1; // ID администратора

            if (!$rootFolder->save()) {
                throw new \Exception('Не удалось создать корневую папку');
            }

            // Назначаем права для стандартных групп
            $this->assignDefaultPermissions($rootFolder->id);
        }

        return $rootFolder;
    }

    private function assignDefaultPermissions($folderId)
    {
        $permissions = [
            ['group_id' => 1, 'permission' => 'full'],     // Администраторы
            ['group_id' => 2, 'permission' => 'read'],     // Пользователи
            ['group_id' => 5, 'permission' => 'read'],     // Все пользователи
            ['group_id' => 6, 'permission' => 'write'],    // Техническая группа редактирования
        ];

        foreach ($permissions as $permData) {
            $permission = new GroupFolderPermission();
            $permission->group_id = $permData['group_id'];
            $permission->folder_id = $folderId;
            $permission->permission = $permData['permission'];

            if (!$permission->save()) {
                Yii::error('Ошибка назначения прав по умолчанию: ' . print_r($permission->errors, true));
            }
        }
    }

    public function actionCreateFolder()
    {
        Yii::debug('Create folder action called', 'documents');

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            $parent_id = Yii::$app->request->post('parent_id');
            $name = Yii::$app->request->post('name');

            Yii::debug("Creating folder: parent_id=$parent_id, name=$name", 'documents');

            // Проверяем права доступа
            if (!$this->checkFolderAccess($parent_id, 'write')) {
                Yii::warning("Access denied for folder creation: parent_id=$parent_id", 'documents');
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }

            // Проверяем, существует ли уже папка с таким именем
            $existingFolder = Folder::find()
                ->where(['parent_id' => $parent_id, 'name' => $name])
                ->one();

            if ($existingFolder) {
                Yii::warning("Folder already exists: $name", 'documents');
                return ['success' => false, 'message' => 'Папка с таким именем уже существует'];
            }

            try {
                $folder = new Folder();
                $folder->name = $name;
                $folder->parent_id = $parent_id;
                $folder->path = $this->generatePath($parent_id, $name);
                $folder->created_at = time();
                $folder->created_by = Yii::$app->user->id;

                if ($folder->save()) {
                    // Автоматически наследуем права от родительской папки
                    $this->inheritPermissionsFromParent($folder->id, $parent_id);

                    Yii::info("Folder created successfully: id={$folder->id}, name=$name", 'documents');
                    return ['success' => true, 'id' => $folder->id, 'name' => $folder->name];
                } else {
                    Yii::error("Folder save failed: " . print_r($folder->errors, true), 'documents');
                    return ['success' => false, 'message' => 'Ошибка сохранения папки', 'errors' => $folder->errors];
                }
            } catch (\Exception $e) {
                Yii::error("Exception in create folder: " . $e->getMessage(), 'documents');
                return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
            }
        }

        Yii::warning('Non-AJAX request to create-folder', 'documents');
        return $this->redirect(['index']);
    }

    private function inheritPermissionsFromParent($newFolderId, $parentFolderId)
    {
        // Получаем права доступа родительской папки
        $parentPermissions = GroupFolderPermission::find()
            ->where(['folder_id' => $parentFolderId])
            ->all();

        foreach ($parentPermissions as $parentPermission) {
            // Проверяем, нет ли уже таких прав для новой папки
            $existingPermission = GroupFolderPermission::find()
                ->where([
                    'group_id' => $parentPermission->group_id,
                    'folder_id' => $newFolderId
                ])
                ->one();

            if (!$existingPermission) {
                // Создаем такие же права для новой папки
                $newPermission = new GroupFolderPermission();
                $newPermission->group_id = $parentPermission->group_id;
                $newPermission->folder_id = $newFolderId;
                $newPermission->permission = $parentPermission->permission;

                if (!$newPermission->save()) {
                    Yii::error("Ошибка наследования прав: " . print_r($newPermission->errors, true), 'documents');
                } else {
                    Yii::info("Наследованы права для папки {$newFolderId}: группа {$parentPermission->group_id}, права {$parentPermission->permission}", 'documents');
                }
            } else {
                Yii::info("Права уже существуют для папки {$newFolderId}, группы {$parentPermission->group_id}", 'documents');
            }
        }

        return true;
    }

    private function generatePath($parent_id, $name)
    {
        if ($parent_id == 1) { // Если это корневая папка
            return '/' . $name . '/';
        }

        $parent = Folder::findOne($parent_id);
        if ($parent) {
            return $parent->path . $name . '/';
        }

        return '/' . $name . '/';
    }

    public function actionRenameFolder()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            $folder_id = Yii::$app->request->post('folder_id');
            $new_name = Yii::$app->request->post('new_name');

            if (!$this->checkFolderAccess($folder_id, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }

            $folder = Folder::findOne($folder_id);
            if (!$folder) {
                return ['success' => false, 'message' => 'Папка не найдена'];
            }

            // Проверяем, существует ли уже папка с таким именем
            $existingFolder = Folder::find()
                ->where(['parent_id' => $folder->parent_id, 'name' => $new_name])
                ->andWhere(['!=', 'id', $folder_id])
                ->one();

            if ($existingFolder) {
                return ['success' => false, 'message' => 'Папка с таким именем уже существует'];
            }

            $folder->name = $new_name;
            $folder->path = $this->generatePath($folder->parent_id, $new_name);
            $folder->updated_at = time();
            $folder->updated_by = Yii::$app->user->id;

            if ($folder->save()) {
                return ['success' => true, 'name' => $folder->name];
            } else {
                return ['success' => false, 'errors' => $folder->errors];
            }
        }

        return $this->redirect(['index']);
    }

    public function actionDeleteFolder()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            $folder_id = Yii::$app->request->post('folder_id');

            if (!$this->checkFolderAccess($folder_id, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }

            $folder = Folder::findOne($folder_id);
            if (!$folder) {
                return ['success' => false, 'message' => 'Папка не найдена'];
            }

            // МЯГКОЕ УДАЛЕНИЕ - перемещаем в корзину
            $folder->original_path = $folder->path; // Сохраняем оригинальный путь
            $folder->path = '/trash/' . $folder->name . '_' . time() . '/';
            $folder->deleted_at = time();
            $folder->deleted_by = Yii::$app->user->id;

            if ($folder->save()) {
                return ['success' => true, 'message' => 'Папка перемещена в корзину'];
            } else {
                return ['success' => false, 'message' => 'Ошибка при перемещении в корзину', 'errors' => $folder->errors];
            }
        }

        return $this->redirect(['index']);
    }

    public function actionFolderProperties($id)
    {
        $folder = Folder::findOne($id);
        if (!$folder) {
            throw new \yii\web\NotFoundHttpException('Каталог не найден');
        }

        if (!$this->checkFolderAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        // Получаем статистику по каталогу
        $subfoldersCount = Folder::find()->where(['parent_id' => $id])->count();
        $filesCount = File::find()->where(['folder_id' => $id, 'deleted_at' => null])->count();
        $totalSize = File::find()
            ->where(['folder_id' => $id, 'deleted_at' => null])
            ->sum('size') ?? 0;

        return $this->renderAjax('@app/views/document/_folder_properties', [
            'folder' => $folder,
            'subfoldersCount' => $subfoldersCount,
            'filesCount' => $filesCount,
            'totalSize' => $totalSize,
        ]);
    }

    private function checkFolderAccess($folder_id, $permission = 'read')
    {
        $user = Yii::$app->user->identity;

        // Администраторы имеют полный доступ
        if ($user->group_id === 1) {
            return true;
        }

        // Проверяем права через группу пользователя
        $access = \app\models\GroupFolderPermission::find()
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

    private function getBreadcrumbs(Folder $folder)
    {
        $breadcrumbs = [];
        $current = $folder;

        while ($current) {
            $breadcrumbs[] = [
                'name' => $current->name,
                'id' => $current->id,
            ];
            $current = $current->parent;
        }

        return array_reverse($breadcrumbs);
    }

    public function actionGetFolderContent($folder_id = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            if ($folder_id === null) {
                $folder = $this->getRootFolder();
            } else {
                $folder = Folder::findOne($folder_id);
                if (!$folder) {
                    throw new \yii\web\NotFoundHttpException('Папка не найдена');
                }
            }

            // УБИРАЕМ лишнюю проверку - основная проверка делается в checkFolderAccess()
            // if ($folder->created_by != Yii::$app->user->id && empty($folder->sharedUsers)) {
            //     throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
            // }

            // ДОБАВЛЯЕМ проверку через групповые права
            if (!$this->checkFolderAccess($folder->id)) {
                throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
            }

            // Получаем содержимое папки
            $folders = Folder::find()
                ->where(['parent_id' => $folder->id])
                ->andWhere(['deleted_at' => null])
                ->orderBy(['name' => SORT_ASC])
                ->all();

            $files = File::find()
                ->where(['folder_id' => $folder->id, 'deleted_at' => null])
                ->andWhere(['deleted_at' => null])
                ->orderBy(['name' => SORT_ASC])
                ->all();

            // Формируем хлебные крошки
            $breadcrumbs = $this->getBreadcrumbs($folder);

            // Подготавливаем данные для ответа
            $response = [
                'success' => true,
                'folders' => array_map(function ($f) {
                    return [
                        'id' => $f->id,
                        'name' => $f->name,
                        'created_at' => $f->created_at,
                        'created_by' => $f->createdBy->username ?? 'Система'
                    ];
                }, $folders),
                'files' => array_map(function ($f) {
                    return [
                        'id' => $f->id,
                        'name' => $f->name,
                        'extension' => $f->extension,
                        'formatted_size' => $f->getFormattedSize(),
                        'created_at' => $f->created_at,
                        'created_by' => $f->createdBy->username ?? 'Неизвестно'
                    ];
                }, $files),
                'breadcrumbs' => $breadcrumbs
            ];

            return $response;

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function actionCopy()
    {
        $itemId = Yii::$app->request->post('item_id');
        $itemType = Yii::$app->request->post('item_type'); // 'folder' или 'file'

        // Проверяем права доступа на чтение
        if ($itemType === 'folder') {
            if (!$this->checkFolderAccess($itemId, 'read')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }
            $item = Folder::findOne($itemId);
        } else {
            $file = File::findOne($itemId);
            if (!$file || !$this->checkFolderAccess($file->folder_id, 'read')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }
            $item = $file;
        }

        if (!$item) {
            return ['success' => false, 'message' => 'Элемент не найден'];
        }

        // Сохраняем в сессии данные о копировании
        Yii::$app->session->set('clipboard', [
            'operation' => 'copy',
            'item_id' => $itemId,
            'item_type' => $itemType,
            'item_name' => $item->name,
            'source_folder_id' => $itemType === 'folder' ? $item->parent_id : $item->folder_id,
            'timestamp' => time()
        ]);

        return [
            'success' => true,
            'message' => 'Элемент скопирован в буфер',
            'item_name' => $item->name,
            'item_type' => $itemType
        ];
    }


    public function actionCut()
    {
        $itemId = Yii::$app->request->post('item_id');
        $itemType = Yii::$app->request->post('item_type'); // 'folder' или 'file'

        // Проверяем права доступа на запись
        if ($itemType === 'folder') {
            if (!$this->checkFolderAccess($itemId, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }
            $item = Folder::findOne($itemId);
        } else {
            $file = File::findOne($itemId);
            if (!$file || !$this->checkFolderAccess($file->folder_id, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }
            $item = $file;
        }

        if (!$item) {
            return ['success' => false, 'message' => 'Элемент не найден'];
        }

        // Сохраняем в сессии данные о вырезании
        Yii::$app->session->set('clipboard', [
            'operation' => 'cut',
            'item_id' => $itemId,
            'item_type' => $itemType,
            'item_name' => $item->name,
            'source_folder_id' => $itemType === 'folder' ? $item->parent_id : $item->folder_id,
            'timestamp' => time()
        ]);

        return [
            'success' => true,
            'message' => 'Элемент вырезан в буфер',
            'item_name' => $item->name,
            'item_type' => $itemType
        ];
    }

    public function actionPaste()
    {
        $targetFolderId = Yii::$app->request->post('target_folder_id');

        // Получаем данные из буфера обмена
        $clipboard = Yii::$app->session->get('clipboard');

        if (!$clipboard) {
            return ['success' => false, 'message' => 'Буфер обмена пуст'];
        }

        // Проверяем права доступа на целевую папку
        if (!$this->checkFolderAccess($targetFolderId, 'write')) {
            return ['success' => false, 'message' => 'Доступ к целевой папке запрещен'];
        }

        // Проверяем, не пытаемся ли вставить в ту же папку (для cut)
        if ($clipboard['operation'] === 'cut' &&
            $clipboard['source_folder_id'] == $targetFolderId) {
            return ['success' => false, 'message' => 'Элемент уже находится в этой папке'];
        }

        // Проверяем, не пытаемся ли вставить папку в саму себя или ее подпапку
        if ($clipboard['item_type'] === 'folder') {
            if ($this->isFolderInsideItself($clipboard['item_id'], $targetFolderId)) {
                return ['success' => false, 'message' => 'Невозможно вставить папку в саму себя'];
            }
        }

        $result = false;

        try {
            if ($clipboard['item_type'] === 'folder') {
                $result = $this->pasteFolder($clipboard, $targetFolderId);
            } else {
                $result = $this->pasteFile($clipboard, $targetFolderId);
            }

            if ($result) {
                // Если операция cut - удаляем исходный элемент
                if ($clipboard['operation'] === 'cut') {
                    $this->deleteSourceItem($clipboard);
                }

                // Очищаем буфер обмена после успешной вставки
                Yii::$app->session->remove('clipboard');

                return [
                    'success' => true,
                    'message' => 'Элемент успешно вставлен',
                    'need_refresh' => true // Флаг для обновления содержимого
                ];
            } else {
                return ['success' => false, 'message' => 'Ошибка при вставке элемента'];
            }

        } catch (\Exception $e) {
            Yii::error("Paste error: " . $e->getMessage(), 'documents');
            return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
        }
    }

    public function actionClearClipboard()
    {
        Yii::$app->session->remove('clipboard');
        return ['success' => true, 'message' => 'Буфер обмена очищен'];
    }

    public function actionRefreshContent($folder_id = null)
    {
        $currentFolder = $folder_id ? Folder::findOne($folder_id) : $this->getRootFolder();

        if (!$currentFolder) {
            return ['success' => false, 'message' => 'Папка не найдена'];
        }

        if (!$this->checkFolderAccess($currentFolder->id)) {
            return ['success' => false, 'message' => 'Доступ запрещен'];
        }

        $folders = Folder::find()
            ->where(['parent_id' => $currentFolder->id])
            ->andWhere(['deleted_at' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $files = File::find()
            ->where(['folder_id' => $currentFolder->id, 'deleted_at' => null])
            ->andWhere(['deleted_at' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();

        $content = $this->renderPartial('_content', [
            'currentFolder' => $currentFolder,
            'folders' => $folders,
            'files' => $files,
            'breadcrumbs' => $this->getBreadcrumbs($currentFolder),
        ]);

        return [
            'success' => true,
            'content' => $content,
            'folder_id' => $currentFolder->id,
            'folder_name' => $currentFolder->name
        ];
    }

    private function pasteFolder($clipboard, $targetFolderId)
    {
        $folder = Folder::findOne($clipboard['item_id']);
        if (!$folder) {
            throw new \Exception('Папка не найдена');
        }

        // Проверяем, существует ли уже папка с таким именем в целевой папке
        $existingFolder = Folder::find()
            ->where(['parent_id' => $targetFolderId, 'name' => $folder->name])
            ->one();

        if ($existingFolder) {
            // Генерируем уникальное имя
            $counter = 1;
            $newName = $folder->name . " ($counter)";

            while (Folder::find()
                ->where(['parent_id' => $targetFolderId, 'name' => $newName])
                ->exists()) {
                $counter++;
                $newName = $folder->name . " ($counter)";
            }

            $folder->name = $newName;
        }

        // Для операции copy создаем новую папку
        if ($clipboard['operation'] === 'copy') {
            $newFolder = new Folder();
            $newFolder->attributes = $folder->attributes;
            $newFolder->id = null;
            $newFolder->parent_id = $targetFolderId;
            $newFolder->path = $this->generatePath($targetFolderId, $folder->name);
            $newFolder->created_at = time();
            $newFolder->created_by = Yii::$app->user->id;

            if ($newFolder->save()) {
                // Рекурсивно копируем содержимое папки
                $this->copyFolderContent($folder->id, $newFolder->id);
                return true;
            }

            return false;
        } else {
            // Для операции cut просто перемещаем папку
            $folder->parent_id = $targetFolderId;
            $folder->path = $this->generatePath($targetFolderId, $folder->name);
            $folder->updated_at = time();
            $folder->updated_by = Yii::$app->user->id;

            return $folder->save();
        }
    }

    /**
     * Вставка файла
     */
    private function pasteFile($clipboard, $targetFolderId)
    {
        $file = File::findOne($clipboard['item_id']);
        if (!$file) {
            throw new \Exception('Файл не найден');
        }

        // Проверяем, существует ли уже файл с таким именем в целевой папке
        $existingFile = File::find()
            ->where(['folder_id' => $targetFolderId, 'name' => $file->name])
            ->one();

        if ($existingFile) {
            // Генерируем уникальное имя
            $counter = 1;
            $nameWithoutExt = pathinfo($file->name, PATHINFO_FILENAME);
            $extension = pathinfo($file->name, PATHINFO_EXTENSION);
            $newName = $nameWithoutExt . " ($counter)" . ($extension ? ".$extension" : '');

            while (File::find()
                ->where(['folder_id' => $targetFolderId, 'name' => $newName])
                ->exists()) {
                $counter++;
                $newName = $nameWithoutExt . " ($counter)" . ($extension ? ".$extension" : '');
            }

            $file->name = $newName;
        }

        if ($clipboard['operation'] === 'copy') {
            $newFile = new File();
            $newFile->attributes = $file->attributes;
            $newFile->id = null;
            $newFile->folder_id = $targetFolderId;
            $newFile->created_at = time();
            $newFile->created_by = Yii::$app->user->id;

            if ($file->file_name) {
                $sourcePath = Yii::getAlias('@webroot/uploads/') . $file->file_name;
                $newFileName = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
                $targetPath = Yii::getAlias('@webroot/uploads/') . $newFileName;

                if (file_exists($sourcePath)) {
                    if (copy($sourcePath, $targetPath)) {
                        $newFile->file_name = $newFileName;
                    } else {
                        throw new \Exception('Не удалось скопировать физический файл');
                    }
                }
            }

            return $newFile->save();
        } else {
            // Для операции cut просто перемещаем файл
            $file->folder_id = $targetFolderId;
            $file->updated_at = time();
            $file->updated_by = Yii::$app->user->id;

            return $file->save();
        }
    }

    /**
     * Рекурсивное копирование содержимого папки
     */
    private function copyFolderContent($sourceFolderId, $targetFolderId)
    {
        // Копируем подпапки
        $subfolders = Folder::find()->where(['parent_id' => $sourceFolderId])->all();
        foreach ($subfolders as $subfolder) {
            $newSubfolder = new Folder();
            $newSubfolder->attributes = $subfolder->attributes;
            $newSubfolder->id = null;
            $newSubfolder->parent_id = $targetFolderId;
            $newSubfolder->path = $this->generatePath($targetFolderId, $subfolder->name);
            $newSubfolder->created_at = time();
            $newSubfolder->created_by = Yii::$app->user->id;

            if ($newSubfolder->save()) {
                $this->copyFolderContent($subfolder->id, $newSubfolder->id);
            }
        }

        // Копируем файлы
        $files = File::find()
            ->where(['folder_id' => $sourceFolderId])
            ->andWhere(['deleted_at' => null])
            ->all();
        foreach ($files as $file) {
            $newFile = new File();
            $newFile->attributes = $file->attributes;
            $newFile->id = null;
            $newFile->folder_id = $targetFolderId;
            $newFile->created_at = time();
            $newFile->created_by = Yii::$app->user->id;

            $newFile->save();
        }
    }

    /**
     * Удаление исходного элемента после cut
     */
    private function deleteSourceItem($clipboard)
    {
        if ($clipboard['item_type'] === 'folder') {
            $folder = Folder::findOne($clipboard['item_id']);
            if ($folder) {
                $folder->delete();
            }
        } else {
            $file = File::findOne($clipboard['item_id']);
            if ($file) {
                $file->delete();
            }
        }
    }

    /**
     * Проверка, не пытаемся ли вставить папку в саму себя или ее подпапку
     */
    private function isFolderInsideItself($sourceFolderId, $targetFolderId)
    {
        // Если целевая папка является подпапкой исходной папки
        $targetFolder = Folder::findOne($targetFolderId);
        if (!$targetFolder) {
            return false;
        }

        // Проверяем весь путь целевой папки
        $pathParts = explode('/', trim($targetFolder->path, '/'));
        foreach ($pathParts as $part) {
            if ($part == $sourceFolderId) {
                return true;
            }
        }

        return false;
    }

    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            // Для всех AJAX действий устанавливаем формат ответа JSON
            if (Yii::$app->request->isAjax && !in_array($action->id, ['index', 'folder-properties'])) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            }
            return true;
        }
        return false;
    }

    public function actionGetClipboardInfo()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $clipboard = Yii::$app->session->get('clipboard');

        if ($clipboard) {
            return [
                'success' => true,
                'has_content' => true,
                'operation' => $clipboard['operation'],
                'item_id' => $clipboard['item_id'],
                'item_type' => $clipboard['item_type'],
                'item_name' => $clipboard['item_name']
            ];
        } else {
            return [
                'success' => true,
                'has_content' => false
            ];
        }
    }

    // Добавьте этот метод в класс DocumentsController

    public function actionUpload()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Метод не разрешен'];
        }

        $folder_id = Yii::$app->request->post('folder_id');
        $uploadedFiles = \yii\web\UploadedFile::getInstancesByName('files');

        // Проверяем права доступа на запись в целевую папку
        if (!$this->checkFolderAccess($folder_id, 'write')) {
            return ['success' => false, 'message' => 'Доступ к папке запрещен'];
        }

        $targetFolder = Folder::findOne($folder_id);
        if (!$targetFolder) {
            return ['success' => false, 'message' => 'Целевая папка не найдена'];
        }

        $savedFiles = [];
        $errors = [];

        // Создаем директорию для загрузок, если её нет
        $baseUploadPath = Yii::getAlias('@webroot/uploads');
        if (!file_exists($baseUploadPath)) {
            mkdir($baseUploadPath, 0775, true);
        }

        foreach ($uploadedFiles as $file) {
            // ВАЛИДАЦИЯ: Проверяем расширение
            $allowedExtensions = ['txt', 'docx', 'xlsx', 'pdf', 'jpg', 'png', 'mp4', 'mp3', 'rar', 'zip']; // Добавьте нужные
            if (!in_array(strtolower($file->extension), $allowedExtensions)) {
                $errors[] = "Файл '{$file->name}': недопустимый тип файла.";
                continue;
            }

            // Генерируем уникальное имя файла для хранения на сервере
            $fileHashName = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
            $fileSavePath = $baseUploadPath . '/' . $fileHashName;

            if ($file->saveAs($fileSavePath)) {
                // Сохраняем информацию о файле в БД
                $newFile = new File();
                $newFile->name = $file->name; // Оригинальное имя
                $newFile->folder_id = $folder_id;
                $newFile->size = $file->size;
                $newFile->extension = $file->extension;
                $newFile->mime_type = $file->type;
                $newFile->created_at = time();
                $newFile->created_by = Yii::$app->user->id;

                $newFile->file_name = $fileHashName;

                if ($newFile->save()) {
                    $savedFiles[] = [
                        'id' => $newFile->id,
                        'name' => $newFile->name,
                        'size' => $newFile->size,
                        'extension' => $newFile->extension
                    ];
                } else {
                    // Если не удалось сохранить запись в БД, удаляем физический файл
                    unlink($fileSavePath);
                    $errors[] = "Не удалось сохранить информацию о файле '{$file->name}' в БД: " . implode(', ', $newFile->getFirstErrors());
                }
            } else {
                $errors[] = "Не удалось загрузить файл '{$file->name}'.";
            }
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Некоторые файлы не были загружены.',
                'errors' => $errors,
                'saved_files' => $savedFiles // Возможно, некоторые файлы загрузились
            ];
        }

        return [
            'success' => true,
            'message' => 'Файлы успешно загружены.',
            'files' => $savedFiles
        ];
    }

//    ====================================

    public function actionRenameFile()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            $file_id = Yii::$app->request->post('file_id');
            $new_name = Yii::$app->request->post('new_name');

            $file = File::findOne($file_id);
            if (!$file) {
                return ['success' => false, 'message' => 'Файл не найден'];
            }

            // Проверяем права доступа к папке, где находится файл
            if (!$this->checkFolderAccess($file->folder_id, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }

            // Проверяем расширение файла
            $extension = pathinfo($new_name, PATHINFO_EXTENSION);
            $original_extension = pathinfo($file->name, PATHINFO_EXTENSION);

            // Если расширение изменилось, проверяем допустимость
            if ($extension !== $original_extension) {
                $allowedExtensions = ['txt', 'docx', 'xlsx', 'pdf', 'jpg', 'png'];
                if (!in_array(strtolower($extension), $allowedExtensions)) {
                    return ['success' => false, 'message' => 'Недопустимое расширение файла'];
                }
            }

            // Проверяем, существует ли уже файл с таким именем в папке
            $existingFile = File::find()
                ->where(['folder_id' => $file->folder_id, 'name' => $new_name])
                ->andWhere(['!=', 'id', $file_id])
                ->one();

            if ($existingFile) {
                return ['success' => false, 'message' => 'Файл с таким именем уже существует'];
            }

            $file->name = $new_name;
            $file->extension = $extension ?: $file->extension;
            $file->updated_at = time();
            $file->updated_by = Yii::$app->user->id;

            if ($file->save()) {
                return ['success' => true, 'name' => $file->name];
            } else {
                return ['success' => false, 'message' => 'Ошибка сохранения', 'errors' => $file->errors];
            }
        }

        return $this->redirect(['index']);
    }

    public function actionDeleteFile()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

            $file_id = Yii::$app->request->post('file_id');

            $file = File::findOne($file_id);
            if (!$file) {
                return ['success' => false, 'message' => 'Файл не найдена'];
            }

            // Проверяем права доступа на запись
            if (!$this->checkFolderAccess($file->folder_id, 'write')) {
                return ['success' => false, 'message' => 'Доступ запрещен'];
            }

            // МЯГКОЕ УДАЛЕНИЕ - перемещаем в корзину
            $file->deleted_at = time();
            $file->deleted_by = Yii::$app->user->id;

            if ($file->save()) {
                return ['success' => true, 'message' => 'Файл перемещен в корзину'];
            } else {
                return ['success' => false, 'message' => 'Ошибка при перемещении в корзину', 'errors' => $file->errors];
            }
        }

        return $this->redirect(['index']);
    }

    private function deletePhysicalFile($file)
    {
        try {
            $filePath = Yii::getAlias('@webroot/uploads/') . $file->file_hash; // или другой атрибут с путем
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        } catch (\Exception $e) {
            Yii::error("Error deleting physical file: " . $e->getMessage(), 'documents');
        }
    }

//    ===================================== Grok

    private function checkFileAccess($file_id, $permission = 'read')
    {
        $file = File::findOne($file_id);
        if (!$file) {
            return false;
        }
        return $this->checkFolderAccess($file->folder_id, $permission);
    }

    public function actionFileProperties($id)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        return $this->renderAjax('@app/views/document/_file_properties', [
            'file' => $file,
        ]);
    }

    public function actionDownloadFile($id)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        // Получаем путь к физическому файлу
        $filePath = Yii::getAlias('@webroot/uploads/') . $file->file_name;

        if (!file_exists($filePath)) {
            throw new \yii\web\NotFoundHttpException('Файл не найден на сервере');
        }

        // Отправляем файл для скачивания
        return Yii::$app->response->sendFile($filePath, $file->name, [
            'mimeType' => $file->mime_type ?: 'application/octet-stream',
            'inline' => false // Принудительно скачивать, а не открывать в браузере
        ]);
    }

    public function actionViewImage($id)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        // Проверяем права доступа
        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        // Проверяем, что файл является изображением
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp'];
        if (!in_array(strtolower($file->extension), $imageExtensions)) {
            throw new \yii\web\ForbiddenHttpException('Файл не является изображением');
        }

        // Получаем путь к физическому файлу
        $filePath = Yii::getAlias('@webroot/uploads/') . $file->file_name;

        if (!file_exists($filePath)) {
            throw new \yii\web\NotFoundHttpException('Файл изображения не найден на сервере');
        }

        // Определяем MIME-тип
        $mimeType = $file->mime_type ?: 'image/jpeg'; // По умолчанию, если не указан
        // Можно определить точнее по расширению, если нужно
        // $mimeType = 'image/' . strtolower($file->extension);

        // Отправляем файл для отображения в браузере
        return Yii::$app->response->sendFile($filePath, $file->name, [
            'mimeType' => $mimeType,
            'inline' => true // Важно! Заставляем браузер показывать, а не скачивать файл
        ]);
    }


    public function actionGetFileInfo($id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $file = File::findOne($id);
        if (!$file) {
            return ['success' => false, 'message' => 'Файл не найден'];
        }

        if (!$this->checkFileAccess($id)) {
            return ['success' => false, 'message' => 'Доступ запрещен'];
        }

        return [
            'success' => true,
            'file_name' => $file->file_name, // настоящее имя файла на сервере
            'original_name' => $file->name   // оригинальное имя
        ];
    }


    // Добавить в класс DocumentsController
    public function actionViewVideo($id)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        $filePath = Yii::getAlias('@webroot/uploads/') . $file->file_name;

        if (!file_exists($filePath)) {
            throw new \yii\web\NotFoundHttpException('Видеофайл не найден на сервере');
        }

        // Определяем MIME-тип файла
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filePath);
        finfo_close($finfo);

        // Проверяем, что это видеофайл
        if (strpos($mimeType, 'video/') !== 0) {
            throw new \yii\web\ForbiddenHttpException('Файл не является видео');
        }

        // Отправляем файл
        return Yii::$app->response->sendFile($filePath, $file->name, [
            'mimeType' => $mimeType,
            'inline' => true,
            'fileSize' => $file->size
        ]);
    }

    public function actionGetVideoPlayer($id, $video_url)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        return $this->renderAjax('@app/views/document/_video_player', [
            'file' => $file,
            'videoUrl' => $video_url
        ]);
    }

    public function actionViewAudio($id)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        $filePath = Yii::getAlias('@webroot/uploads/') . $file->file_name;

        if (!file_exists($filePath)) {
            throw new \yii\web\NotFoundHttpException('Аудиофайл не найден на сервере');
        }

        // Определяем MIME-тип файла
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filePath);
        finfo_close($finfo);

        // Проверяем, что это аудиофайл
        if (strpos($mimeType, 'audio/') !== 0) {
            throw new \yii\web\ForbiddenHttpException('Файл не является аудио');
        }

        // Отправляем файл
        return Yii::$app->response->sendFile($filePath, $file->name, [
            'mimeType' => $mimeType,
            'inline' => true,
            'fileSize' => $file->size
        ]);
    }

    public function actionGetAudioPlayer($id, $audio_url)
    {
        $file = File::findOne($id);
        if (!$file) {
            throw new \yii\web\NotFoundHttpException('Файл не найден');
        }

        if (!$this->checkFileAccess($id)) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        return $this->renderAjax('@app/views/document/_audio_player', [
            'file' => $file,
            'audioUrl' => $audio_url
        ]);
    }



}
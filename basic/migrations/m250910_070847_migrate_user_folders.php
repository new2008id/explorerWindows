<?php

use app\models\Folder;
use app\models\GroupFolderPermission;
use app\models\User;
use yii\db\Migration;

class m250910_070847_migrate_user_folders extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $users = User::find()->all();

        foreach ($users as $user) {
            if (!$user->personal_folder_id && $user->group_id != 1) {
                // Создаем папку для пользователя
                $rootFolder = Folder::find()->where(['parent_id' => null])->one();

                if ($rootFolder) {
                    $folderName = $user->username;
                    $counter = 1;

                    // Проверяем уникальность имени
                    while (Folder::find()
                        ->where(['parent_id' => $rootFolder->id, 'name' => $folderName])
                        ->exists()) {
                        $folderName = $user->username . "_$counter";
                        $counter++;
                    }

                    $personalFolder = new Folder();
                    $personalFolder->name = $folderName;
                    $personalFolder->parent_id = $rootFolder->id;
                    $personalFolder->path = $rootFolder->path . $folderName . '/';
                    $personalFolder->created_at = time();
                    $personalFolder->created_by = 1; // Администратор

                    if ($personalFolder->save()) {
                        echo "Создана папка для пользователя {$user->username}: {$personalFolder->name}\n";

                        // Проверяем, нет ли уже таких прав
                        $existingPermission = GroupFolderPermission::find()
                            ->where([
                                'group_id' => $user->group_id,
                                'folder_id' => $personalFolder->id
                            ])
                            ->one();

                        if (!$existingPermission) {
                            // Назначаем права только если их еще нет
                            $permission = new GroupFolderPermission();
                            $permission->group_id = $user->group_id;
                            $permission->folder_id = $personalFolder->id;
                            $permission->permission = GroupFolderPermission::PERMISSION_FULL;

                            if ($permission->save()) {
                                echo "Назначены права для группы {$user->group_id} на папку {$personalFolder->id}\n";
                            } else {
                                echo "Ошибка назначения прав: " . print_r($permission->errors, true) . "\n";
                            }
                        } else {
                            echo "Права уже существуют для группы {$user->group_id} на папку {$personalFolder->id}\n";
                        }

                        // Сохраняем ID папки
                        $user->personal_folder_id = $personalFolder->id;
                        if ($user->save(false, ['personal_folder_id'])) {
                            echo "Сохранен ID папки для пользователя {$user->username}\n";
                        } else {
                            echo "Ошибка сохранения ID папки: " . print_r($user->errors, true) . "\n";
                        }
                    } else {
                        echo "Ошибка создания папки для пользователя {$user->username}: " . print_r($personalFolder->errors, true) . "\n";
                    }
                }
            } else {
                echo "Пользователь {$user->username} уже имеет папку или является администратором\n";
            }
        }

        echo "Миграция завершена.\n";
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "Миграция не может быть отменена.\n";
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250910_070847_migrate_user_folders cannot be reverted.\n";

        return false;
    }
    */
}

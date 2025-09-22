<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property int|null $parent_id
 * @property string $path
 * @property int $created_at
 * @property int $created_by
 * @property int|null $updated_at
 * @property int|null $updated_by
 *
 * @property User $createdBy
 * @property User $updatedBy
 * @property Folder $parent
 * @property Folder[] $children
 * @property File[] $files
 */
class Folder extends ActiveRecord
{
    public static function tableName()
    {
        return 'folder';
    }

    public function rules()
    {
        return [
            [['name', 'path', 'created_at', 'created_by'], 'required'],
            [['parent_id', 'created_at', 'created_by', 'updated_at', 'updated_by'], 'integer'],
            [['path'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Folder::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'parent_id' => 'Родительская папка',
            'path' => 'Путь',
            'created_at' => 'Дата создания',
            'created_by' => 'Создатель',
            'updated_at' => 'Дата обновления',
            'updated_by' => 'Редактор',
        ];
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function getFolders()
    {
        return $this->hasMany(Folder::class, ['parent_id' => 'id']);
    }

    public function getParent()
    {
        return $this->hasOne(Folder::class, ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(Folder::class, ['parent_id' => 'id']);
    }

    public function getFiles()
    {
        return $this->hasMany(File::class, ['folder_id' => 'id']);
    }

    public function getBreadcrumbs()
    {
        $breadcrumbs = [];
        $current = $this;

        while ($current) {
            $breadcrumbs[] = [
                'id' => $current->id,
                'name' => $current->name
            ];
            $current = $current->parent;
        }

        return array_reverse($breadcrumbs);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            // Если это новая папка, наследуем права от родителя
            $this->inheritPermissionsFromParent();
        }
    }

    public function inheritPermissionsFromParent()
    {
        if ($this->parent_id) {
            $parentPermissions = GroupFolderPermission::find()
                ->where(['folder_id' => $this->parent_id])
                ->all();

            foreach ($parentPermissions as $parentPermission) {
                $existingPermission = GroupFolderPermission::find()
                    ->where([
                        'group_id' => $parentPermission->group_id,
                        'folder_id' => $this->id
                    ])
                    ->one();

                if (!$existingPermission) {
                    $newPermission = new GroupFolderPermission();
                    $newPermission->group_id = $parentPermission->group_id;
                    $newPermission->folder_id = $this->id;
                    $newPermission->permission = $parentPermission->permission;

                    if (!$newPermission->save()) {
                        Yii::error("Ошибка наследования прав для папки {$this->id}: " . print_r($newPermission->errors, true));
                    }
                }
            }
        }
    }

    public function applyPermissionsToChildren($permissions)
    {
        foreach ($this->children as $childFolder) {
            foreach ($permissions as $permissionData) {
                $existingPermission = GroupFolderPermission::find()
                    ->where([
                        'group_id' => $permissionData['group_id'],
                        'folder_id' => $childFolder->id
                    ])
                    ->one();

                if (!$existingPermission) {
                    $newPermission = new GroupFolderPermission();
                    $newPermission->group_id = $permissionData['group_id'];
                    $newPermission->folder_id = $childFolder->id;
                    $newPermission->permission = $permissionData['permission'];
                    $newPermission->save();
                }
            }

            // Рекурсивно применяем к дочерним папкам
            $childFolder->applyPermissionsToChildren($permissions);
        }
    }

}
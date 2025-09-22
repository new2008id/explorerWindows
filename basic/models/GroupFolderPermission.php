<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $group_id
 * @property int $folder_id
 * @property string $permission
 *
 * @property Group $group
 * @property Folder $folder
 */
class GroupFolderPermission extends ActiveRecord
{
    const PERMISSION_READ = 'read';
    const PERMISSION_WRITE = 'write';
    const PERMISSION_FULL = 'full';

    public static function tableName()
    {
        return 'group_folder_permission';
    }

    public function rules()
    {
        return [
            [['group_id', 'folder_id'], 'required'],
            [['group_id', 'folder_id'], 'integer'],
            [['permission'], 'string'],
            [['permission'], 'in', 'range' => [self::PERMISSION_READ, self::PERMISSION_WRITE, self::PERMISSION_FULL]],
            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::class, 'targetAttribute' => ['group_id' => 'id']],
            [['folder_id'], 'exist', 'skipOnError' => true, 'targetClass' => Folder::class, 'targetAttribute' => ['folder_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'group_id' => 'Группа',
            'folder_id' => 'Папка',
            'permission' => 'Права доступа',
        ];
    }

    public function getGroup()
    {
        return $this->hasOne(Group::class, ['id' => 'group_id']);
    }

    public function getFolder()
    {
        return $this->hasOne(Folder::class, ['id' => 'folder_id']);
    }

    public static function getPermissionTypes()
    {
        return [
            self::PERMISSION_READ => 'Чтение',
            self::PERMISSION_WRITE => 'Запись',
            self::PERMISSION_FULL => 'Полный доступ',
        ];
    }
}
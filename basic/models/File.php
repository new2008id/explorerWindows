<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * @property int $id
 * @property string $name
 * @property int $folder_id
 * @property int $size
 * @property string $extension
 * @property string|null $mime_type
 * @property int $created_at
 * @property int $created_by
 * @property int|null $updated_at
 * @property int|null $updated_by
 * @property int|null $deleted_at
 *
 * @property User $createdBy
 * @property User $updatedBy
 * @property Folder $folder
 */
class File extends ActiveRecord
{
    public static function tableName()
    {
        return 'file';
    }

    public function rules()
    {
        return [
            [['name', 'folder_id', 'extension', 'created_at', 'created_by'], 'required'],
            [['folder_id', 'size', 'created_at', 'created_by', 'updated_at', 'updated_by', 'deleted_at'], 'integer'],
            [['name', 'mime_type'], 'string', 'max' => 255],
            [['extension'], 'string', 'max' => 10],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['folder_id'], 'exist', 'skipOnError' => true, 'targetClass' => Folder::class, 'targetAttribute' => ['folder_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название файла',
            'folder_id' => 'Папка',
            'size' => 'Размер',
            'extension' => 'Расширение',
            'mime_type' => 'MIME-тип',
            'created_at' => 'Дата создания',
            'created_by' => 'Создатель',
            'updated_at' => 'Дата обновления',
            'updated_by' => 'Редактор',
            'deleted_at' => 'Дата удаления',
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

    public function getFolder()
    {
        return $this->hasOne(Folder::class, ['id' => 'folder_id']);
    }


    public function getFormattedSize()
    {
        $bytes = $this->size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    public function getFilePath()
    {
        $fileHash = $this->generateFileHash();
        return Yii::getAlias('@webroot/uploads/') . $fileHash;
    }

    private function generateFileHash()
    {
        if ($this->file_name) {
            return $this->file_name;
        }
        return md5($this->id . $this->name) . '.' . $this->extension;
    }

    public function getPhysicalFileName()
    {
        if ($this->file_name) {
            return $this->file_name;
        }
        if ($this->file_hash) {
            return $this->file_hash;
        }

        return 'file_' . $this->id . '.' . $this->extension;
    }
}
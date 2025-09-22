<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $full_name
 * @property int|null $group_id
 *
 * @property Group $group
 * @property string $password write-only password
 */
class User extends ActiveRecord implements IdentityInterface
{
    const STATUS_DELETED = 0;
    const STATUS_ACTIVE = 10;

    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_REGISTER = 'register';

    public $password;
    public $password_repeat; // Добавляем свойство для повторения пароля

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['username', 'email'], 'required'],
            [['status', 'created_at', 'updated_at', 'group_id'], 'integer'],
            [['username', 'password_hash', 'password_reset_token', 'email', 'full_name'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['password_reset_token'], 'unique'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_DELETED]],

            // Правила для пароля
            [['password'], 'string', 'min' => 6, 'on' => [self::SCENARIO_CREATE, self::SCENARIO_UPDATE]],
            [['password'], 'required', 'on' => self::SCENARIO_CREATE],

            [['group_id'], 'exist', 'skipOnError' => true, 'targetClass' => Group::class, 'targetAttribute' => ['group_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
            'email' => 'Email',
            'status' => 'Статус',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлен',
            'full_name' => 'Полное имя',
            'group_id' => 'Группа',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function getGroup()
    {
        return $this->hasOne(Group::class, ['id' => 'group_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->generateAuthKey();
                if (!empty($this->password)) {
                    $this->setPassword($this->password);
                }
                $this->created_at = time();
                $this->updated_at = time();
                $this->status = self::STATUS_ACTIVE;
            } else {
                $this->updated_at = time();
                if (!empty($this->password)) {
                    $this->setPassword($this->password);
                }
            }
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        try {
            // Создаем личную папку только для новых пользователей (не админов)
            if ($insert && $this->group_id != 1) { // 1 - ID группы администраторов
                $result = $this->createPersonalFolder();
                if (!$result) {
                    Yii::error('Не удалось создать личную папку для пользователя: ' . $this->id);
                    // Не бросаем исключение, чтобы не прерывать сохранение пользователя
                }
            }
        } catch (\Exception $e) {
            Yii::error('Ошибка в afterSave: ' . $e->getMessage());
            // Логируем ошибку, но не прерываем выполнение
        }

        return true;
    }

    private function createPersonalFolder()
    {
        try {
            $rootFolder = Folder::find()->where(['parent_id' => null])->one();

            if (!$rootFolder) {
                Yii::error('Корневая папка не найдена');
                return false;
            }

            // Проверяем, нет ли уже папки с таким именем
            $existingFolder = Folder::find()
                ->where(['parent_id' => $rootFolder->id, 'name' => $this->username])
                ->one();

            if ($existingFolder) {
                // Папка уже существует, можно добавить суффикс
                $counter = 1;
                $folderName = $this->username . "_$counter";

                while (Folder::find()
                    ->where(['parent_id' => $rootFolder->id, 'name' => $folderName])
                    ->exists()) {
                    $counter++;
                    $folderName = $this->username . "_$counter";
                }
            } else {
                $folderName = $this->username;
            }

            // Создаем новую папку
            $personalFolder = new Folder();
            $personalFolder->name = $folderName;
            $personalFolder->parent_id = $rootFolder->id;
            $personalFolder->path = $rootFolder->path . $folderName . '/';
            $personalFolder->created_at = time();
            $personalFolder->created_by = Yii::$app->user->id ?: 1;

            if ($personalFolder->save()) {
                // Назначаем права FULL ACCESS для группы пользователя
                $this->assignFolderPermissions($personalFolder->id);

                // Сохраняем ID папки пользователя
                $this->personal_folder_id = $personalFolder->id;
                $this->update(false, ['personal_folder_id']);

                return true;
            } else {
                Yii::error('Ошибка создания папки: ' . print_r($personalFolder->errors, true));
                return false;
            }
        } catch (\Exception $e) {
            Yii::error('Ошибка в createPersonalFolder: ' . $e->getMessage());
            return false;
        }
    }

    private function assignFolderPermissions($folderId)
    {
        if (!$this->group_id) {
            return false;
        }

        $permission = new GroupFolderPermission();
        $permission->group_id = $this->group_id;
        $permission->folder_id = $folderId;
        $permission->permission = GroupFolderPermission::PERMISSION_FULL;

        if (!$permission->save()) {
            Yii::error('Ошибка назначения прав: ' . print_r($permission->errors, true));
            return false;
        }

        return true;
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_CREATE] = ['username', 'email', 'password', 'status', 'full_name', 'group_id'];
        $scenarios[self::SCENARIO_UPDATE] = ['username', 'email', 'password', 'status', 'full_name', 'group_id'];
        $scenarios[self::SCENARIO_REGISTER] = ['username', 'email', 'full_name', 'password', 'password_repeat', 'group_id'];
        return $scenarios;
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    public function isAdmin()
    {
        return $this->group_id == 1; // ID группы администраторов
    }
}
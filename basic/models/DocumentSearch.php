<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\File;
use app\models\Folder;

class DocumentSearch extends Model
{
    public $query;
    public $start_date;
    public $end_date;
    public $folder_id;

    public function rules()
    {
        return [
            [['query'], 'string', 'min' => 3],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['folder_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'query' => 'Поисковый запрос',
            'start_date' => 'Начальная дата',
            'end_date' => 'Конечная дата',
            'folder_id' => 'Папка',
        ];
    }

    public function search($params)
    {
        $query = File::find()
            ->joinWith(['folder', 'createdBy'])
            ->where(['file.deleted_at' => null])
            ->andWhere(['folder.deleted_at' => null]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
                'attributes' => [
                    'name',
                    'created_at',
                    'size',
                    'extension',
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // Отключаем сортировку если есть ошибки валидации
            $dataProvider->sort = false;
            return $dataProvider;
        }

        // Поиск по названию файла
        if (!empty($this->query)) {
            $query->andWhere(['like', 'file.name', $this->query]);
        }

        // Фильтр по дате
        if (!empty($this->start_date)) {
            $startTimestamp = strtotime($this->start_date . ' 00:00:00');
            $query->andWhere(['>=', 'file.created_at', $startTimestamp]);
        }

        if (!empty($this->end_date)) {
            $endTimestamp = strtotime($this->end_date . ' 23:59:59');
            $query->andWhere(['<=', 'file.created_at', $endTimestamp]);
        }

        // Фильтр по папке
        if (!empty($this->folder_id)) {
            $query->andWhere(['file.folder_id' => $this->folder_id]);
        }

        return $dataProvider;
    }

    public function getAvailableFolders()
    {
        return Folder::find()
            ->where(['deleted_at' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }
}
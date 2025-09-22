<?php
use yii\helpers\Html;

/* @var $folder app\models\Folder */
/* @var $subfoldersCount int */
/* @var $filesCount int */
/* @var $totalSize int */
?>

<div class="folder-properties">
    <h4>Свойства каталога: <?= Html::encode($folder->name) ?></h4>

    <div class="grid">
        <div class="row">
            <div class="cell-6">
                <strong>Расположение:</strong><br>
                <?= Html::encode($folder->path) ?>
            </div>
            <div class="cell-6">
                <strong>Размер:</strong><br>
                <?= Yii::$app->formatter->asShortSize($totalSize) ?>
            </div>
        </div>

        <div class="row mt-2">
            <div class="cell-6">
                <strong>Содержит подкаталогов:</strong><br>
                <?= $subfoldersCount ?>
            </div>
            <div class="cell-6">
                <strong>Содержит файлов:</strong><br>
                <?= $filesCount ?>
            </div>
        </div>

        <div class="row mt-2">
            <div class="cell-6">
                <strong>Создан:</strong><br>
                <?= Yii::$app->formatter->asDatetime($folder->created_at) ?><br>
                <?= $folder->createdBy->username ?? 'Система' ?>
            </div>
            <div class="cell-6">
                <strong>Изменен:</strong><br>
                <?= $folder->updated_at ? Yii::$app->formatter->asDatetime($folder->updated_at) : 'Никогда' ?><br>
                <?= $folder->updatedBy->username ?? 'Неизвестно' ?>
            </div>
        </div>
    </div>
</div>
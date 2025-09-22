<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $file app\models\File */
/* @var $videoUrl string */
?>
<div class="video-modal-content">
    <div class="video-container">
        <video controls autoplay style="width: 100%; max-height: 70vh;">
            <source src="<?= $videoUrl ?>" type="video/<?= $file->extension ?>">
            Ваш браузер не поддерживает видео.
        </video>
    </div>

    <div class="video-info" style="margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 4px;">
        <h4 style="margin: 0 0 10px 0;"><?= Html::encode($file->name) ?></h4>

        <div class="grid">
            <div class="row">
                <div class="cell-6">
                    <strong>Размер:</strong> <?= $file->getFormattedSize() ?>
                </div>
                <div class="cell-6">
                    <strong>Тип:</strong> <?= strtoupper($file->extension) ?> видео
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <strong>Загружен:</strong> <?= Yii::$app->formatter->asDatetime($file->created_at) ?>
                </div>
                <div class="cell-6">
                    <strong>Автор:</strong> <?= Html::encode($file->createdBy->username ?? 'Неизвестно') ?>
                </div>
            </div>
        </div>

        <div class="video-actions" style="margin-top: 15px; text-align: center;">
            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>"
               class="button primary" style="text-decoration: none; margin-right: 10px;">
                <span class="mif-download"></span> Скачать
            </a>

<!--            <button class="button" onclick="Metro.dialog.close('#video-dialog')">-->
<!--                <span class="mif-cross"></span> Закрыть-->
<!--            </button>-->
        </div>
    </div>
</div>

<style>
    .video-modal-content {
        max-width: 90vw;
        max-height: 90vh;
        overflow: auto;
    }

    .video-container {
        background: #000;
        border-radius: 4px;
        overflow: hidden;
    }

    video:focus {
        outline: none;
    }
</style>
<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $file app\models\File */
/* @var $audioUrl string */
?>
<div class="audio-modal-content">
    <div class="audio-player-container" style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
        <!-- Иконка музыки -->
        <div class="audio-icon" style="font-size: 64px; color: #2d89ef; margin-bottom: 20px;">
            <span class="mif-music"></span>
        </div>

        <!-- Аудиоплеер -->
        <audio controls style="width: 100%; max-width: 400px; margin: 0 auto;">
            <source src="<?= $audioUrl ?>" type="audio/<?= $file->extension ?>">
            Ваш браузер не поддерживает аудио.
        </audio>

        <!-- Название трека -->
        <h4 style="margin: 20px 0 10px 0; color: #333;"><?= Html::encode($file->name) ?></h4>

        <!-- Информация о файле -->
        <div style="color: #666; font-size: 14px; margin-bottom: 20px;">
            <div><?= $file->getFormattedSize() ?> • <?= strtoupper($file->extension) ?></div>
            <div>Загружен: <?= Yii::$app->formatter->asDate($file->created_at) ?></div>
        </div>
    </div>

    <div class="audio-info" style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 4px;">
        <div class="grid">
            <div class="row">
                <div class="cell-6">
                    <strong>Размер:</strong> <?= $file->getFormattedSize() ?>
                </div>
                <div class="cell-6">
                    <strong>Тип:</strong> <?= strtoupper($file->extension) ?> аудио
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

        <div class="audio-actions" style="margin-top: 15px; text-align: center;">
            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>"
               class="button primary" style="text-decoration: none; margin-right: 10px;">
                <span class="mif-download"></span> Скачать
            </a>
        </div>
    </div>
</div>

<style>
    .audio-modal-content {
        max-width: 500px;
        max-height: 80vh;
        overflow: auto;
    }

    audio {
        border-radius: 4px;
        background: white;
        border: 1px solid #ddd;
    }

    audio:focus {
        outline: none;
    }

    /*!* Стилизация аудиоплеера *!*/
    /*audio::-webkit-media-controls-panel {*/
    /*    background: linear-gradient(135deg, #2d89ef 0%, #2b5797 100%);*/
    /*}*/

    /*audio::-webkit-media-controls-play-button,*/
    /*audio::-webkit-media-controls-mute-button {*/
    /*    background-color: white;*/
    /*    border-radius: 50%;*/
    /*}*/
</style>
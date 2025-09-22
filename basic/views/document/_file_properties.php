<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $file app\models\File */

// Определяем тип файла для отображения соответствующей иконки
$getFileIcon = function($extension) {
    $extension = strtolower($extension);

    $icons = [
        'txt' => 'mif-file-text',
        'doc' => 'mif-file-word', 'docx' => 'mif-file-word',
        'pdf' => 'mif-file-pdf',
        'xls' => 'mif-file-excel', 'xlsx' => 'mif-file-excel',
        'ppt' => 'mif-file-powerpoint', 'pptx' => 'mif-file-powerpoint',
        'zip' => 'mif-file-zip', 'rar' => 'mif-file-zip', '7z' => 'mif-file-zip',
        'html' => 'mif-html5', 'css' => 'mif-css3', 'js' => 'mif-javascript',
        'php' => 'mif-php', 'xml' => 'mif-xml', 'json' => 'mif-code'
    ];

    return $icons[$extension] ?? 'mif-file-empty';
};

$fileIcon = $getFileIcon($file->extension);
?>
<div class="file-properties">
    <div class="file-header" style="text-align: center; margin-bottom: 20px;">
        <span class="<?= $fileIcon ?>" style="font-size: 64px; color: #0078d7;"></span>
        <h4 style="margin: 10px 0 5px 0; word-break: break-all;"><?= Html::encode($file->name) ?></h4>
        <p style="margin: 0; color: #666; text-transform: uppercase;"><?= $file->extension ?> файл</p>
    </div>

    <div class="grid">
        <div class="row">
            <div class="cell-6"><strong>Тип файла:</strong></div>
            <div class="cell-6"><?= strtoupper($file->extension) ?> файл</div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>Расположение:</strong></div>
            <div class="cell-6"><?= Html::encode($file->folder->path ?? 'Неизвестно') ?></div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>Размер:</strong></div>
            <div class="cell-6"><?= $file->getFormattedSize() ?></div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>MIME-тип:</strong></div>
            <div class="cell-6"><?= Html::encode($file->mime_type ?? 'Неизвестно') ?></div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>Загружен:</strong></div>
            <div class="cell-6"><?= Yii::$app->formatter->asDatetime($file->created_at) ?></div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>Изменен:</strong></div>
            <div class="cell-6"><?= $file->updated_at ? Yii::$app->formatter->asDatetime($file->updated_at) : 'Никогда' ?></div>
        </div>

        <div class="row">
            <div class="cell-6"><strong>Автор:</strong></div>
            <div class="cell-6"><?= Html::encode($file->createdBy->username ?? 'Неизвестно') ?></div>
        </div>

        <?php if ($file->updated_by): ?>
            <div class="row">
                <div class="cell-6"><strong>Редактор:</strong></div>
                <div class="cell-6"><?= Html::encode($file->updatedBy->username ?? 'Неизвестно') ?></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="file-actions" style="margin-top: 20px; text-align: center; padding-top: 15px; border-top: 1px solid #eee;">
        <a href="<?= Url::to(['documents/download-file', 'id' => $file->id]) ?>"
           class="button primary" style="text-decoration: none; margin-right: 10px;">
            <span class="mif-download"></span> Скачать
        </a>
    </div>
</div>

<script>
    function renameFile(fileId, currentName) {
        Metro.dialog.close('#file-properties-dialog');

        // Открываем диалог переименования
        $('#rename-file-id').val(fileId);
        $('#rename-file-name').val(currentName);
        Metro.dialog.open('#rename-file-dialog');
    }
</script>
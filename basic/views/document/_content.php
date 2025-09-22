<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $currentFolder app\models\Folder */
/* @var $folders app\models\Folder[] */
/* @var $files app\models\File[] */
/* @var $breadcrumbs array */
?>

<!-- Таблица как в проводнике Windows -->
<div class="explorer-table-container" style="background: white; border: 1px solid #ddd; border-radius: 4px;">
    <table class="explorer-table" style="width: 100%; border-collapse: collapse;">
        <thead>
        <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
            <th style="padding: 8px; text-align: left; width: 40%;">Название</th>
            <th style="padding: 8px; text-align: left; width: 15%;">Размер</th>
            <th style="padding: 8px; text-align: left; width: 15%;">Тип</th>
            <th style="padding: 8px; text-align: left; width: 15%;">Дата изменения</th>
            <th style="padding: 8px; text-align: left; width: 15%;">Создатель</th>
        </tr>
        </thead>
        <tbody>
        <!-- Папки -->
        <?php foreach ($folders as $folder): ?>
            <tr class="folder-item explorer-table-row"
                data-id="<?= $folder->id ?>"
                data-name="<?= Html::encode($folder->name) ?>"
                style="cursor: pointer; border-bottom: 1px solid #eee;">
                <td style="padding: 8px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="mif-folder" style="font-size: 20px; color: #ffb900;"></span>
                        <span class="item-name"><?= Html::encode($folder->name) ?></span>
                    </div>
                </td>
                <td style="padding: 8px; color: #666;">Папка с файлами</td>
                <td style="padding: 8px; color: #666;">Папка</td>
                <td style="padding: 8px; color: #666;">
                    <?= Yii::$app->formatter->asDate($folder->created_at) ?>
                </td>
                <td style="padding: 8px; color: #666;">
                    <?= $folder->createdBy->username ?? 'Система' ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <!-- Файлы -->
        <?php foreach ($files as $file): ?>
            <tr class="file-item explorer-table-row"
                data-id="<?= $file->id ?>"
                data-name="<?= Html::encode($file->name) ?>"
                data-extension="<?= strtolower($file->extension) ?>"
                style="cursor: pointer; border-bottom: 1px solid #eee;">
                <td style="padding: 8px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="mif-file-text" style="font-size: 20px; color: #0078d7;"></span>
                        <span class="item-name"><?= Html::encode($file->name) ?></span>
                    </div>
                </td>
                <td style="padding: 8px; color: #666;"><?= $file->getFormattedSize() ?></td>
                <td style="padding: 8px; color: #666;"><?= strtoupper($file->extension) ?> файл</td>
                <td style="padding: 8px; color: #666;">
                    <?= Yii::$app->formatter->asDate($file->created_at) ?>
                </td>
                <td style="padding: 8px; color: #666;">
                    <?= $file->createdBy->username ?? 'Неизвестно' ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (empty($folders) && empty($files)): ?>
            <tr>
                <td colspan="5" style="padding: 40px; text-align: center; color: #999;">
                    <div style="display: flex; flex-direction: column; align-items: center; gap: 16px;">
                        <span class="mif-folder-open" style="font-size: 48px;"></span>
                        <div>
                            <h3 style="margin: 0 0 8px 0; color: #666;">Папка пуста</h3>
                            <p style="margin: 0;">Добавьте файлы или создайте подпапки</p>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Статистика внизу -->
<div class="folder-stats" style="margin-top: 20px; padding: 10px; background: #f5f5f5; border-radius: 4px;">
    <span class="stats-label">
        Папок: <?= count($folders) ?> |
        Файлов: <?= count($files) ?> |
        Всего объектов: <?= count($folders) + count($files) ?>
    </span>
</div>
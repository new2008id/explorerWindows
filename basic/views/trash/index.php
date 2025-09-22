<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Корзина';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="trash-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="toolbar mb-3">
        <button class="button danger" onclick="emptyTrash()">
            <span class="mif-bin"></span> Очистить корзину
        </button>
    </div>

    <?php if (empty($folders) && empty($files)): ?>
        <div class="alert alert-info">
            Корзина пуста
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table striped hovered">
                <thead>
                <tr>
                    <th>Тип</th>
                    <th>Имя</th>
                    <th>Удален</th>
                    <th>Кем удален</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($folders as $folder): ?>
                    <tr>
                        <td><span class="mif-folder"></span> Папка</td>
                        <td><?= Html::encode($folder->name) ?></td>
                        <td><?= Yii::$app->formatter->asDatetime($folder->deleted_at) ?></td>
                        <td><?= $folder->deletedBy->username ?? 'Система' ?></td>
                        <td>
                            <button class="button success small" onclick="restoreItem('folder', <?= $folder->id ?>)">
                                <span class="mif-undo"></span> Восстановить
                            </button>
                            <button class="button danger small" onclick="purgeItem('folder', <?= $folder->id ?>)">
                                <span class="mif-bin"></span> Удалить навсегда
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php foreach ($files as $file): ?>
                    <tr>
                        <td><span class="mif-file-text"></span> Файл</td>
                        <td><?= Html::encode($file->name) ?></td>
                        <td><?= Yii::$app->formatter->asDatetime($file->deleted_at) ?></td>
                        <td><?= $file->deletedBy->username ?? 'Система' ?></td>
                        <td>
                            <button class="button success small" onclick="restoreItem('file', <?= $file->id ?>)">
                                <span class="mif-undo"></span> Восстановить
                            </button>
                            <button class="button danger small" onclick="purgeItem('file', <?= $file->id ?>)">
                                <span class="mif-bin"></span> Удалить навсегда
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
    function restoreItem(type, id) {
        $.post('<?= Url::to(['trash/restore']) ?>', {type: type, id: id}, function(response) {
            if (response.success) {
                Metro.notify.create(response.message, 'Успех', {cls: 'success'});
                setTimeout(() => location.reload(), 1000);
            } else {
                Metro.notify.create(response.message, 'Ошибка', {cls: 'alert'});
            }
        });
    }

    function purgeItem(type, id) {
        if (!confirm('Вы уверены, что хотите полностью удалить этот элемент? Это действие нельзя отменить.')) {
            return;
        }

        $.post('<?= Url::to(['trash/purge']) ?>', {type: type, id: id}, function(response) {
            if (response.success) {
                Metro.notify.create(response.message, 'Успех', {cls: 'success'});
                setTimeout(() => location.reload(), 1000);
            } else {
                Metro.notify.create(response.message, 'Ошибка', {cls: 'alert'});
            }
        });
    }

    function emptyTrash() {
        if (!confirm('Вы уверены, что хотите полностью очистить корзину? Все элементы будут удалены без возможности восстановления.')) {
            return;
        }

        $.post('<?= Url::to(['trash/empty']) ?>', function(response) {
            if (response.success) {
                Metro.notify.create(response.message, 'Успех', {cls: 'success'});
                setTimeout(() => location.reload(), 1000);
            } else {
                Metro.notify.create(response.message, 'Ошибка', {cls: 'alert'});
            }
        });
    }
</script>
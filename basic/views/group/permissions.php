<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\GroupFolderPermission;

/* @var $this yii\web\View */
/* @var $group app\models\Group */
/* @var $folders app\models\Folder[] */
/* @var $permissions array */
?>

<div class="group-permissions" style="display: flex; flex-direction: column; height: 100%;">
    <div style="padding: 20px; border-bottom: 1px solid #ddd; background: #f8f8f8;">
        <h2 style="margin: 0; font-size: 1.5em;">Права доступа для группы: <?= Html::encode($group->name) ?></h2>
    </div>

    <form id="permissions-form" action="<?= Url::to(['group/permissions', 'id' => $group->id]) ?>" style="display: flex; flex-direction: column; flex-grow: 1; min-height: 0;">
        <div class="table-container" style="flex-grow: 1; overflow: auto; padding: 0 20px;">
            <table class="permission-table">
                <thead>
                <tr>
                    <th style="width: 25%; min-width: 200px;">Папка</th>
                    <th style="width: 45%; min-width: 300px;">Путь</th>
                    <th style="width: 30%; min-width: 200px;">Права доступа</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($folders as $folder): ?>
                    <tr>
                        <td style="word-break: break-word;"><?= Html::encode($folder->name) ?></td>
                        <td style="word-break: break-all; font-family: monospace; font-size: 0.9em;"><?= Html::encode($folder->path) ?></td>
                        <td>
                            <select name="permissions[<?= $folder->id ?>]" data-role="select" style="width: 100%;">
                                <option value="">-- Нет доступа --</option>
                                <option value="<?= GroupFolderPermission::PERMISSION_READ ?>"
                                    <?= isset($permissions[$folder->id]) && $permissions[$folder->id] === GroupFolderPermission::PERMISSION_READ ? 'selected' : '' ?>>
                                    Чтение
                                </option>
                                <option value="<?= GroupFolderPermission::PERMISSION_WRITE ?>"
                                    <?= isset($permissions[$folder->id]) && $permissions[$folder->id] === GroupFolderPermission::PERMISSION_WRITE ? 'selected' : '' ?>>
                                    Запись
                                </option>
                                <option value="<?= GroupFolderPermission::PERMISSION_FULL ?>"
                                    <?= isset($permissions[$folder->id]) && $permissions[$folder->id] === GroupFolderPermission::PERMISSION_FULL ? 'selected' : '' ?>>
                                    Полный доступ
                                </option>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="padding: 20px; background: white; border-top: 1px solid #ddd;">
<!--            <div style="margin-bottom: 15px; text-align: center;">-->
<!--                <label class="checkbox" style="display: inline-flex; align-items: center;">-->
<!--                    <input type="checkbox" name="apply_recursive" value="1" style="margin-right: 8px;">-->
<!--                    <span class="check"></span>-->
<!--                    Применить права рекурсивно ко всем вложенным папкам-->
<!--                </label>-->
<!--                <div style="font-size: 0.85em; color: #666; margin-top: 5px;">-->
<!--                    Будет применено ко всем существующим подпапкам-->
<!--                </div>-->
<!--            </div>-->

            <div style="text-align: center;">
                <?= Html::button('Отмена', [
                    'class' => 'button secondary',
                    'onclick' => 'Metro.dialog.close("#permissions-modal")',
                    'style' => 'margin-right: 10px; min-width: 100px;'
                ]) ?>
                <?= Html::button('Сохранить', [
                    'class' => 'button success',
                    'onclick' => 'savePermissions()',
                    'style' => 'min-width: 100px;'
                ]) ?>
            </div>
        </div>
    </form>
</div>

<style>
    .permission-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .permission-table th,
    .permission-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: left;
        vertical-align: top;
    }

    .permission-table th {
        background-color: #f8f8f8;
        position: sticky;
        top: 0;
        z-index: 10;
        font-weight: 600;
    }

    .permission-table tr:hover {
        background-color: #f5f5f5;
    }

    .table-container {
        max-height: calc(85vh - 200px);
        overflow-y: auto;
    }

    /* Стили для скроллбара */
    .table-container::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .table-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .table-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }

    .table-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Стили для выпадающих списков */
    .permission-table select {
        padding: 6px 10px;
        border: 1px solid #ddd;
        border-radius: 3px;
        background: white;
        font-size: 0.9em;
    }

    .permission-table select:focus {
        border-color: #1ba1e2;
        outline: none;
        box-shadow: 0 0 0 2px rgba(27, 161, 226, 0.2);
    }
</style>

<script>
    // Переинициализация Metro UI после загрузки контента
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Metro !== 'undefined') {
            Metro.init();
        }
    });
</script>
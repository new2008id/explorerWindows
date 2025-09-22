<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Управление группами';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="group-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="toolbar">
        <button class="button success" onclick="openCreateGroupModal()">
            <span class="mif-plus"></span> Создать группу
        </button>
        <button class="button alert" onclick="deleteSelectedGroups()">
            <span class="mif-bin"></span> Удалить выбранные
        </button>
    </div>

    <?php Pjax::begin(['id' => 'group-grid']); ?>
    <div class="table-container">
        <table class="table striped hovered">
            <thead>
            <tr>
                <th style="width: 40px;">
                    <label class="checkbox">
                        <input type="checkbox" id="select-all">
                        <span class="check"></span>
                    </label>
                </th>
                <th style="width: 130px;">Действия</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Пользователей</th>
                <th>Дата создания</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($dataProvider->getModels() as $model): ?>
                <tr>
                    <td>
                        <label class="checkbox">
                            <input type="checkbox" class="group-checkbox" value="<?= $model->id ?>"
                                <?= in_array($model->id, [1, 2, 3]) ? 'disabled' : '' ?>>
                            <span class="check"></span>
                        </label>
                    </td>
                    <td>
                        <button class="button small" onclick="editGroup(<?= $model->id ?>)" title="Редактировать">
                            <span class="mif-pencil"></span>
                        </button>
                        <button class="button small primary" onclick="managePermissions(<?= $model->id ?>)" title="Права доступа">
                            <span class="mif-security"></span>
                        </button>
                        <?php if (!in_array($model->id, [1, 2, 3])): ?>
                            <button class="button small alert" style="margin:0px;" onclick="deleteGroup(<?= $model->id ?>)" title="Удалить">
                                <span class="mif-bin"></span>
                            </button>
                        <?php endif; ?>
                    </td>
                    <td><?= Html::encode($model->name) ?></td>
                    <td><?= Html::encode($model->description) ?></td>
                    <td><?= count($model->users) ?></td>
                    <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?= \yii\widgets\LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'prevPageLabel' => '<span class="mif-chevron-left"></span>',
            'nextPageLabel' => '<span class="mif-chevron-right"></span>',
        ]) ?>
    </div>
    <?php Pjax::end(); ?>
</div>

<!-- Модальные окна -->
<div data-role="dialog" id="group-modal" class="dialog" data-close-button="true" data-overlay="true" data-overlay-click-close="true">
    <div class="dialog-content" style="width: 480px" id="modal-content">
        <!-- Контент будет загружен через AJAX -->
    </div>
</div>

<div data-role="dialog" id="permissions-modal" class="dialog custom-wide-dialog" data-close-button="true" data-overlay="true" data-overlay-click-close="true">
    <div class="dialog-content" id="permissions-content">
        <!-- Контент прав доступа -->
    </div>
</div>

<script>
    // Функции для работы с группами
    function openCreateGroupModal() {
        $.ajax({
            url: '<?= Url::to(['group/create']) ?>',
            type: 'GET',
            success: function(response) {
                if (response.form) {
                    $('#modal-content').html(response.form);
                    Metro.dialog.open('#group-modal');
                }
            }
        });
    }

    function editGroup(id) {
        $.ajax({
            url: '<?= Url::to(['group/update']) ?>?id=' + id,
            type: 'GET',
            success: function(response) {
                if (response.form) {
                    $('#modal-content').html(response.form);
                    Metro.dialog.open('#group-modal');
                }
            }
        });
    }

    function managePermissions(id) {
        $.ajax({
            url: '<?= Url::to(['group/permissions']) ?>?id=' + id,
            type: 'GET',
            success: function(response) {
                if (response.content) {
                    $('#permissions-content').html(response.content);

                    // Открываем модальное окно
                    Metro.dialog.open('#permissions-modal');

                    // Настраиваем размер после открытия
                    setTimeout(function() {
                        const modal = $('#permissions-modal');
                        const content = $('#permissions-content');

                        // Устанавливаем максимальную высоту
                        content.css('max-height', '85vh');
                        content.css('overflow', 'auto');

                        // Переинициализируем Metro UI компоненты
                        Metro.init();
                    }, 100);
                }
            }
        });
    }

    function savePermissions() {
        const form = $('#permissions-form');
        const formData = new FormData(form[0]);

        // Показываем индикатор загрузки
        const saveBtn = form.find('button[onclick="savePermissions()"]');
        const originalText = saveBtn.html();
        saveBtn.prop('disabled', true).html('<span class="mif-spinner mif-spin"></span> Сохранение...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Metro.dialog.close('#permissions-modal');
                    Metro.notify.create(response.message, 'Успех', {cls: 'success', timeout: 3000});
                } else {
                    Metro.notify.create(response.message, 'Ошибка', {cls: 'alert', timeout: 3000});
                }
            },
            error: function() {
                Metro.notify.create('Ошибка соединения', 'Ошибка', {cls: 'alert', timeout: 3000});
            },
            complete: function() {
                saveBtn.prop('disabled', false).html(originalText);
            }
        });
    }

    function deleteGroup(id) {
        Metro.dialog.create({
            title: "Подтверждение удаления",
            content: "Вы уверены, что хотите удалить эту группу?",
            actions: [
                {
                    caption: "Отмена",
                    cls: "js-dialog-close"
                },
                {
                    caption: "Удалить",
                    cls: "alert",
                    onclick: function() {
                        $.post('<?= Url::to(['group/delete']) ?>?id=' + id, function(response) {
                            if (response.success) {
                                refreshGroupList();
                                Metro.notify.create(response.message, 'Успешно', {cls: 'success'});
                            } else {
                                Metro.notify.create(response.message, 'Ошибка', {cls: 'alert'});
                            }
                        });
                    }
                }
            ]
        });
    }

    function deleteSelectedGroups() {
        const selectedIds = [];
        document.querySelectorAll('.group-checkbox:checked:not(:disabled)').forEach(checkbox => {
            selectedIds.push(checkbox.value);
        });

        if (selectedIds.length === 0) {
            Metro.notify.create('Выберите группы для удаления', 'Внимание', {cls: 'warning'});
            return;
        }

        Metro.dialog.create({
            title: "Подтверждение удаления",
            content: `Вы уверены, что хотите удалить ${selectedIds.length} групп?`,
            actions: [
                {
                    caption: "Отмена",
                    cls: "js-dialog-close"
                },
                {
                    caption: "Удалить",
                    cls: "alert",
                    onclick: function(dialog) {
                        $.post('<?= Url::to(['group/delete-multiple']) ?>',
                            {ids: selectedIds},
                            function(response) {
                                if (response.success) {
                                    dialog.close();
                                    refreshGroupList();
                                    Metro.notify.create(response.message, 'Успешно', {cls: 'success'});
                                } else {
                                    Metro.notify.create(response.message, 'Ошибка', {cls: 'alert'});
                                }
                            }
                        );
                    }
                }
            ]
        });
    }

    function refreshGroupList() {
        $.pjax.reload({container: '#group-grid'});
    }

    // Выделение всех чекбоксов
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.group-checkbox:not(:disabled)');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        Metro.init();
    });
</script>

<style>
    .custom-wide-dialog {
        width: auto !important;
        max-width: 95vw !important;
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        margin: 0 !important;
    }

    .custom-wide-dialog .dialog-container {
        width: auto !important;
        max-width: 95vw !important;
        min-width: 700px;
        margin: 0 !important;
        position: relative !important;
    }

    .custom-wide-dialog .dialog-content {
        width: auto !important;
        max-width: 100% !important;
        max-height: 85vh !important;
        overflow: auto !important;
        padding: 20px !important;
    }

    /* Для оверлея */
    .custom-wide-dialog ~ .dialog-overlay {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .custom-wide-dialog {
            width: 95vw !important;
            max-width: 95vw !important;
        }

        .custom-wide-dialog .dialog-container {
            min-width: unset !important;
            width: 100% !important;
        }
    }
</style>
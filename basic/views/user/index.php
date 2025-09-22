<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use yii\data\ActiveDataProvider;

?>

<div class="user-index">
    <h1>Пользователи</h1>

    <button class="button success" onclick="openRegisterModal()">
        <span class="mif-user-plus"></span> Зарегистрировать нового пользователя
    </button>

    <div class="toolbar">
        <button class="button" onclick="deleteSelectedUsers()">
            <span class="mif-bin"></span> Удалить выбранные
        </button>
    </div>

    <?php Pjax::begin(['id' => 'user-grid']); ?>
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
                <th style="width: 60px;">Действия</th>
                <th>Имя пользователя</th>
                <th>ФИО</th>
                <th>Группы</th>
                <th>Права</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($dataProvider->getModels() as $model): ?>
                <tr>
                    <td>
                        <label class="checkbox">
                            <input type="checkbox" class="user-checkbox" value="<?= $model->id ?>">
                            <span class="check"></span>
                        </label>
                    </td>
                    <td>
                        <button class="button small" onclick="editUser(<?= $model->id ?>)" title="Редактировать">
                            <span class="mif-pencil"></span>
                        </button>

                    </td>
                    <td><?= Html::encode($model->username) ?></td>
                    <td><?= Html::encode($model->full_name) ?></td>
                    <td>
                        <?= $model->group ? Html::encode($model->group->name) : 'Нет группы' ?>
                    </td>
                    <td>
                        <?php if ($model->group_id == 1): ?>
                            <span class="tag success">Администратор</span>
                        <?php else: ?>
                            <span class="tag info">Пользователь</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Пагинация -->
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

<!-- Модальное окно -->
<div data-role="dialog" id="user-modal" class="dialog" data-close-button="true" data-overlay="true" data-overlay-color="#000000" data-overlay-click-close="true">
    <div class="dialog-content" style="width: 500px" id="modal-content">
        <!-- Контент будет загружен через AJAX -->
    </div>
    <div class="dialog-actions">
        <button class="button" onclick="closeModal()">Отмена</button>
        <button class="button primary" onclick="submitForm()">Сохранить</button>
    </div>
</div>

<script>
    // Выделение всех чекбоксов
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Открытие модала для регистрации
    function openRegisterModal() {
        $.ajax({
            url: '<?= Url::to(['user/create']) ?>',
            type: 'GET',
            success: function(response) {
                if (response.form) {
                    document.getElementById('modal-content').innerHTML = response.form;
                    Metro.dialog.open('#user-modal');
                }
            }
        });
    }

    // Редактирование пользователя
    function editUser(id) {
        $.ajax({
            url: '<?= Url::to(['user/update']) ?>?id=' + id,
            type: 'GET',
            success: function(response) {
                if (response.form) {
                    document.getElementById('modal-content').innerHTML = response.form;
                    Metro.dialog.open('#user-modal');
                }
            }
        });
    }

    // Закрытие модала
    function closeModal() {
        Metro.dialog.close('#user-modal');
    }

    // Отправка формы
    function submitForm() {
        const form = document.querySelector('#user-modal form');
        if (form) {
            const formData = new FormData(form);

            $.ajax({
                url: form.action,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Metro.dialog.close('#user-modal');
                        refreshUserList();
                        Metro.notify.create('Данные сохранены', 'Успешно', {cls: 'success'});
                    } else {
                        document.getElementById('modal-content').innerHTML = response;
                    }
                }
            });
        }
    }

    // Удаление выбранных пользователей
    function deleteSelectedUsers() {
        const selectedIds = [];
        document.querySelectorAll('.user-checkbox:checked').forEach(checkbox => {
            selectedIds.push(checkbox.value);
        });

        if (selectedIds.length === 0) {
            Metro.notify.create('Выберите пользователей для удаления', 'Внимание', {cls: 'warning'});
            return;
        }

        // Создаем модальное окно и сохраняем ссылку на него
        const confirmDialog = Metro.dialog.create({
            title: "Подтверждение удаления",
            content: `Вы уверены, что хотите удалить ${selectedIds.length} пользователей?`,
            actions: [
                {
                    caption: "Отмена",
                    cls: "js-dialog-close",
                    onclick: function() {
                        //
                    }
                },
                {
                    caption: "Удалить",
                    cls: "alert",
                    onclick: function() {
                        $.post('<?= Url::to(['user/delete-multiple']) ?>',
                            {ids: selectedIds},
                            function(response) {
                                if (response.success) {
                                    // ЗАКРЫВАЕМ модальное окно подтверждения
                                    Metro.dialog.close(confirmDialog);
                                    refreshUserList();
                                    Metro.notify.create(
                                        response.message,
                                        'Успешно',
                                        {cls: 'success', timeout: 5000}
                                    );
                                } else {
                                    Metro.notify.create(
                                        response.message,
                                        'Ошибка',
                                        {cls: 'alert', timeout: 5000}
                                    );
                                }
                            }
                        ).fail(function() {
                            Metro.notify.create(
                                'Ошибка при удалении пользователей',
                                'Ошибка',
                                {cls: 'alert'}
                            );
                        });
                    }
                }
            ]
        });
    }


    // Обновление списка пользователей
    function refreshUserList() {
        $.pjax.reload({container: '#user-grid'});
    }

    // Инициализация компонентов Metro UI
    document.addEventListener('DOMContentLoaded', function() {
        Metro.init();
    });
</script>

<style>
    .table-container {
        margin-top: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 2px;
        overflow: hidden;
    }

    .table th {
        background-color: #f8f8f8;
        font-weight: 600;
    }

    .table tr:hover {
        background-color: #f5f5f5;
    }

    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }

    .page-item {
        margin: 0 2px;
    }

    .page-link {
        padding: 8px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 2px;
        text-decoration: none;
        color: #333;
    }

    .page-link:hover {
        background-color: #f0f0f0;
    }

    .tag {
        padding: 4px 8px;
        border-radius: 2px;
        font-size: 12px;
    }

    .tag.success {
        background-color: #60a917;
        color: white;
    }

    .tag.info {
        background-color: #1ba1e2;
        color: white;
    }

    .toolbar {
        margin: 15px 0;
    }
</style>
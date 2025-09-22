<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>

<div class="search-results">
    <div class="result-summary mb-3">
        <strong>Найдено документов:</strong> <?= $dataProvider->getTotalCount() ?>
        <?php if (!empty($searchModel->query)): ?>
            <span class="ml-3">По запросу: "<strong><?= Html::encode($searchModel->query) ?></strong>"</span>
        <?php endif; ?>
    </div>

    <?php if ($dataProvider->getTotalCount() > 0): ?>
        <div class="table-container">
            <table class="table striped hovered">
                <thead>
                <tr>
                    <th>Имя файла</th>
                    <th width="120">Размер</th>
                    <th width="150">Дата создания</th>
                    <th width="150">Автор</th>
                    <th width="120">Папка</th>
                    <th width="100">Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($dataProvider->getModels() as $file): ?>
                    <tr>
                        <td>
                            <span class="mif-file-text"></span>
                            <?= Html::encode($file->name) ?>
                        </td>
                        <td><?= $file->getFormattedSize() ?></td>
                        <td><?= Yii::$app->formatter->asDatetime($file->created_at) ?></td>
                        <td><?= Html::encode($file->createdBy->username ?? 'Неизвестно') ?></td>
                        <td><?= Html::encode($file->folder->name) ?></td>
                        <td>
                            <button class="button small primary goto-folder"
                                    data-folder-id="<?= $file->folder_id ?>"
                                    data-file-id="<?= $file->id ?>"
                                    title="Перейти к папке">
                                <span class="mif-folder"></span>
                            </button>
                            <?= Html::a('<span class="mif-download"></span>',
                                ['documents/download-file', 'id' => $file->id],
                                [
                                    'class' => 'button small success',
                                    'title' => 'Скачать',
                                    'target' => '_blank'
                                ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($dataProvider->pagination->pageCount > 1): ?>
            <div class="pagination-container mt-4">
                <?= \yii\widgets\LinkPager::widget([
                    'pagination' => $dataProvider->pagination,
                    'options' => ['class' => 'pagination'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledPageCssClass' => 'page-item disabled',
                ]) ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-warning">
            <span class="mif-warning"></span>
            По вашему запросу ничего не найдено.
        </div>
    <?php endif; ?>
</div>

<script>
    $(document).ready(function() {
        // Обработка перехода к папке
        $('.goto-folder').on('click', function() {
            var folderId = $(this).data('folder-id');
            var fileId = $(this).data('file-id');

            // Проверяем доступ к папке через исправленный маршрут
            $.ajax({
                url: '<?= Url::to(['search/check-folder-access']) ?>',
                type: 'GET',
                data: {folder_id: folderId},
                success: function(response) {
                    if (response.has_access) {
                        // Универсальный способ закрытия модального окна
                        closeSearchModal();

                        // Переходим к папке с выделением файла
                        window.location.href = '<?= Url::to(['documents/index']) ?>?folder_id=' + folderId + '&highlight=' + fileId;
                    } else {
                        // Уведомление об ошибке доступа
                        showNotification('У вас нет доступа к этой папке', 'warning');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ошибка проверки доступа:', error);
                    showNotification('Ошибка проверки доступа к папке', 'error');
                }
            });
        });

        // Функция для закрытия модального окна (универсальная)
        function closeSearchModal() {
            // Попытка закрыть Bootstrap modal
            if (typeof $.fn.modal !== 'undefined' && $('#search-modal').length) {
                $('#search-modal').modal('hide');
            }
            // Попытка закрыть Metro UI dialog
            else if (typeof Metro !== 'undefined' && Metro.dialog && $('#search-modal').length) {
                Metro.dialog.close('#search-modal');
            }
            // Попытка найти и закрыть любое модальное окно с классом modal
            else if ($('.modal.show, .modal.active').length) {
                $('.modal.show, .modal.active').each(function() {
                    if (typeof $.fn.modal !== 'undefined') {
                        $(this).modal('hide');
                    } else {
                        $(this).removeClass('show active').hide();
                    }
                });
            }
            // Альтернативный способ - скрыть элемент напрямую
            else if ($('#search-modal').length) {
                $('#search-modal').hide();
            }
        }

        // Функция для показа уведомлений (универсальная)
        function showNotification(message, type) {
            // Попытка использовать Metro UI
            if (typeof Metro !== 'undefined' && Metro.notify) {
                var metroClass = type === 'error' ? 'alert' : type;
                Metro.notify.create(message, 'Уведомление', {cls: metroClass, timeout: 3000});
            }
            // Попытка использовать Bootstrap toasts
            else if (typeof bootstrap !== 'undefined') {
                // Создаем toast элемент, если его нет
                var toastContainer = $('#toast-container');
                if (!toastContainer.length) {
                    $('body').append('<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11"></div>');
                    toastContainer = $('#toast-container');
                }

                var toastClass = type === 'error' ? 'bg-danger' : (type === 'warning' ? 'bg-warning' : 'bg-primary');
                var toastHtml = `
                    <div class="toast ${toastClass} text-white" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-body">${message}</div>
                    </div>
                `;
                var toastElement = $(toastHtml);
                toastContainer.append(toastElement);

                var toast = new bootstrap.Toast(toastElement[0]);
                toast.show();

                // Удаляем toast после скрытия
                toastElement.on('hidden.bs.toast', function() {
                    $(this).remove();
                });
            }
            // Fallback - обычный alert
            else {
                alert(message);
            }
        }
    });
</script>
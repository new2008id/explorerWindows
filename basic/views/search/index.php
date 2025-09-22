<?php
global $js;

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Поиск документов';
$this->params['breadcrumbs'] = [['label' => $this->title]];
?>
    <div class="search-index">
        <div class="grid">
            <div class="row">
                <div class="cell-12">
                    <h1>Поиск документов</h1>

                    <div class="search-form bg-light p-3 mb-4">
                        <?php $form = ActiveForm::begin([
                            'id' => 'search-form',
                            'method' => 'get',
                            'action' => ['index'],
                            'options' => [
                                'data-ajax' => 'true',
                                'data-ajax-update' => '#search-results'
                            ]
                        ]); ?>

                        <div class="row">
                            <div class="cell-md-4">
                                <?= $form->field($searchModel, 'query')->textInput([
                                    'value' => Yii::$app->request->get('DocumentSearch')['query'] ?? $searchModel->query,
                                    'placeholder' => 'Введите название документа...',
                                    'autofocus' => true
                                ]) ?>
                            </div>
                            <div class="cell-md-2">
                                <?= $form->field($searchModel, 'start_date')->input('date') ?>
                            </div>
                            <div class="cell-md-2">
                                <?= $form->field($searchModel, 'end_date')->input('date') ?>
                            </div>
                            <div class="cell-md-3">
                                <?= $form->field($searchModel, 'folder_id')->dropDownList(
                                    \yii\helpers\ArrayHelper::map($searchModel->getAvailableFolders(), 'id', 'name'),
                                    ['prompt' => 'Все папки']
                                ) ?>
                            </div>
                            <div class="cell-md-1" style="display: flex; align-items: center;">
                                <?= Html::submitButton('<span class="mif-search"></span>', [
                                    'class' => 'button primary',
                                    'style' => 'height: 38px;'
                                ]) ?>
                            </div>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>

                    <div id="search-results">
                        <?php if (!empty($searchModel->query) || !empty($searchModel->start_date) || !empty($searchModel->end_date)): ?>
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

                                    <div class="pagination-container mt-4">
                                        <?= \yii\widgets\LinkPager::widget([
                                            'pagination' => $dataProvider->pagination,
                                            'options' => ['class' => 'pagination'],
                                            'linkContainerOptions' => ['class' => 'page-item'],
                                            'linkOptions' => ['class' => 'page-link'],
                                            'disabledPageCssClass' => 'page-item disabled',
                                        ]) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <span class="mif-warning"></span>
                                        По вашему запросу ничего не найдено.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <span class="mif-info"></span>
                                Введите поисковый запрос для начала поиска (минимум 3 символа).
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
// Генерируем URL'ы через Yii helper
$checkFolderAccessUrl = Url::to(['search/check-folder-access']);
$documentsIndexUrl = Url::to(['documents/index']);

// Подставляем URL'ы в JavaScript
$js = str_replace('{$checkFolderAccessUrl}', $checkFolderAccessUrl, $js);
$js = str_replace('{$documentsIndexUrl}', $documentsIndexUrl, $js);
?>

<?php

$js = <<<JS
$(document).ready(function() {
    // Установка значения поискового запроса из URL
    function setSearchQueryFromUrl() {
        var urlParams = new URLSearchParams(window.location.search);
        var query = urlParams.get('DocumentSearch[query]');
        if (query) {
            $('#documentsearch-query').val(decodeURIComponent(query));
        }
    }
    
    // Вызываем при загрузке страницы
    setSearchQueryFromUrl();
    
    // Универсальная функция для закрытия модального окна
    function closeSearchModal() {
        // Поскольку мы на странице поиска, модальных окон может не быть
        // Но добавим проверку на всякий случай
        if ($('#search-modal').length) {
            if (typeof Metro !== 'undefined' && Metro.dialog) {
                Metro.dialog.close('#search-modal');
            } else if (typeof $.fn.modal !== 'undefined') {
                $('#search-modal').modal('hide');
            } else {
                $('#search-modal').hide();
            }
        }
    }

    // Универсальная функция для показа уведомлений
    function showNotification(message, type) {
        if (typeof Metro !== 'undefined' && Metro.notify) {
            var metroClass = type === 'error' ? 'alert' : type;
            Metro.notify.create(message, 'Уведомление', {cls: metroClass, timeout: 3000});
        } else {
            alert(message);
        }
    }
    
    // Обработка перехода к папке с использованием делегирования событий
    $(document).on('click', '.goto-folder', function() {
        var folderId = $(this).data('folder-id');
        var fileId = $(this).data('file-id');
        
        // Проверяем доступ к папке через правильный URL
        $.ajax({
            url: '{$checkFolderAccessUrl}',
            type: 'GET',
            data: {folder_id: folderId},
            success: function(response) {
                if (response.has_access) {
                    // Закрываем любые модальные окна
                    closeSearchModal();
                    
                    // Открываем папку в проводнике
                    window.location.href = '{$documentsIndexUrl}?folder_id=' + folderId + '&highlight=' + fileId;
                } else {
                    showNotification('У вас нет доступа к этой папке', 'warning');
                }
            },
            error: function(xhr, status, error) {
                console.error('Ошибка проверки доступа:', error);
                showNotification('Ошибка проверки доступа к папке', 'error');
            }
        });
    });

    // AJAX обработка формы
    $('#search-form').on('submit', function(e) {
        if ($(this).data('ajax') === 'true') {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: form.serialize() + '&ajax=1',
                success: function(response) {
                    if (response.success) {
                        $('#search-results').html(response.content);
                        // После обновления содержимого снова устанавливаем значение из URL
                        setSearchQueryFromUrl();
                    } else {
                        showNotification('Ошибка поиска: ' + (response.error || 'Неизвестная ошибка'), 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showNotification('Ошибка при выполнении поиска', 'error');
                    console.error('Search error:', error);
                }
            });
        }
    });
});
JS;
$this->registerJs($js);
?>
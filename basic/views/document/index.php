<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Folder;
use app\models\File;

/* @var $this yii\web\View */
/* @var $currentFolder Folder */
/* @var $folders Folder[] */
/* @var $files File[] */
/* @var $breadcrumbs array */

$currentUser = Yii::$app->user->identity;

$this->title = 'Документы - ' . $currentFolder->name;
$this->params['breadcrumbs'] = [['label' => 'Документы']];
?>
    <div class="documents-index">
        <h1>Документы</h1>

        <!-- Навбар проводника -->
        <div class="explorer-navbar" style="margin-bottom: 20px;">
            <div class="navbar-content">
                <!-- Основные кнопки -->
                <div class="button-group">
                    <button class="button" id="btn-back" title="Назад" style="margin-top: 0.5rem;">
                        <span class="mif-arrow-left"></span>
                    </button>

                    <a href="<?= Url::to(['site/index']) ?>" class="button" title="Главная страница" style="margin-top: 0.5rem;">
                        <span class="mif-home"></span> Главная
                    </a>

                    <!-- Кнопки действий РЯДОМ с Главной -->
                    <div class="split-button">
                        <button class="button dropdown-toggle">Объекты</button>
                        <ul class="d-menu">
                            <!-- Категория: Управление -->
                            <li class="nav-category">Управление</li>
                            <li><a href="#" id="btn-create-folder"><span class="mif-folder"></span> Создать каталог</a>
                            </li>
                            <li><a href="#" id="btn-edit"><span class="mif-pencil"></span> Редактировать</a></li>
                            <li><a href="#" id="btn-delete"><span class="mif-bin"></span> Удалить</a></li>
                            <li><a href="#" id="btn-restore"><span class="mif-undo"></span> Восстановить</a></li>
                            <li><a href="#" id="btn-properties"><span class="mif-info"></span> Свойства</a></li>

                            <li class="divider"></li>

                            <!-- Категория: Загрузка -->
                            <li class="nav-category">Загрузка</li>
                            <li><a href="#" id="btn-upload"><span class="mif-upload"></span> Загрузить</a></li>
                            <li><a href="#" id="btn-download"><span class="mif-download"></span> Скачать</a></li>

                            <li class="divider"></li>

                            <!-- Категория: Ссылка -->
                            <li class="nav-category">Ссылка</li>
                            <li><a href="#" id="btn-favorite"><span class="mif-star-full"></span> В избранные</a></li>
                            <li><a href="#" id="btn-copy-link"><span class="mif-link"></span> Копировать ссылку</a></li>

                            <li class="divider"></li>

                            <!-- Категория: Поиск -->
                            <li class="nav-category">Поиск</li>
                            <li>
                                <div class="input-group" style="padding: 5px 10px;">
                                    <input type="text" id="search-input" placeholder="Поиск документов..."
                                           data-min-length="3" style="width: 200px;">
                                    <button class="button" id="btn-search"><span class="mif-search"></span></button>
                                </div>
                            </li>
                            <li>
                                <select id="sort-select" style="margin: 5px 10px; width: 200px;">
                                    <option value="old-new">Старые → Новые</option>
                                    <option value="new-old">Новые → Старые</option>
                                    <option value="a-z">Имя от А до Я</option>
                                    <option value="z-a">Имя от Я до А</option>
                                </select>
                            </li>
                        </ul>
                    </div>

                    <div class="split-button">
                        <button class="button dropdown-toggle">Буфер обмена</button>
                        <ul class="d-menu">
                            <li><a href="#" id="btn-cut"><span class="mif-scissors"></span> Вырезать</a></li>
                            <li><a href="#" id="btn-copy"><span class="mif-copy"></span> Копировать</a></li>
                            <li><a href="#" id="btn-paste" class="disabled"><span class="mif-clipboard"></span> Вставить</a>
                            </li>
                        </ul>
                    </div>

                    <div class="split-button">
                        <button class="button dropdown-toggle">Права</button>
                        <ul class="d-menu">
                            <li><a href="#" id="btn-assign-rights"><span class="mif-shield"></span> Назначение прав</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Хлебные крошки -->
        <div class="breadcrumbs" style="margin-bottom: 15px; padding: 8px; background: #f5f5f5; border-radius: 4px;">
            <span class="path-label">Путь:</span>
            <?php foreach ($breadcrumbs as $index => $crumb): ?>
                <?php if ($index === count($breadcrumbs) - 1): ?>
                    <span class="current-folder"><?= Html::encode($crumb['name']) ?></span>
                <?php else: ?>
                    <a href="javascript:void(0)" class="breadcrumb-link" data-folder-id="<?= $crumb['id'] ?>"
                       data-folder-name="<?= Html::encode($crumb['name']) ?>">
                        <?= Html::encode($crumb['name']) ?>
                    </a>
                    <span class="breadcrumb-separator">/</span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="explorer-wrapper"
             style="display: flex; flex-direction: column; height: 70vh; min-height: 500px; max-height: 800px;">
            <!-- Таблица как в проводнике Windows -->
            <div class="explorer-table-container"
                 style="background: white; border: 1px solid #ddd; border-radius: 4px;">
                <?php if (empty($folders) && empty($files)): ?>
                    <!-- Сообщение о пустой папке - по центру контейнера -->
                    <div class="empty-folder-container"
                         style="display: flex; align-items: center; justify-content: center; height: 300px;">
                        <div class="empty-folder-message" style="text-align: center;">
                            <span class="mif-folder-open"
                                  style="font-size: 64px; color: #ccc; display: block; margin-bottom: 16px;"></span>
                            <h3 style="margin: 0 0 8px 0; color: #666; font-weight: 400;">Папка пуста</h3>
                            <p style="margin: 0; color: #999; font-size: 14px;">Добавьте файлы или создайте подпапки</p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Таблица когда есть содержимое -->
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
                                data-filename="<?= Html::encode($file->file_name) ?>"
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
                <?php endif; ?>
            </div>

            <!-- Статистика внизу -->
            <div class="folder-stats" style="margin-top: 20px; padding: 10px; background: #f5f5f5; border-radius: 4px;">
            <span class="stats-label">
                Папок: <?= count($folders) ?> |
                Файлов: <?= count($files) ?> |
                Всего объектов: <?= count($folders) + count($files) ?>
            </span>
            </div>
        </div>


    </div>

    <!-- Модальные окна (остаются без изменений) -->
    <div class="dialog" data-role="dialog" id="create-folder-dialog">
        <div class="dialog-title">Создание папки</div>
        <div class="dialog-content">
            <div class="form-group">
                <label for="new-folder-name">Название папки:</label>
                <input type="text" id="new-folder-name" class="input-large"
                       placeholder="Введите название папки">
            </div>
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#create-folder-dialog')">Отмена</button>
            <button class="button primary" id="confirm-create-folder">Создать</button>
        </div>
    </div>

    <div class="dialog" data-role="dialog" id="rename-folder-dialog">
        <div class="dialog-title">Переименование папки</div>
        <div class="dialog-content">
            <input type="hidden" id="rename-folder-id">
            <div class="form-group">
                <label for="rename-folder-name">Новое название папки:</label>
                <input type="text" id="rename-folder-name" class="input-large"
                       placeholder="Введите новое название">
            </div>
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#rename-folder-dialog')">Отмена</button>
            <button class="button primary" id="confirm-rename-folder">Переименовать</button>
        </div>
    </div>

    <div class="dialog" data-role="dialog" id="upload-file-dialog">
        <div class="dialog-title">Загрузка файлов</div>
        <div class="dialog-content">
            <form id="upload-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="file-upload">Выберите файлы:</label>
                    <input type="file" id="file-upload" name="files[]" multiple>
                </div>
            </form>
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#upload-file-dialog')">Отмена</button>
            <button class="button primary" id="confirm-upload">Загрузить</button>
        </div>
    </div>

    <!-- Модальное окно для свойств каталога -->
    <div class="dialog" data-role="dialog" id="folder-properties-dialog">
        <div class="dialog-title">Свойства каталога</div>
        <div class="dialog-content" id="folder-properties-content">
            <!-- Содержимое будет загружено через AJAX -->
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#folder-properties-dialog')">Закрыть</button>
        </div>
    </div>

    <!-- Модальное окно для свойств файла -->
    <div class="dialog" data-role="dialog" id="file-properties-dialog">
        <div class="dialog-title">Свойства файла</div>
        <div class="dialog-content" id="file-properties-content">
            <!-- Содержимое будет загружено через AJAX -->
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#file-properties-dialog')">Закрыть</button>
        </div>
    </div>

    <!-- Модальное окно для переименования файла -->
    <div class="dialog" data-role="dialog" id="rename-file-dialog">
        <div class="dialog-title">Переименование файла</div>
        <div class="dialog-content">
            <input type="hidden" id="rename-file-id">
            <div class="form-group">
                <label for="rename-file-name">Новое название файла:</label>
                <input type="text" id="rename-file-name" class="input-large" placeholder="Введите новое название">
            </div>
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#rename-file-dialog')">Отмена</button>
            <button class="button primary" id="confirm-rename-file">Переименовать</button>
        </div>
    </div>

    <!-- Модальное окно для подтверждения удаления файла -->
    <div class="dialog" data-role="dialog" id="delete-file-dialog">
        <div class="dialog-title">Удаление файла</div>
        <div class="dialog-content">
            <input type="hidden" id="delete-file-id">
            <p>Вы уверены, что хотите удалить файл "<span id="delete-file-name"></span>"?</p>
            <p class="text-small">Файл будет перемещен в корзину.</p>
        </div>
        <div class="dialog-actions">
            <button class="button" onclick="Metro.dialog.close('#delete-file-dialog')">Отмена</button>
            <button class="button danger" id="confirm-delete-file">Удалить</button>
        </div>
    </div>

    <div id="app-config"
         data-folder-properties-url="<?= \yii\helpers\Url::to(['documents/folder-properties']) ?>"
         data-file-properties-url="<?= \yii\helpers\Url::to(['documents/file-properties']) ?>"
         data-csrf-token="<?= \Yii::$app->request->getCsrfToken() ?>"
         style="display: none;">
    </div>

<?php
$baseUrl = Url::base(true);
$createFolderUrl = Url::to(['documents/create-folder']);
$renameFolderUrl = Url::to(['documents/rename-folder']);
$deleteFolderUrl = Url::to(['documents/delete-folder']);
$folderPropertiesUrl = Url::to(['documents/folder-properties']);
$csrfToken = Yii::$app->request->getCsrfToken();

$renameFolderUrl = Url::to(['documents/rename-folder']);
$deleteFolderUrl = Url::to(['documents/delete-folder']);


$js = <<<JS
$(document).ready(function() {
    // Инициализация всех диалогов
    Metro.init();
    
    // Глобальные переменные
    window.currentFolderId = {$currentFolder->id};
    window.currentFolderName = '{$currentFolder->name}'; 
    
    window.baseUrl = '{$baseUrl}';
    window.createFolderUrl = '{$createFolderUrl}';
    window.renameFolderUrl = '{$renameFolderUrl}';
    window.deleteFolderUrl = '{$deleteFolderUrl}';
    window.folderPropertiesUrl = '{$folderPropertiesUrl}';
    window.getFolderContentUrl = '{$baseUrl}/documents/get-folder-content';
    
    window.renameFileUrl = '{$baseUrl}/documents/rename-file';
    window.deleteFileUrl = '{$baseUrl}/documents/delete-file';
    
    window.clipboard = {
        type: null,
        items: [],
        operation: null
    };
    window.csrfToken = '{$csrfToken}';
    
    window.folderHistory = window.folderHistory || [];
    if (window.folderHistory.length === 0) {
        window.folderHistory.push({
            id: window.currentFolderId,
            name: window.currentFolderName
        });
    }
    
    checkPasteAvailability();


    // Выделение элементов в таблице
    $('.explorer-table-row').on('click', function(e) {
        e.stopPropagation();
        $('.explorer-table-row').removeClass('selected');
        $(this).addClass('selected');
    });
    
    

    // Двойной клик по папке
    $(document).on('dblclick', '.folder-item', function() {
        var folderId = $(this).data('id');
        var folderName = $(this).data('name');
        loadFolderContent(folderId, folderName);
    });

    // Кнопка "Назад"
    $('#btn-back').on('click', function() {
        if (window.folderHistory && window.folderHistory.length > 1) {
            window.folderHistory.pop(); // Убираем текущую папку
            var prevFolder = window.folderHistory.pop(); // Берем предыдущую
            loadFolderContent(prevFolder.id, prevFolder.name);
        } else {
            window.history.back();
        }
    });

    // Создание папки
    $('#btn-create-folder').on('click', function(e) {
        e.preventDefault();
        $('#new-folder-name').val('');
        Metro.dialog.open('#create-folder-dialog');
    });
    
    $('#confirm-create-folder').on('click', function() {
        var folderName = $('#new-folder-name').val().trim();
        if (!folderName) {
            Metro.notify.create('Введите название папки', 'Ошибка', {cls: 'warning'});
            return;
        }
    
        $.post(createFolderUrl, {
            parent_id: currentFolderId,
            name: folderName,
            _csrf: csrfToken
        }, function(response) {
            if (response.success) {
                Metro.dialog.close('#create-folder-dialog');
                Metro.notify.create('Папка создана успешно', 'Успех', {cls: 'success'});
                
                // Динамически добавляем новую папку в таблицу
                addNewFolderToTable(response.id, folderName);
                
                // Обновляем статистику
                updateFolderStats();
            } else {
                Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 
                    'Ошибка', {cls: 'alert'});
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error('Create folder error:', textStatus, errorThrown);
            Metro.notify.create('Ошибка сервера', 'Ошибка', {cls: 'alert'});
        });
    });
    
     // Загрузка файлов
    $('#btn-upload').on('click', function(e) {
        e.preventDefault();
        Metro.dialog.open('#upload-file-dialog');
    });
    
    $('#confirm-upload').on('click', function() {
        var formData = new FormData($('#upload-form')[0]);
        formData.append('folder_id', currentFolderId);
        formData.append('_csrf', csrfToken);
    
        // Показываем индикатор загрузки
        showLoadingIndicator();
    
        $.ajax({
            url: window.baseUrl + '/documents/upload', // URL нашего нового действия!
            type: 'POST',
            data: formData,
            processData: false, // Важно для FormData
            contentType: false, // Важно для FormData
            success: function(response) {
                if (response.success) {
                    Metro.dialog.close('#upload-file-dialog');
                    Metro.notify.create('Файлы загружены успешно', 'Успех', {cls: 'success'});
    
                    // ОБНОВЛЯЕМ СОДЕРЖИМОЕ ТЕКУЩЕЙ ПАПКИ
                    refreshCurrentFolder();
    
                } else {
                    var errorMessage = 'Ошибка загрузки';
                    if (response.errors) {
                        errorMessage += ': ' + response.errors.join('; ');
                    } else if (response.message) {
                        errorMessage = response.message;
                    }
                    Metro.notify.create(errorMessage, 'Ошибка', {cls: 'alert'});
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Upload error:', textStatus, errorThrown, jqXHR.responseText);
                Metro.notify.create('Ошибка сети или сервера при загрузке', 'Ошибка', {cls: 'alert'});
            },
            complete: function() {
                hideLoadingIndicator();
                // Очищаем форму после загрузки (успешной или нет)
                $('#upload-form')[0].reset();
            }
        });
    });
    
    // Переименование папки
    // $('#btn-edit').on('click', function(e) {
    //     e.preventDefault();
    //     var selected = $('.folder-item.selected');
    //     if (selected.length === 0) {
    //         Metro.notify.create('Выберите папку для редактирования', 'Ошибка', {cls: 'warning'});
    //         return;
    //     }
    //
    //     var folderId = selected.data('id');
    //     var folderName = selected.data('name');
    //    
    //     $('#rename-folder-id').val(folderId);
    //     $('#rename-folder-name').val(folderName);
    //     Metro.dialog.open('#rename-folder-dialog');
    // });
    $('#btn-edit').on('click', function(e) {
        e.preventDefault();
        
        var selectedFolder = $('.folder-item.selected');
        var selectedFile = $('.file-item.selected');
        
        if (selectedFolder.length === 1) {
            // Редактирование папки (существующий код)
            var folderId = selectedFolder.data('id');
            var folderName = selectedFolder.data('name');
            
            $('#rename-folder-id').val(folderId);
            $('#rename-folder-name').val(folderName);
            Metro.dialog.open('#rename-folder-dialog');
        } 
        else if (selectedFile.length === 1) {
            // Редактирование файла (новый код)
            var fileId = selectedFile.data('id');
            var fileName = selectedFile.data('name');
            
            $('#rename-file-id').val(fileId);
            $('#rename-file-name').val(fileName);
            Metro.dialog.open('#rename-file-dialog');
        }
        else {
            Metro.notify.create('Выберите один файл или папку для редактирования', 'Ошибка', {cls: 'warning'});
        }
    });
    
    $('#confirm-rename-folder').on('click', function() {
        var folderId = $('#rename-folder-id').val();
        var newName = $('#rename-folder-name').val().trim();
        
        if (!newName) {
            Metro.notify.create('Введите новое название папки', 'Ошибка', {cls: 'warning'});
            return;
        }
    
        $.post(renameFolderUrl, {
            folder_id: folderId,
            new_name: newName,
            _csrf: csrfToken
        }, function(response) {
            if (response.success) {
                Metro.dialog.close('#rename-folder-dialog');
                Metro.notify.create('Папка переименована', 'Успех', {cls: 'success'});
                
                // Обновляем имя папки в таблице без перезагрузки
                updateFolderNameInTable(folderId, newName);
                
            } else {
                Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 
                    'Ошибка', {cls: 'alert'});
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error('Rename folder error:', textStatus, errorThrown);
            Metro.notify.create('Ошибка сервера при переименовании папки', 'Ошибка', {cls: 'alert'});
        });
    });
    
    $('#btn-delete').on('click', function(e) {
        e.preventDefault();
        
        var selectedFolder = $('.folder-item.selected');
        var selectedFile = $('.file-item.selected');
        
        if (selectedFolder.length === 1) {
            // Удаление папки (существующий код)
            var folderId = selectedFolder.data('id');
            var folderName = selectedFolder.data('name');
            
            if (confirm('Вы уверены, что хотите удалить папку "' + folderName + '"?')) {
                $.post(window.deleteFolderUrl, {
                    folder_id: folderId,
                    _csrf: window.csrfToken
                }, function(response) {
                    if (response.success) {
                        Metro.notify.create('Папка удалена', 'Успех', {cls: 'success'});
                        selectedFolder.remove();
                        updateFolderStats();
                        checkIfEmpty();
                    } else {
                        Metro.notify.create('Ошибка: ' + response.message, 'Ошибка', {cls: 'alert'});
                    }
                });
            }
        } 
        else if (selectedFile.length === 1) {
            // Удаление файла (новый код)
            var fileId = selectedFile.data('id');
            var fileName = selectedFile.data('name');
            
            $('#delete-file-id').val(fileId);
            $('#delete-file-name').text(fileName);
            Metro.dialog.open('#delete-file-dialog');
        }
        else {
            Metro.notify.create('Выберите один файл или папку для удаления', 'Ошибка', {cls: 'warning'});
        }
    });
    
    $('#confirm-rename-file').on('click', function() {
        var fileId = $('#rename-file-id').val();
        var newName = $('#rename-file-name').val().trim();
        
        if (!newName) {
            Metro.notify.create('Введите новое название файла', 'Ошибка', {cls: 'warning'});
            return;
        }
    
        $.post(renameFileUrl, {
            file_id: fileId,
            new_name: newName,
            _csrf: csrfToken
        }, function(response) {
            if (response.success) {
                Metro.dialog.close('#rename-file-dialog');
                Metro.notify.create('Файл переименован', 'Успех', {cls: 'success'});
                
                // Обновляем имя файла в таблице
                updateFileNameInTable(fileId, newName);
            } else {
                Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 
                    'Ошибка', {cls: 'alert'});
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error('Rename file error:', textStatus, errorThrown);
            Metro.notify.create('Ошибка сервера при переименовании файла', 'Ошибка', {cls: 'alert'});
        });
    });

    // Обработчик подтверждения удаления файла
    $('#confirm-delete-file').on('click', function() {
        var fileId = $('#delete-file-id').val();
        var selectedElement = $('.file-item[data-id="' + fileId + '"]');
        
        $.post(deleteFileUrl, {
            file_id: fileId,
            _csrf: csrfToken
        }, function(response) {
            if (response.success) {
                Metro.dialog.close('#delete-file-dialog');
                Metro.notify.create('Файл удален', 'Успех', {cls: 'success'});
                
                // Удаляем файл из таблицы
                selectedElement.remove();
                updateFolderStats();
                checkIfEmpty();
            } else {
                Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 
                    'Ошибка', {cls: 'alert'});
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error('Delete file error:', textStatus, errorThrown);
            Metro.notify.create('Ошибка сервера при удалении файла', 'Ошибка', {cls: 'alert'});
        });
    });
    
    
    
    // Поиск
    $('#btn-search').on('click', function() {
        var searchTerm = $('#search-input').val().trim();
        var minLength = parseInt($('#search-input').data('min-length'));
        
        if (searchTerm.length < minLength) {
            Metro.notify.create('Введите минимум ' + minLength + ' символа', 
                'Ошибка', {cls: 'warning'});
            return;
        }
        
        // Реализация поиска
        performSearch(searchTerm);
    });

    // Сортировка
    $('#sort-select').on('change', function() {
        var sortType = $(this).val();
        performSort(sortType);
    });

    // Буфер обмена - вырезание, копирование, вставка
    $('#btn-cut').on('click', function(e) {
        e.preventDefault();
        var selected = $('.selected');
        if (selected.length === 0) {
            Metro.notify.create('Выберите элемент для вырезания', 'Ошибка', {cls: 'warning'});
            return;
        }
        
        cutToClipboard(selected);
    });

    $('#btn-copy').on('click', function(e) {
        e.preventDefault();
        var selected = $('.selected');
        if (selected.length === 0) {
            Metro.notify.create('Выберите элемент для копирования', 'Ошибка', {cls: 'warning'});
            return;
        }
        
        copyToClipboard(selected);
    });
    
    $('#btn-paste').on('click', function(e) {
        e.preventDefault();
        
        // Показываем индикатор загрузки
        showLoadingIndicator();
        
        $.post(window.baseUrl + '/documents/paste', {
            target_folder_id: window.currentFolderId,
            _csrf: window.csrfToken
        }, function(response) {
            hideLoadingIndicator();
            
            if (response.success) {
                Metro.notify.create('Элементы успешно вставлены', 'Успех', {cls: 'success'});
                
                // Обновляем содержимое текущей папки
                refreshCurrentFolder();
                
                // Очищаем буфер после успешной вставки
                $('#btn-paste').addClass('disabled').removeAttr('title');
                
            } else {
                Metro.notify.create('Ошибка при вставке: ' + response.message, 'Ошибка', {cls: 'alert'});
            }
        }).fail(function() {
            hideLoadingIndicator();
            Metro.notify.create('Ошибка сервера при вставке', 'Ошибка', {cls: 'alert'});
        });
    });

    // Обработка Enter в поле поиска
    $('#search-input').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btn-search').click();
        }
    });
    
    // Контекстное меню (дополнительная функция)
    $(document).on('contextmenu', '.explorer-table-row', function(e) {
        e.preventDefault();
        // Можно добавить контекстное меню здесь
        Metro.notify.create('Контекстное меню для: ' + $(this).data('name'), 'Инфо', {cls: 'info'});
    });
    
    $(document).on('click', '.breadcrumb-link', function() {
        // var folderId = $(this).data('folder-id');
            var folderId = $(this).data('folder-id');
        var folderName = $(this).data('folder-name');
        loadFolderContent(folderId, folderName);
    });
    
    // $('#btn-properties').on('click', function(e) {
    //     e.preventDefault();
    //    
    //     var selectedFolder = $('.folder-item.selected');
    //     var selectedFile = $('.file-item.selected');
    //    
    //     if (selectedFolder.length > 0) {
    //         // Свойства каталога
    //         var folderId = selectedFolder.data('id');
    //         loadFolderProperties(folderId);
    //     } else if (selectedFile.length > 0) {
    //         // Свойства файла
    //         var fileId = selectedFile.data('id');
    //         loadFileProperties(fileId);
    //     } else {
    //         Metro.notify.create('Выберите каталог или файл для просмотра свойств', 'Ошибка', {cls: 'warning'});
    //     }
    // });
    $('#btn-properties').off('click').on('click', handleProperties);
    
    // Горячие клавиши
    $(document).on('keydown', function(e) {
        // Ctrl+C - Копировать
        if (e.ctrlKey && e.keyCode === 67) {
            e.preventDefault();
            var selected = $('.selected');
            if (selected.length > 0) {
                copyToClipboard(selected);
            }
        }
        
        // Ctrl+X - Вырезать
        if (e.ctrlKey && e.keyCode === 88) {
            e.preventDefault();
            var selected = $('.selected');
            if (selected.length > 0) {
                cutToClipboard(selected);
            }
        }
        
        // Ctrl+V - Вставить
        if (e.ctrlKey && e.keyCode === 86) {
            e.preventDefault();
            if (window.clipboard.items.length > 0) {
                pasteFromClipboard();
            }
        }
    });
    
    // Обработка двойного клика по файлу для открытия свойств
    $(document).on('dblclick', '.file-item', function() {
        var fileId = $(this).data('id');
        var fileName = $(this).data('name').toLowerCase();
        var fileExtension = fileName.split('.').pop().toLowerCase();
        
        var fileType = getFileType(fileExtension);
        
        switch (fileType) {
            case 'image':
                openImageModal(fileId);
                break;
            case 'video':
                openVideoModal(fileId);
                break;
            case 'audio':
                openAudioModal(fileId);
                break;
            case 'document':
            case 'archive':
            case 'code':
            case 'unknown':
            default:
                // Для всех остальных типов файлов открываем свойства
                loadFileProperties(fileId);
                break;
        }
    });
});

function loadFileProperties(fileId) {
    var config = $('#app-config');
    
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    $.get(config.data('file-properties-url'), {
        id: fileId,
        _csrf: config.data('csrf-token')
    }, function(html) {
        hideLoadingIndicator();
        
        // Создаем модальное окно для свойств
        Metro.dialog.create({
            title: 'Свойства файла',
            content: html,
            width: 500,
            clsDialog: 'file-properties-dialog',
            overlay: true,
            overlayClickClose: false,
            actions: [
                {
                    caption: 'Закрыть',
                    cls: 'js-dialog-close',
                    onclick: function() {
                        Metro.dialog.close('#file-properties-dialog');
                    }
                }
            ]
        });
        
    }).fail(function() {
        hideLoadingIndicator();
        Metro.notify.create('Ошибка загрузки свойств файла', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для обновления содержимого папки после операций
function refreshCurrentFolder() {
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    $.ajax({
        url: window.getFolderContentUrl,
        type: 'GET',
        data: {
            folder_id: window.currentFolderId,
            _csrf: window.csrfToken
        },
        success: function(response) {
            if (response.success) {
                // Обновляем содержимое страницы
                updatePageContent(response, window.currentFolderId, window.currentFolderName);
            } else {
                Metro.notify.create('Ошибка обновления: ' + response.message, 'Ошибка', {cls: 'alert'});
            }
        },
        error: function(xhr, status, error) {
            Metro.notify.create('Ошибка сервера: ' + error, 'Ошибка', {cls: 'alert'});
        },
        complete: function() {
            hideLoadingIndicator();
        }
    });
}

// Функция загрузки свойств каталога
function loadFolderProperties(folderId) {
    var config = $('#app-config');
    $.get(config.data('folder-properties-url'), {
        id: folderId,
        _csrf: config.data('csrf-token')
    }, function(data) {
        $('#folder-properties-content').html(data);
        Metro.dialog.open('#folder-properties-dialog');
    }).fail(function() {
        Metro.notify.create('Ошибка загрузки свойств каталога', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для открытия модального окна с изображением
function openImageModal(fileId) {
    // Формируем URL для просмотра изображения
    var imageUrl = window.baseUrl + '/documents/view-image?id=' + fileId;
    var downloadUrl = window.baseUrl + '/documents/download-file?id=' + fileId;

    // Создаем элементы DOM динамически
    var overlay = $('<div>').addClass('image-modal-overlay').css({
        'position': 'fixed',
        'top': '0',
        'left': '0',
        'right': '0',
        'bottom': '0',
        'background': 'rgba(0,0,0,0.8)',
        'z-index': '10000',
        'display': 'flex',
        'align-items': 'center',
        'justify-content': 'center'
    });

    var container = $('<div>').addClass('image-modal-container').css({
        'background': 'white',
        'padding': '20px',
        'border-radius': '8px',
        'max-width': '90vw',
        'max-height': '90vh',
        'overflow': 'auto'
    });

    var header = $('<div>').addClass('image-modal-header').css({
        'display': 'flex',
        'justify-content': 'space-between',
        'align-items': 'center',
        'margin-bottom': '15px'
    });

    var title = $('<h4>').css({'margin': '0'}).text('Просмотр изображения');
    
    var closeButton = $('<button>').addClass('image-modal-close').css({
        'background': 'none',
        'border': 'none',
        'font-size': '24px',
        'cursor': 'pointer',
        'color': '#666'
    }).text('×');

    var content = $('<div>').addClass('image-modal-content').css({
        'text-align': 'center'
    });

    var image = $('<img>').attr('src', imageUrl).css({
        'max-width': '100%',
        'max-height': '70vh',
        'display': 'block',
        'margin': '0 auto'
    });

    var actions = $('<div>').addClass('image-modal-actions').css({
        'margin-top': '15px',
        'text-align': 'center'
    });

    var downloadLink = $('<a>').attr({
        'href': downloadUrl,
        'download': ''
    }).addClass('button primary').css({
        'margin-right': '10px',
        'text-decoration': 'none'
    }).html('<span class="mif-download"></span> Скачать оригинал');

    var closeBtn = $('<button>').addClass('button image-modal-close-btn').text('Закрыть');

    // Собираем структуру
    header.append(title).append(closeButton);
    content.append(image);
    actions.append(downloadLink).append(closeBtn);
    container.append(header).append(content).append(actions);
    overlay.append(container);

    // Добавляем модальное окно в body
    $('body').append(overlay);

    // Добавляем обработчики событий для закрытия
    closeButton.on('click', function() {
        overlay.remove();
    });

    closeBtn.on('click', function() {
        overlay.remove();
    });

    // Закрытие по клику на overlay
    overlay.on('click', function(e) {
        if (e.target === this) {
            $(this).remove();
        }
    });

    // Закрытие по клавише ESC
    $(document).on('keydown.imageModal', function(e) {
        if (e.key === 'Escape') {
            overlay.remove();
            $(document).off('keydown.imageModal');
        }
    });

    // Предзагрузка изображения для плавного отображения
    var preloadImage = new Image();
    preloadImage.onload = function() {
        image.css('opacity', 1);
    };
    preloadImage.src = imageUrl;
}

// Функция для открытия модального окна с видео
function openVideoModal(fileId) {
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    // Получаем информацию о файле
    $.get(window.baseUrl + '/documents/get-file-info', {
        id: fileId,
        _csrf: window.csrfToken
    }, function(response) {
        if (response.success) {
            // Формируем URL для видео
            var videoUrl = window.baseUrl + '/documents/view-video?id=' + fileId;
            
            // Загружаем шаблон видеоплеера
            $.get(window.baseUrl + '/documents/get-video-player', {
                id: fileId,
                video_url: videoUrl,
                _csrf: window.csrfToken
            }, function(html) {
                hideLoadingIndicator();
                
                // Создаем модальное окно для видео
                Metro.dialog.create({
                    title: 'Просмотр видео: ' + response.original_name,
                    content: html,
                    width: 800,
                    maxHeight: '90vh',
                    clsDialog: 'video-dialog',
                    overlay: true,
                    overlayClickClose: false,
                    actions: [
                        {
                            caption: 'Закрыть',
                            cls: 'js-dialog-close',
                            onclick: function() {
                                Metro.dialog.close('#video-dialog');
                            }
                        }
                    ]
                });
                
            }).fail(function() {
                hideLoadingIndicator();
                Metro.notify.create('Ошибка загрузки видеоплеера', 'Ошибка', {cls: 'alert'});
            });
            
        } else {
            hideLoadingIndicator();
            Metro.notify.create('Ошибка загрузки информации о файле', 'Ошибка', {cls: 'alert'});
        }
    }).fail(function() {
        hideLoadingIndicator();
        Metro.notify.create('Ошибка сервера', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для открытия модального окна с аудио
function openAudioModal(fileId) {
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    // Получаем информацию о файле
    $.get(window.baseUrl + '/documents/get-file-info', {
        id: fileId,
        _csrf: window.csrfToken
    }, function(response) {
        if (response.success) {
            // Формируем URL для аудио
            var audioUrl = window.baseUrl + '/documents/view-audio?id=' + fileId;
            
            // Загружаем шаблон аудиоплеера
            $.get(window.baseUrl + '/documents/get-audio-player', {
                id: fileId,
                audio_url: audioUrl,
                _csrf: window.csrfToken
            }, function(html) {
                hideLoadingIndicator();
                
                // Создаем модальное окно для аудио
                Metro.dialog.create({
                    title: 'Прослушивание: ' + response.original_name,
                    content: html,
                    width: 500,
                    maxHeight: '80vh',
                    clsDialog: 'audio-dialog',
                    overlay: true,
                    overlayClickClose: false,
                    actions: [
                        {
                            caption: 'Закрыть',
                            cls: 'js-dialog-close',
                            onclick: function() {
                                Metro.dialog.close('#audio-dialog');
                            }
                        }
                    ]
                });
                
            }).fail(function() {
                hideLoadingIndicator();
                Metro.notify.create('Ошибка загрузки аудиоплеера', 'Ошибка', {cls: 'alert'});
            });
            
        } else {
            hideLoadingIndicator();
            Metro.notify.create('Ошибка загрузки информации о файле', 'Ошибка', {cls: 'alert'});
        }
    }).fail(function() {
        hideLoadingIndicator();
        Metro.notify.create('Ошибка сервера', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для определения типа файла
function getFileType(fileExtension) {
    var extension = fileExtension.toLowerCase();
    
    var imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'tiff', 'svg'];
    var videoExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv', 'm4v', '3gp'];
    var audioExtensions = ['mp3', 'wav', 'ogg', 'm4a', 'flac', 'aac', 'wma'];
    var documentExtensions = ['txt', 'doc', 'docx', 'pdf', 'xls', 'xlsx', 'ppt', 'pptx'];
    var archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];
    var codeExtensions = ['html', 'css', 'js', 'php', 'xml', 'json', 'py', 'java', 'cpp'];
    
    if (imageExtensions.includes(extension)) {
        return 'image';
    } else if (videoExtensions.includes(extension)) {
        return 'video';
    } else if (audioExtensions.includes(extension)) {
        return 'audio';
    } else if (documentExtensions.includes(extension)) {
        return 'document';
    } else if (archiveExtensions.includes(extension)) {
        return 'archive';
    } else if (codeExtensions.includes(extension)) {
        return 'code';
    } else {
        return 'unknown';
    }
}

// Функция для получения человекочитаемого типа файла
function getFileTypeName(fileExtension) {
    var type = getFileType(fileExtension);
    var typeNames = {
        'image': 'Изображение',
        'video': 'Видео',
        'audio': 'Аудио',
        'document': 'Документ',
        'archive': 'Архив',
        'code': 'Код',
        'unknown': 'Файл'
    };
    return typeNames[type] || 'Файл';
}


// Функция для закрытия всех модальных окон
function closeAllModals() {
    $('.dialog').hide();
    $('.dialog-overlay').remove();
}


// Вспомогательная функция для получения имени файла из таблицы
function getFileNameFromTable(fileId) {
    var fileRow = $('.file-item[data-id="' + fileId + '"]');
    if (fileRow.length) {
        return fileRow.data('name');
    }
    return '';
}

// Функция для закрытия модального окна
function closeImageModal() {
    $('#simple-image-dialog').remove();
}

// Функция для загрузки содержимого папки через AJAX
function loadFolderContent(folderId, folderName) {
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    $.ajax({
        url: window.getFolderContentUrl,
        type: 'GET',
        data: {
            folder_id: folderId,
            _csrf: window.csrfToken
        },
        success: function(response) {
            if (response.success) {
                // Обновляем содержимое страницы
                updatePageContent(response, folderId, folderName);
                
                // Инициализируем историю если не существует
                window.folderHistory = window.folderHistory || [];
                
                // Добавляем в историю (проверяем, чтобы не дублировать)
                var lastFolder = window.folderHistory[window.folderHistory.length - 1];
                if (!lastFolder || lastFolder.id !== folderId) {
                    safePushToHistory(folderId, folderName); // Используем безопасное добавление
                }
                
                // Обновляем URL без перезагрузки
                updateBrowserUrl(folderId);
                
            } else {
                Metro.notify.create('Ошибка загрузки папки: ' + response.message, 'Ошибка', {cls: 'alert'});
            }
        },
        error: function(xhr, status, error) {
            Metro.notify.create('Ошибка сервера: ' + error, 'Ошибка', {cls: 'alert'});
            console.error('AJAX Error:', status, error);
        },
        complete: function() {
            hideLoadingIndicator();
        }
    });
}

// Функция для обновления содержимого страницы
function updatePageContent(response, folderId, folderName) {
    // Обновляем заголовок
    document.title = 'Документы - ' + folderName;
    
    // Обновляем хлебные крошки
    updateBreadcrumbs(response.breadcrumbs, folderName);
    
    // Обновляем таблицу
    updateTableContent(response.folders, response.files);
    
    // Обновляем статистику
    updateFolderStats(response.folders.length, response.files.length);
    
    // Обновляем текущую папку
    window.currentFolderId = folderId;
    window.currentFolderName = folderName;
    
    checkPasteAvailability();
}

// При операциях с буфером
function updateClipboardUI() {
    var pasteButton = $('#btn-paste');
    if (response.success && response.has_content) {
        pasteButton.removeClass('disabled');
        var operation = response.operation === 'copy' ? 'Копирование' : 'Перемещение';
        pasteButton.attr('title', operation + ': ' + response.item_name);
    } else {
        pasteButton.addClass('disabled').removeAttr('title');
    }
}

// Функция для обновления хлебных крошек
function updateBreadcrumbs(breadcrumbs, currentFolderName) {
    var breadcrumbsHtml = '<span class="path-label">Путь:</span>';
    
    breadcrumbs.forEach(function(crumb, index) {
        if (index === breadcrumbs.length - 1) {
            breadcrumbsHtml += '<span class="current-folder">' + escapeHtml(crumb.name) + '</span>';
        } else {
            breadcrumbsHtml += '<a href="javascript:void(0)" class="breadcrumb-link" ' +
                'data-folder-id="' + crumb.id + '" ' +
                'data-folder-name="' + escapeHtml(crumb.name) + '">' +
                escapeHtml(crumb.name) + '</a>' +
                '<span class="breadcrumb-separator">/</span>';
        }
    });
    
    $('.breadcrumbs').html(breadcrumbsHtml);
    
    // Привязываем обработчики событий к новым хлебным крошкам
    bindBreadcrumbEvents();
}

// Функция для привязки событий к хлебным крошкам
function bindBreadcrumbEvents() {
    $('.breadcrumb-link').off('click').on('click', function() {
        var folderId = $(this).data('folder-id');
        var folderName = $(this).data('folder-name');
        loadFolderContent(folderId, folderName);
    });
}

// Функция для обновления таблицы
function updateTableContent(folders, files) {
    var container = $('.explorer-table-container');
    
    if (folders.length === 0 && files.length === 0) {
        // Показываем сообщение о пустой папке
        var emptyHtml = '<div class="empty-folder-container" style="display: flex; align-items: center; justify-content: center; height: 300px;">' +
            '<div class="empty-folder-message" style="text-align: center;">' +
            '<span class="mif-folder-open" style="font-size: 64px; color: #ccc; display: block; margin-bottom: 16px;"></span>' +
            '<h3 style="margin: 0 0 8px 0; color: #666; font-weight: 400;">Папка пуста</h3>' +
            '<p style="margin: 0; color: #999; font-size: 14px;">Добавьте файлы или создайте подпапки</p>' +
            '</div>' +
            '</div>';
        
        container.html(emptyHtml);
    } else {
        // Показываем таблицу с содержимым
        var tableHtml = '<table class="explorer-table" style="width: 100%; border-collapse: collapse;">' +
            '<thead>' +
            '<tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">' +
            '<th style="padding: 8px; text-align: left; width: 40%;">Название</th>' +
            '<th style="padding: 8px; text-align: left; width: 15%;">Размер</th>' +
            '<th style="padding: 8px; text-align: left; width: 15%;">Тип</th>' +
            '<th style="padding: 8px; text-align: left; width: 15%;">Дата изменения</th>' +
            '<th style="padding: 8px; text-align: left; width: 15%;">Создатель</th>' +
            '</tr>' +
            '</thead>' +
            '<tbody>';
        
        // Добавляем папки
        folders.forEach(function(folder) {
            tableHtml += '<tr class="folder-item explorer-table-row" ' +
                'data-id="' + folder.id + '" ' +
                'data-name="' + escapeHtml(folder.name) + '" ' +
                'style="cursor: pointer; border-bottom: 1px solid #eee;">' +
                '<td style="padding: 8px;">' +
                '<div style="display: flex; align-items: center; gap: 8px;">' +
                '<span class="mif-folder" style="font-size: 20px; color: #ffb900;"></span>' +
                '<span class="item-name">' + escapeHtml(folder.name) + '</span>' +
                '</div>' +
                '</td>' +
                '<td style="padding: 8px; color: #666;">Папка с файлами</td>' +
                '<td style="padding: 8px; color: #666;">Папка</td>' +
                '<td style="padding: 8px; color: #666;">' + formatDate(folder.created_at) + '</td>' +
                '<td style="padding: 8px; color: #666;">' + (folder.created_by || 'Система') + '</td>' +
                '</tr>';
        });
        
        // Добавляем файлы
        files.forEach(function(file) {
            tableHtml += '<tr class="file-item explorer-table-row" ' +
                'data-id="' + file.id + '" ' +
                'data-name="' + escapeHtml(file.name) + '" ' +
                'style="cursor: pointer; border-bottom: 1px solid #eee;">' +
                '<td style="padding: 8px;">' +
                '<div style="display: flex; align-items: center; gap: 8px;">' +
                '<span class="mif-file-text" style="font-size: 20px; color: #0078d7;"></span>' +
                '<span class="item-name">' + escapeHtml(file.name) + '</span>' +
                '</div>' +
                '</td>' +
                '<td style="padding: 8px; color: #666;">' + file.formatted_size + '</td>' +
                '<td style="padding: 8px; color: #666;">' + file.extension.toUpperCase() + ' файл</td>' +
                '<td style="padding: 8px; color: #666;">' + formatDate(file.created_at) + '</td>' +
                '<td style="padding: 8px; color: #666;">' + (file.created_by || 'Неизвестно') + '</td>' +
                '</tr>';
        });
        
        tableHtml += '</tbody></table>';
        container.html(tableHtml);
        bindTableEvents();
    }
    
    updateFolderStats(folders.length, files.length);
}

// Функция для обновления URL браузера
function updateBrowserUrl(folderId) {
    // Создаем URL с правильным форматом параметров для Yii2
    var newUrl = window.baseUrl + '/documents/index?folder_id=' + folderId;
    
    // Используем replaceState вместо pushState для избежания дублирования в истории
    window.history.replaceState({folderId: folderId}, '', newUrl);
}

// Функции-помощники
function escapeHtml(text) {
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function formatDate(dateString) {
    
    // var date = new Date(dateString);
    // return date.toLocaleDateString('ru-RU');
    
    if (!dateString) return 'Не указано';
    
    let date;
    
    if (/^\d+$/.test(dateString)) {
        date = new Date(parseInt(dateString) * 1000);
    } else {
        date = new Date(dateString);
    }
    
    if (isNaN(date.getTime())) {
        console.warn('Invalid date:', dateString);
        return 'Неверная дата';
    }
    
    return date.toLocaleDateString('ru-RU');
}

function showLoadingIndicator() {
    $('.explorer-table-container').append(
        '<div class="loading-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.8); display: flex; align-items: center; justify-content: center; z-index: 1000;">' +
        '<span class="mif-spinner mif-3x mif-spin" style="color: #0078d7;"></span>' +
        '</div>'
    );
}

function hideLoadingIndicator() {
    $('.loading-overlay').remove();
}

// Обработка кнопки "Назад" браузера
window.addEventListener('popstate', function(event) {
    if (event.state && event.state.folderId) {
        // Инициализируем историю если не существует
        window.folderHistory = window.folderHistory || [];
        
        // Находим информацию о папке в истории
        var folderInfo = window.folderHistory.find(function(item) {
            return item.id == event.state.folderId;
        });
        
        if (folderInfo) {
            loadFolderContent(folderInfo.id, folderInfo.name);
        } else {
            // Если не нашли в истории, загружаем напрямую
            loadFolderContent(event.state.folderId, 'Загрузка...');
        }
    }
});

// Безопасное добавление в историю
function safePushToHistory(folderId, folderName) {
    window.folderHistory = window.folderHistory || [];
    
    // Проверяем, не является ли эта папка уже последней в истории
    if (window.folderHistory.length > 0) {
        var lastItem = window.folderHistory[window.folderHistory.length - 1];
        if (lastItem.id === folderId) {
            return; // Не добавляем дубликаты
        }
    }
    
    // Добавляем в историю
    window.folderHistory.push({
        id: folderId,
        name: folderName
    });
    
    // Ограничиваем размер истории (например, последние 50 папок)
    if (window.folderHistory.length > 50) {
        window.folderHistory.shift(); // Удаляем самую старую запись
    }
}

// Функция для обновления имени папки в таблице
function updateFolderNameInTable(folderId, newName) {
    var folderRow = $('.folder-item[data-id="' + folderId + '"]');
    
    if (folderRow.length) {
        // Экранируем специальные символы для data-атрибута
        var escapedName = $('<div>').text(newName).html();
        folderRow.attr('data-name', escapedName);
        
        // Безопасное обновление текста
        folderRow.find('.item-name').text(newName);
        
        if (window.currentFolderId == folderId) {
            updateBreadcrumbsCurrentFolder(newName);
        }
    }
}

// Функция для обновления текущей папки в хлебных крошках
function updateBreadcrumbsCurrentFolder(newName) {
    var currentCrumb = $('.breadcrumbs .current-folder');
    if (currentCrumb.length) {
        currentCrumb.text(newName);
    }
    
    // Также обновляем title страницы
    document.title = 'Документы - ' + newName;
}

function closeAllDialogs() {
    $('.dialog[data-role="dialog"]').hide();
    $('.dialog-backdrop').remove();
}

// Функция для удаления папки
function deleteFolder(folderId, selectedElement) {
    $.post(window.deleteFolderUrl, {
        folder_id: folderId,
        _csrf: window.csrfToken
    }, function(response) {
        if (response.success) {
            Metro.notify.create('Папка удалена', 'Успех', {cls: 'success'});
            
            // Правильное закрытие диалога в Metro 4
            var currentDialog = $('.dialog.show[data-role="dialog"]');
            if (currentDialog.length) {
                Metro.dialog.close(currentDialog);
            }
            
            // Удаляем папку из таблицы
            selectedElement.remove();
            
            // Обновляем статистику
            updateFolderStats();
            
            // Проверяем, не пустая ли теперь папка
            checkIfEmpty();
            
        } else {
            Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 
                'Ошибка', {cls: 'alert'});
            
            if (response.message && response.message.includes('не пуста')) {
                Metro.dialog.create({
                    title: 'Ошибка удаления',
                    content: response.message + '\\n\\nДля удаления папки сначала удалите все её содержимое.',
                    actions: [
                        {
                            caption: 'OK',
                            cls: 'js-dialog-close'
                        }
                    ]
                });
            }
        }
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('Delete folder error:', textStatus, errorThrown);
        Metro.notify.create('Ошибка сервера при удалении папки', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для добавления новой папки в таблицу
function addNewFolderToTable(folderId, folderName) {
    // Находим tbody таблицы
    var \$tbody = $('.explorer-table tbody');
    
    // Создаем HTML для новой строки папки
    var newRowHtml = '<tr class="folder-item explorer-table-row" ' +
        'data-id="' + folderId + '" ' +
        'data-name="' + folderName + '" ' +
        'style="cursor: pointer; border-bottom: 1px solid #eee;">' +
        '<td style="padding: 8px;">' +
        '<div style="display: flex; align-items: center; gap: 8px;">' +
        '<span class="mif-folder" style="font-size: 20px; color: #ffb900;"></span>' +
        '<span class="item-name">' + folderName + '</span>' +
        '</div>' +
        '</td>' +
        '<td style="padding: 8px; color: #666;">Папка с файлами</td>' +
        '<td style="padding: 8px; color: #666;">Папка</td>' +
        '<td style="padding: 8px; color: #666;">' + 
        new Date().toLocaleDateString('ru-RU') + 
        '</td>' +
        '<td style="padding: 8px; color: #666;">' + 
        '{$currentUser->username}' + 
        '</td>' +
        '</tr>';

    // Добавляем новую папку в начало таблицы (перед файлами)
    var \$firstFile = \$tbody.find('.file-item').first();
    
    if (\$firstFile.length) {
        \$firstFile.before(newRowHtml);
    } else {
        // Если файлов нет, добавляем в конец
        \$tbody.append(newRowHtml);
    }

    // Удаляем сообщение "Папка пуста", если оно есть
    \$tbody.find('td[colspan="5"]').closest('tr').remove();

    // Привязываем события к новой строке
    bindTableEvents();
}

// Функция для обновления статистики
function updateFolderStats() {
    var folderCount = $('.folder-item').length;
    var fileCount = $('.file-item').length;
    var totalCount = folderCount + fileCount;
    
    $('.stats-label').html(
        'Папок: ' + folderCount + ' | ' +
        'Файлов: ' + fileCount + ' | ' +
        'Всего объектов: ' + totalCount
    );
}

// Функция для проверки пустой папки
function checkIfEmpty() {
    var folderCount = $('.folder-item').length;
    var fileCount = $('.file-item').length;
    var container = $('.explorer-table-container');
    
    if (folderCount === 0 && fileCount === 0) {
        var emptyHtml = '<div class="empty-folder-container" style="display: flex; align-items: center; justify-content: center; height: 300px;">' +
            '<div class="empty-folder-message" style="text-align: center;">' +
            '<span class="mif-folder-open" style="font-size: 64px; color: #ccc; display: block; margin-bottom: 16px;"></span>' +
            '<h3 style="margin: 0 0 8px 0; color: #666; font-weight: 400;">Папка пуста</h3>' +
            '<p style="margin: 0; color: #999; font-size: 14px;">Добавьте файлы или создайте подпапки</p>' +
            '</div>' +
            '</div>';
        
        container.html(emptyHtml);
    }
}

// Функция для привязки событий к таблице
function bindTableEvents() {
    // Выделение элементов в таблице
    $('.explorer-table-row').off('click').on('click', function(e) {
        e.stopPropagation();
        $('.explorer-table-row').removeClass('selected');
        $(this).addClass('selected');
    });

    // Двойной клик по папке
    $('.folder-item').off('dblclick').on('dblclick', function() {
        var folderId = $(this).data('id');
        // window.location.href = baseUrl + '/documents/index?folder_id=' + folderId;
        loadFolderContent(folderId);
    });
}

// Функции для реализации
function performSearch(term) {
    Metro.notify.create('Поиск: ' + term, 'Поиск', {cls: 'info'});
    // Здесь будет AJAX запрос для поиска
}

function performSort(type) {
    var sortText = $('#sort-select option:selected').text();
    Metro.notify.create('Сортировка: ' + sortText, 'Сортировка', {cls: 'info'});
    // Здесь будет логика сортировки
}

// Функция вырезания в буфер обмена
// Функция вырезания в буфер обмена - ИСПРАВЛЕННАЯ
function cutToClipboard(items) {
    var itemId = items.first().data('id');
    var itemType = items.first().hasClass('folder-item') ? 'folder' : 'file';
    var itemName = items.first().data('name');
    
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    $.post(window.baseUrl + '/documents/cut', {
        item_id: itemId,
        item_type: itemType,
        _csrf: window.csrfToken
    }, function(response) {
        hideLoadingIndicator();
        
        if (response.success) {
            // Обновляем UI буфера обмена на основе ответа сервера
            $('#btn-paste').removeClass('disabled');
            
            var operationText = response.operation === 'copy' ? 'Копирование' : 'Перемещение';
            $('#btn-paste').attr('title', operationText + ': ' + response.item_name);
            
            // УДАЛЯЕМ ВЫРЕЗАННЫЙ ЭЛЕМЕНТ ИЗ ВИДИМОСТИ СРАЗУ
            items.fadeOut(300, function() {
                $(this).remove();
                updateFolderStats();
                checkIfEmpty();
            });
            
            Metro.notify.create('Вырезано: ' + itemName, 'Буфер обмена', {
                cls: 'success',
                timeout: 2000
            });
        } else {
            Metro.notify.create('Ошибка: ' + response.message, 'Ошибка', {cls: 'alert'});
        }
    }).fail(function() {
        hideLoadingIndicator();
        Metro.notify.create('Ошибка сервера', 'Ошибка', {cls: 'alert'});
    });
}

// Функция для проверки буфера обмена - ИСПРАВЛЕННАЯ
function checkClipboardStatus() {
    $.post(window.baseUrl + '/documents/get-clipboard-info', {
        _csrf: window.csrfToken
    }, function(response) {
        if (response.success && response.has_content) {
            window.clipboard = {
                type: response.operation,
                items: [{
                    id: response.item_id,
                    type: response.item_type,
                    name: response.item_name
                }],
                operation: response.operation
            };
            $('#btn-paste').removeClass('disabled');
        } else {
            window.clipboard = {
                type: null,
                items: [],
                operation: null
            };
            $('#btn-paste').addClass('disabled');
        }
    });
}

// Функция копирования в буфер обмена
function copyToClipboard(items) {
    var itemId = items.first().data('id');
    var itemType = items.first().hasClass('folder-item') ? 'folder' : 'file';
    var itemName = items.first().data('name');
    
    // Показываем индикатор загрузки
    showLoadingIndicator();
    
    $.post(window.baseUrl + '/documents/copy', {
        item_id: itemId,
        item_type: itemType,
        _csrf: window.csrfToken
    }, function(response) {
        hideLoadingIndicator();
        
        if (response.success) {
            // Обновляем буфер обмена на клиенте
            window.clipboard = {
                type: 'copy',
                items: [{
                    id: itemId,
                    type: itemType,
                    name: itemName
                }],
                operation: 'copy'
            };
            
            // Активируем кнопку "Вставить"
            $('#btn-paste').removeClass('disabled');
            
            Metro.notify.create('Скопировано: ' + itemName, 'Буфер обмена', {
                cls: 'success',
                timeout: 2000
            });
        } else {
            Metro.notify.create('Ошибка: ' + response.message, 'Ошибка', {cls: 'alert'});
        }
    }).fail(function() {
        hideLoadingIndicator();
        Metro.notify.create('Ошибка сервера', 'Ошибка', {cls: 'alert'});
    });
}

// Функция вставки из буфера обмена
function pasteFromClipboard() {
    if (window.clipboard.items.length === 0) {
        Metro.notify.create('Буфер обмена пуст', 'Ошибка', {cls: 'warning'});
        return;
    }
    
    var operation = window.clipboard.operation === 'copy' ? 'копирования' : 'перемещения';
    var itemNames = window.clipboard.items.map(function(item) {
        return item.name;
    }).join(', ');
    
    if (confirm('Выполнить ' + operation + ' элементов: ' + itemNames + '?')) {
        // Показываем индикатор загрузки
        showLoadingIndicator();
        
        $.post(window.baseUrl + '/documents/paste', {
            target_folder_id: window.currentFolderId,
            _csrf: window.csrfToken
        }, function(response) {
            hideLoadingIndicator();
            
            if (response.success) {
                Metro.notify.create('Элементы успешно вставлены', 'Успех', {cls: 'success'});
                
                // ОБНОВЛЯЕМ СОДЕРЖИМОЕ ТЕКУЩЕЙ ПАПКИ ПОСЛЕ ВСТАВКИ
                refreshCurrentFolder();
                
                // Очищаем буфер после успешной вставки
                window.clipboard = {
                    type: null,
                    items: [],
                    operation: null
                };
                $('#btn-paste').addClass('disabled').removeAttr('title');
                
            } else {
                Metro.notify.create('Ошибка при вставке: ' + response.message, 'Ошибка', {cls: 'alert'});
            }
        }).fail(function() {
            hideLoadingIndicator();
            Metro.notify.create('Ошибка сервера при вставке', 'Ошибка', {cls: 'alert'});
        });
    }
}

// Функция для проверки возможности вставки
function checkPasteAvailability() {
    $.post(window.baseUrl + '/documents/get-clipboard-info', {
        _csrf: window.csrfToken
    }, function(response) {
        if (response.success && response.has_content) {
            $('#btn-paste').removeClass('disabled');
            
            var operationText = response.operation === 'copy' ? 'Копирование' : 'Перемещение';
            $('#btn-paste').attr('title', operationText + ': ' + response.item_name);
        } else {
            $('#btn-paste').addClass('disabled').removeAttr('title');
        }
    });
}

// Функция для добавления файла в таблицу после загрузки
function addFileToTable(fileData) {
    var tbody = $('.explorer-table tbody');
    
    // Если таблица пустая (показывается сообщение), убираем его
    if (tbody.find('.empty-folder-message').length) {
        tbody.empty();
        
        // Добавляем заголовок таблицы если его нет
        if (!$('.explorer-table thead').length) {
            var theadHtml = '<thead>' +
                '<tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">' +
                '<th style="padding: 8px; text-align: left; width: 40%;">Название</th>' +
                '<th style="padding: 8px; text-align: left; width: 15%;">Размер</th>' +
                '<th style="padding: 8px; text-align: left; width: 15%;">Тип</th>' +
                '<th style="padding: 8px; text-align: left; width: 15%;">Дата изменения</th>' +
                '<th style="padding: 8px; text-align: left; width: 15%;">Создатель</th>' +
                '</tr>' +
                '</thead>';
            $('.explorer-table').prepend(theadHtml);
        }
    }
    
    // HTML для нового файла
    var fileHtml = '<tr class="file-item explorer-table-row" ' +
        'data-id="' + fileData.id + '" ' +
        'data-name="' + escapeHtml(fileData.name) + '" ' +
        'style="cursor: pointer; border-bottom: 1px solid #eee;">' +
        '<td style="padding: 8px;">' +
        '<div style="display: flex; align-items: center; gap: 8px;">' +
        '<span class="mif-file-text" style="font-size: 20px; color: #0078d7;"></span>' +
        '<span class="item-name">' + escapeHtml(fileData.name) + '</span>' +
        '</div>' +
        '</td>' +
        '<td style="padding: 8px; color: #666;">' + fileData.formatted_size + '</td>' +
        '<td style="padding: 8px; color: #666;">' + fileData.extension.toUpperCase() + ' файл</td>' +
        '<td style="padding: 8px; color: #666;">' + formatDate(fileData.created_at) + '</td>' +
        '<td style="padding: 8px; color: #666;">' + (fileData.created_by || 'Неизвестно') + '</td>' +
        '</tr>';
    
    // Добавляем файл в таблицу
    tbody.append(fileHtml);
    
    // Привязываем события к новой строке
    bindTableEvents();
    
    // Обновляем статистику
    updateFolderStats();
}

// Функция для обработки успешной загрузки файлов
function handleFilesUploaded(files) {
    files.forEach(function(file) {
        addFileToTable(file);
    });
    
    Metro.notify.create('Файлы успешно загружены', 'Успех', {cls: 'success'});
}

// Функция для обновления имени файла в таблице
function updateFileNameInTable(fileId, newName) {
    var fileRow = $('.file-item[data-id="' + fileId + '"]');
    
    if (fileRow.length) {
        var escapedName = $('<div>').text(newName).html();
        fileRow.attr('data-name', escapedName);
        fileRow.find('.item-name').text(newName);
        
        // Обновляем расширение в таблице, если оно изменилось
        var extension = newName.split('.').pop().toUpperCase();
        fileRow.find('td:nth-child(3)').text(extension + ' файл');
    }
}

function handleProperties() {
    var selected = $('.explorer-table-row.selected');
    if (!selected.length) {
        Metro.notify.create('Выберите элемент для просмотра свойств', 'Внимание', {cls: 'warning'});
        return;
    }
    
    var isFolder = selected.hasClass('folder-item');
    var id = selected.data('id');
    
    var url = isFolder ? window.baseUrl + '/documents/folder-properties' : window.baseUrl + '/documents/file-properties';
    
    $.get(url, {id: id}, function(html) {
        Metro.dialog.create({
            title: 'Свойства ' + (isFolder ? 'папки' : 'файла'),
            content: html,
            width: 500,
            clsDialog: 'properties-dialog'
        });
    }).fail(function() {
        Metro.notify.create('Ошибка загрузки свойств', 'Ошибка', {cls: 'alert'});
    });
}
JS;



$this->registerJs($js);

// Обновленные CSS стили
$css = <<<CSS
/* Стили для таблицы проводника */

.explorer-wrapper {
    display: flex;
    flex-direction: column;
    height: 70vh;
    min-height: 500px;
    max-height: 800px;
    margin-bottom: 20px;
}

.explorer-table-container {
    flex: 1;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.explorer-table {
    width: 100%;
    border-collapse: collapse;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.explorer-table thead {
    display: table;
    width: 100%;
    table-layout: fixed;
}

.explorer-table th {
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #ddd;
    position: sticky;
    top: 0;
    background: #f5f5f5;
    z-index: 10;
}

.explorer-table-row {
    transition: background-color 0.2s ease;
    position: relative;
}

.explorer-table-row:hover {
    background-color: #f8f9fa !important;
}

.explorer-table-row.selected {
   background-color: #e3f2fd !important;
    box-shadow: inset 0 0 0 2px #2196f3 !important;
}

.explorer-table-row.selected::after,
.explorer-table-row.selected::before {
    display: none;
}


/* Заранее резервируем место для outline */
.explorer-table-row td {
    vertical-align: middle;
    position: relative;
    padding: 8px !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.item-name {
    font-weight: 500;
}

.explorer-table-row {
    height: 40px;
}

.explorer-table th:nth-child(1),
.explorer-table td:nth-child(1) {
    width: 40%;
}

.explorer-table th:nth-child(2),
.explorer-table td:nth-child(2) {
    width: 15%;
}

.explorer-table th:nth-child(3),
.explorer-table td:nth-child(3) {
    width: 15%;
}

.explorer-table th:nth-child(4),
.explorer-table td:nth-child(4) {
    width: 15%;
}

.explorer-table th:nth-child(5),
.explorer-table td:nth-child(5) {
    width: 15%;
}

/* Альтернативное решение с box-shadow */
.explorer-table-row.selected-alt {
    background-color: #e3f2fd !important;
    box-shadow: inset 0 0 0 2px #2196f3 !important;
}

/* Стили для навбара и меню */
.split-button {
    position: relative;
    display: inline-block;
}

.split-button .d-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 1000;
    min-width: 250px;
}

.split-button:hover .d-menu {
    display: block;
}

.split-button .dropdown-toggle::after {
    content: "▼";
    margin-left: 5px;
    font-size: 10px;
}

.explorer-navbar {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #dee2e6;
    margin-bottom: 20px;
}

.button-group {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
    align-items: center;
}

.button-group .button {
    margin-right: 0;
    white-space: nowrap;
}

.nav-category {
    font-weight: bold;
    color: #0078d7;
    background-color: #f0f7ff;
    padding: 8px 15px;
    pointer-events: none;
    font-size: 12px;
    text-transform: uppercase;
    border-bottom: 1px solid #dee2e6;
}

.d-menu {
    list-style: none;
    padding: 0;
    margin: 0;
    min-width: 250px;
}

.d-menu li a {
    padding: 8px 15px;
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #333;
    white-space: nowrap;
}

.d-menu li a:hover {
    background-color: #f8f9fa;
}

.d-menu li a span {
    margin-right: 8px;
    width: 16px;
    text-align: center;
    flex-shrink: 0;
}

.d-menu .divider {
    height: 1px;
    background-color: #dee2e6;
    margin: 5px 0;
}

.button {
    padding: 8px 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #f8f9fa;
    cursor: pointer;
    transition: background-color 0.2s;
    white-space: nowrap;
    min-height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.button.primary {
    background: #0078d7;
    color: white;
    border-color: #0078d7;
}

.button:hover {
    background: #e9ecef;
    border-color: #ccc;
}

.button.primary:hover {
    background: #0067b8;
    border-color: #0067b8;
}

/* Хлебные крошки */
.breadcrumbs {
    font-size: 14px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
}

.breadcrumb-link {
    color: #0078d7;
    text-decoration: none;
    white-space: nowrap;
}

.breadcrumb-link:hover {
    text-decoration: underline;
}

.breadcrumb-separator {
    margin: 0 4px;
    color: #666;
}

.current-folder {
    font-weight: 600;
    color: #333;
    white-space: nowrap;
}

.path-label {
    font-weight: 600;
    margin-right: 8px;
    color: #666;
    white-space: nowrap;
}

/* Статистика */
.folder-stats {
    flex-shrink: 0;
    margin-top: 10px;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 4px;
    font-size: 14px;
    color: #666;
}

/* Стили для скроллбара */
.explorer-table tbody::-webkit-scrollbar {
    width: 8px;
}

.explorer-table tbody::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.explorer-table tbody::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.explorer-table tbody::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Иконки */
.mif-folder, .mif-file-text {
    flex-shrink: 0;
}

/* Гарантируем, что кнопки не переносятся */
.navbar-content {
    display: flex;
    align-items: center;
}


/* Убираем любые сдвиги при взаимодействии */
* {
    box-sizing: border-box;
}

.explorer-table td {
    padding: 8px !important;
}

/* Гарантируем стабильность размеров */
.explorer-table {
    border: 0 !important;
}

.explorer-table td, 
.explorer-table th {
    padding: 8px;
    vertical-align: middle;
}

/* Убираем любые возможные трансформации */
.explorer-table-row {
    transform: none !important;
    transition: none !important;
}

/* Принудительно фиксируем позиционирование */
.explorer-table-container {
    position: relative;
    overflow: hidden;
}

.explorer-table tbody {
    display: block;
    overflow-y: auto;
    flex: 1;
}

/* Фиксируем высоту строк */
.explorer-table-row {
    display: table;
    width: 100%;
    table-layout: fixed;
}

.explorer-table-row td {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    padding: 8px !important;
}

/* loading overlay */
.loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.mif-spin {
    animation: spin 1s infinite linear;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Стили для модальных окон свойств */
.folder-properties h4,
.file-properties h4 {
    color: #0078d7;
    margin-bottom: 20px;
    border-bottom: 2px solid #0078d7;
    padding-bottom: 10px;
}

.grid .row {
    margin-bottom: 15px;
    padding: 10px;
    border-bottom: 1px solid #eee;
}

.grid .row:last-child {
    border-bottom: none;
}

.grid .cell-6 {
    padding: 0 10px;
}

.grid strong {
    color: #333;
    font-weight: 600;
}

/* Кнопка скачивания */
.file-properties .button.primary {
    background: #0078d7;
    color: white;
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.file-properties .button.primary:hover {
    background: #0067b8;
}

/* Стили для вырезанных элементов */
.cut-item {
    opacity: 0.6;
    background-color: #fff3cd !important;
}

.cut-item::after {
    content: " ✂";
    color: #ff6b6b;
    font-weight: bold;
}

/* Стили для кнопки вставки */
#btn-paste.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

/* Стили для уведомлений буфера обмена */
.metro-notify.clipboard {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
}

/* Стили для кнопки опасного действия */
.button.danger {
    background: #d13438;
    color: white;
    border-color: #d13438;
}

.button.danger:hover {
    background: #b02a2e;
    border-color: #b02a2e;
}

.text-small {
    font-size: 12px;
    color: #666;
    margin-top: 8px;
}

/* Стили для модального окна просмотра изображений */
#image-view-dialog .dialog-content {
    padding: 0 !important;
    overflow: hidden;
}

#image-view-dialog .dialog-container {
    max-width: 90vw;
    max-height: 90vh;
}

/* Стили для простого модального окна просмотра изображений */
#simple-image-dialog {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
}

.dialog-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    max-width: 90vw;
    max-height: 90vh;
    overflow: hidden;
}

.close-button {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #666;
}

.close-button:hover {
    color: #000;
}

/* Стили для видео модального окна */
.video-dialog .dialog-container {
    max-width: 90vw;
    max-height: 90vh;
    padding: 0;
    overflow: hidden;
}

.video-dialog .dialog-content {
    padding: 0;
    overflow: hidden;
}

.video-dialog .dialog-title {
    background: #2d89ef;
    color: white;
    padding: 15px 20px;
    margin: 0;
    font-size: 16px;
}

.video-dialog .dialog-actions {
    padding: 15px 20px;
    background: #f5f5f5;
    border-top: 1px solid #ddd;
    text-align: right;
}

/* Адаптивность для видео */
@media (max-width: 768px) {
    .video-dialog .dialog-container {
        width: 95vw !important;
        height: auto !important;
    }
    
    .video-container video {
        max-height: 50vh;
    }
}

/* Улучшенный видеоплеер */
video {
    width: 100%;
    height: auto;
    background: #000;
    border-radius: 4px 4px 0 0;
}

.video-info {
    padding: 15px;
}

.video-actions {
    margin-top: 15px;
    text-align: center;
}

/* Индикатор загрузки для видео */
.video-loading {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 300px;
    background: #f5f5f5;
}

.video-loading .mif-spinner {
    font-size: 48px;
    color: #2d89ef;
}

/* Стили для аудио модального окна */
.audio-dialog .dialog-container {
    max-width: 500px;
    max-height: 80vh;
    padding: 0;
    overflow: hidden;
}

.audio-dialog .dialog-content {
    padding: 0;
    overflow: auto;
}

.audio-dialog .dialog-title {
    background: #2d89ef;
    color: white;
    padding: 15px 20px;
    margin: 0;
    font-size: 16px;
}

.audio-dialog .dialog-actions {
    padding: 15px 20px;
    background: #f5f5f5;
    border-top: 1px solid #ddd;
    text-align: right;
}

/* Стилизация аудиоплеера */
.audio-player-container {
    position: relative;
}

.audio-progress {
    width: 100%;
    height: 4px;
    background: #ddd;
    border-radius: 2px;
    margin: 10px 0;
    overflow: hidden;
}

.audio-progress-bar {
    height: 100%;
    background: #2d89ef;
    width: 0%;
    transition: width 0.3s ease;
}

/* Кастомные стили для аудио элемента */
.audio-player-container audio {
    width: 100%;
    height: 40px;
    border: 1px solid #ddd;
    border-radius: 20px;
    background: white;
}

/* Улучшенная стилизация для WebKit браузеров */
.audio-player-container audio::-webkit-media-controls-panel {
    background: linear-gradient(135deg, #2d89ef 0%, #2b5797 100%);
    border-radius: 20px;
}

.audio-player-container audio::-webkit-media-controls-play-button {
    background-color: white;
    border-radius: 50%;
}

.audio-player-container audio::-webkit-media-controls-current-time-display,
.audio-player-container audio::-webkit-media-controls-time-remaining-display {
    color: white;
    font-weight: 500;
}

.audio-player-container audio::-webkit-media-controls-timeline {
    background-color: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

.audio-player-container audio::-webkit-media-controls-volume-slider {
    background-color: rgba(255, 255, 255, 0.3);
    border-radius: 2px;
}

/* Адаптивность для мобильных устройств */
@media (max-width: 576px) {
    .audio-dialog .dialog-container {
        width: 95vw !important;
        margin: 10px;
    }
    
    .audio-player-container {
        padding: 15px;
    }
    
    .audio-icon {
        font-size: 48px !important;
    }
}

/* Анимация для иконки музыки */
.audio-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Состояние воспроизведения */
.audio-playing .audio-icon {
    animation: rotate 4s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Стили для диалога свойств файла */
.file-properties-dialog .dialog-container {
    max-width: 500px;
    max-height: 80vh;
}

.file-properties-dialog .dialog-content {
    padding: 20px;
    overflow: auto;
}

.file-properties .grid .row {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.file-properties .grid .row:last-child {
    border-bottom: none;
}

.file-properties .grid .cell-6 {
    padding: 4px 8px;
}

.file-properties .grid .cell-6:first-child {
    font-weight: 600;
    color: #333;
}

.file-properties .grid .cell-6:last-child {
    color: #666;
}

.file-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.file-actions {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 6px;
}

/* Иконки для разных типов файлов */
.mif-file-word { color: #295b9f; }
.mif-file-excel { color: #217346; }
.mif-file-powerpoint { color: #d24726; }
.mif-file-pdf { color: #f40f02; }
.mif-file-zip { color: #ff6b35; }
.mif-html5 { color: #e44d26; }
.mif-css3 { color: #264de4; }
.mif-javascript { color: #f7df1e; }
.mif-php { color: #777bb4; }
.mif-code { color: #6e7681; }




CSS;

$this->registerCss($css);
?>
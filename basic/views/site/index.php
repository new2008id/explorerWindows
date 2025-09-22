<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */

$this->title = 'Главная - Файловый менеджер';
$this->params['breadcrumbs'] = [['label' => $this->title]];

$searchUrl = Url::to(['search/index']);
?>
    <div class="site-index">
        <div class="grid">
            <div class="row">
                <div class="cell-12">
                    <div class="text-center" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 70vh;">
                        <h1>Файловый менеджер</h1>
                        <p class="lead">Добро пожаловать в систему управления файлами</p>

                        <div class="search-panel mt-6" style="width: 100%; max-width: 500px;">
                            <div class="input-group" style="justify-content: center; align-items: stretch;">
                                <input type="text"
                                       id="search-input"
                                       class="input-large"
                                       placeholder="Поиск документов..."
                                       data-min-length="3"
                                       style="max-width: 400px; height: auto;">
                                <button class="button primary" id="search-button" style="height: auto; display: flex; align-items: center; justify-content: center;">
                                    <span class="mif-search"></span> Поиск
                                </button>
                            </div>
                            <div class="search-hint text-muted mt-1">
                                Минимум 3 символа для поиска
                            </div>
                        </div>

                        <div class="documents-button mt-6">
                            <?= Html::a(
                                '<span class="mif-folder-open"></span> Документы',
                                ['documents/index'],
                                ['class' => 'button success large']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Универсальное модальное окно -->
    <div id="search-modal" class="custom-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999;">
        <div class="modal-container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); max-width: 90%; max-height: 80%; min-width: 600px; overflow: hidden;">

            <!-- Заголовок -->
            <div class="modal-header" style="padding: 20px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center;">
                <h4 style="margin: 0; color: #333;">Результаты поиска</h4>
                <button id="close-modal" style="background: none; border: none; font-size: 24px; color: #666; cursor: pointer; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;" aria-label="Закрыть">
                    &times;
                </button>
            </div>

            <!-- Содержимое -->
            <div class="modal-body" id="search-results-container" style="padding: 20px; max-height: 60vh; overflow-y: auto;">
                <div class="text-center">
                    <div class="loading-spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 2s linear infinite; margin: 0 auto;"></div>
                    <p style="margin-top: 15px;">Выполняется поиск...</p>
                </div>
            </div>

            <!-- Нижняя панель -->
            <div class="modal-footer" style="padding: 20px; border-top: 1px solid #e0e0e0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="button secondary" id="close-modal-btn">Закрыть</button>
                <a href="<?= Url::to(['search/index']) ?>" class="button primary" id="full-search-link">
                    <span class="mif-search"></span> Полный поиск
                </a>
            </div>

        </div>
    </div>

    <!-- CSS для анимации загрузки -->
    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .custom-modal {
            transition: opacity 0.3s ease;
        }

        .modal-container {
            transition: transform 0.3s ease;
        }

        .button {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .button.primary {
            background-color: #007bff;
            color: white;
        }

        .button.secondary {
            background-color: #6c757d;
            color: white;
        }

        .button:hover {
            opacity: 0.9;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>

<?php
$js = <<<JS
$(document).ready(function() {
    var searchInput = $('#search-input');
    var searchButton = $('#search-button');
    var searchModal = $('#search-modal');
    var searchResultsContainer = $('#search-results-container');
    var fullSearchLink = $('#full-search-link');
    var minLength = parseInt(searchInput.data('min-length'));
    
    // Функция проверки длины ввода
    function validateSearch() {
        var value = searchInput.val().trim();
        if (value.length >= minLength) {
            searchButton.removeClass('disabled');
            return true;
        } else {
            searchButton.addClass('disabled');
            return false;
        }
    }
    
    // Проверка при загрузке
    validateSearch();
    
    // Проверка при вводе
    searchInput.on('input', validateSearch);
    
    // Функция показа уведомления
    function showNotification(message, type) {
        // Проверяем наличие Metro UI
        if (typeof Metro !== 'undefined' && Metro.notify) {
            Metro.notify.create(message, 'Внимание', {cls: type || 'warning', timeout: 3000});
        } else {
            // Fallback - простой alert
            alert(message);
        }
    }
    
    // Функция показа модального окна
    function showModal() {
        searchModal.fadeIn(300);
    }
    
    // Функция скрытия модального окна
    function hideModal() {
        searchModal.fadeOut(300);
        // Сброс содержимого
        setTimeout(function() {
            resetModalContent();
        }, 300);
    }
    
    // Функция сброса содержимого модального окна
    function resetModalContent() {
        searchResultsContainer.html(
            '<div class="text-center">' +
            '<div class="loading-spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 2s linear infinite; margin: 0 auto;"></div>' +
            '<p style="margin-top: 15px;">Выполняется поиск...</p>' +
            '</div>'
        );
    }
    
    // Функция выполнения поиска
    function performSearch() {
        var searchTerm = searchInput.val().trim();
        
        if (!validateSearch()) {
            showNotification('Введите минимум ' + minLength + ' символа для поиска', 'warning');
            return;
        }
        
        // Показываем модальное окно
        showModal();
        
        // Показываем индикатор загрузки
        resetModalContent();
        
        // Обновляем ссылку на полный поиск
        fullSearchLink.attr('href', '$searchUrl?DocumentSearch[query]=' + encodeURIComponent(searchTerm));
        
        // Выполняем AJAX запрос
        $.ajax({
            url: '$searchUrl',
            type: 'GET',
            data: {
                'DocumentSearch[query]': searchTerm,
                'ajax': true
            },
            success: function(response) {
                if (response.success && response.content) {
                    searchResultsContainer.html(response.content);
                } else {
                    searchResultsContainer.html(
                        '<div class="alert alert-danger">' +
                        '<span class="mif-warning"></span>' +
                        'Ошибка при выполнении поиска. Попробуйте еще раз.' +
                        '</div>'
                    );
                }
            },
            error: function(xhr, status, error) {
                searchResultsContainer.html(
                    '<div class="alert alert-danger">' +
                    '<span class="mif-warning"></span>' +
                    'Ошибка при выполнении поиска: ' + error +
                    '</div>'
                );
            }
        });
    }
    
    // Обработка поиска на главной странице
    searchButton.on('click', function(e) {
        e.preventDefault();
        performSearch();
    });
    
    // Поиск по Enter
    searchInput.on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            performSearch();
        }
    });
    
    // Закрытие модального окна
    $('#close-modal, #close-modal-btn').on('click', function() {
        hideModal();
    });
    
    // Закрытие по клику на фон
    searchModal.on('click', function(e) {
        if (e.target === this) {
            hideModal();
        }
    });
    
    // Закрытие по Escape
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && searchModal.is(':visible')) {
            hideModal();
        }
    });
});
JS;

$this->registerJs($js);
?>
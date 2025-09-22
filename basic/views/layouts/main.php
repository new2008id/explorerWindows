<?php

use yii\helpers\Html;
use app\models\User;

/* @var $this \yii\web\View */
/* @var $content string */

\app\assets\AppAsset::register($this);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>

<!--        <link rel="stylesheet" href="../../web/css/metro4/css/metro-all.min.css">-->
<!--        <script defer src="../../web/css/metro4/js/metro_min.js"></script>-->
<!--        <script defer src="https://cdn.metroui.org.ua/v4.3.2/js/metro.min.js"></script>-->
<!--            <script defer src="../../web/css/metro4/js/metro.js/metro"></script>-->


<!--        <link rel="stylesheet" href="https://cdn.metroui.org.ua/v4.3.2/css/metro-all.min.css">-->
<!--        <link rel="stylesheet" href="./css/metro4/css/metro-all.compresss.com.css">-->

        <style>
            .navbar-brand {
                font-weight: bold;
                font-size: 1.5rem;
            }
            .login-form-container {
                margin-top: 5rem;
                padding: 2rem;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                background: #fff;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .message-box {
                margin-top: 1rem;
                padding: 0;
                border-radius: 4px;
            }
            .message-box.success {
                background-color: #dff0d8;
                border: 1px solid #d6e9c6;
                color: #3c763d;
            }
            .message-box.alert {
                background-color: #f2dede;
                border: 1px solid #ebccd1;
                color: #a94442;
            }
            .app-header {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1000;
                background: #1e1e1e;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .main-content {
                margin-top: 70px;
                min-height: calc(100vh - 120px);
            }
            .footer {
                background: #f8f9fa;
                padding: 1rem 0;
            }
        </style>
    </head>
    <body class="h-vh-100">
    <?php $this->beginBody() ?>

    <div class="app-header">
        <div data-role="appbar" class="bg-dark fg-light">
            <a href="<?= Yii::$app->homeUrl ?>" class="brand no-hover">
                <span class="label">Файловый менеджер</span>
            </a>

            <ul class="app-bar-menu ml-auto">
                <?php if (Yii::$app->user->isGuest): ?>
                    <li><a href="<?= Yii::$app->urlManager->createUrl(['/site/login']) ?>">Войти</a></li>
                <?php else: ?>
                    <li><a href="<?= Yii::$app->homeUrl ?>">Главная</a></li>

                    <li>
                        <a href="#" class="dropdown-toggle">Разделы</a>
                        <ul class="d-menu" data-role="dropdown">
                            <li><a href="<?= Yii::$app->urlManager->createUrl(['/documents/index']) ?>">Перечень документов предприятия</a></li>
                            <li><a href="<?= Yii::$app->urlManager->createUrl(['/search/index']) ?>">Поиск документов</a></li>
                        </ul>
                    </li>

                    <?php if (Yii::$app->user->identity->group_id === 1): ?>
                        <li>
                            <a href="#" class="dropdown-toggle">Администрирование</a>
                            <ul class="d-menu" data-role="dropdown">
                                <li><a href="<?= Yii::$app->urlManager->createUrl(['/user/index']) ?>">Пользователи</a></li>
                                <li><a href="<?= Yii::$app->urlManager->createUrl(['/group/index']) ?>">Группы</a></li>
                                <li><a href="<?= Yii::$app->urlManager->createUrl(['/trash/index']) ?>">Корзина</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <li class="place-right">
                        <a href="#" class="dropdown-toggle">
                            <?= Yii::$app->user->identity->full_name ?: Yii::$app->user->identity->username ?>
                        </a>
                        <ul class="d-menu" data-role="dropdown">
                            <li>
                                <a href="<?= Yii::$app->urlManager->createUrl(['/site/logout']) ?>"
                                   data-method="post">Выйти</a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="container-fluid main-content">
        <?= $content ?>
    </div>

    <footer class="footer mt-auto">
        <div class="container">
            <div class="row">
                <div class="cell-md-6">
                    <p class="text-muted">&copy; Файловый менеджер <?= date('Y') ?></p>
                </div>
                <div class="cell-md-6 text-right">
                    <p class="text-muted">Версия 1.0.0</p>
                </div>
            </div>
        </div>
    </footer>
    <!--    <script src="../../web/css/metro4/js/metro.min.js"></script>-->
    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>

<style>
    .modal-content {
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .modal-header {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
    }

    .search-results {
        max-height: 60vh;
        overflow-y: auto;
    }

    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }
</style>

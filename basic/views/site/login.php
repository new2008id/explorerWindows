<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\LoginForm */

$this->title = 'Авторизация';
$this->params['breadcrumbs'] = [['label' => $this->title]];
?>
    <div class="site-login">
        <div class="grid">
            <div class="row">
                <div class="cell-4 offset-4">
                    <div class="login-form-container">
                        <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

                        <div class="login-form">
                            <?php $form = ActiveForm::begin([
                                'id' => 'login-form',
                                'enableClientValidation' => true,
                                'enableAjaxValidation' => true,
                                'validateOnBlur' => true,
                                'validateOnChange' => true,
                                'options' => [
                                    'class' => 'form',
                                    'data-ajax' => 'true',
                                    'data-role' => 'validator'
                                ]
                            ]); ?>

                            <div class="form-group">
                                <?= $form->field($model, 'username', [
                                    'options' => ['class' => 'form-group'],
                                    'template' => "{label}\n{input}\n{error}",
                                ])->textInput([
                                    'autofocus' => true,
                                    'class' => 'input-large',
                                    'placeholder' => 'Введите ваш логин',
                                    'data-validate' => 'required',
                                    'data-role' => 'input'
                                ]) ?>
                            </div>

                            <div class="form-group">
                                <?= $form->field($model, 'password', [
                                    'options' => ['class' => 'form-group'],
                                    'template' => "{label}\n{input}\n{error}",
                                ])->passwordInput([
                                    'class' => 'input-large',
                                    'placeholder' => 'Введите ваш пароль',
                                    'data-validate' => 'required',
                                    'data-role' => 'input'
                                ]) ?>
                            </div>

                            <div class="form-group">
                                <?= $form->field($model, 'rememberMe')->checkbox([
                                    'class' => 'check',
                                    'template' => "<label class=\"input-control checkbox\">{input}<span class=\"check\"></span><span class=\"caption\">Запомнить меня</span></label>\n{error}",
                                ]) ?>
                            </div>

                            <div class="form-group">
                                <?= Html::submitButton('Войти', [
                                    'class' => 'button primary large expanded',
                                    'name' => 'login-button',
                                    'data-role' => 'button'
                                ]) ?>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>

                        <div id="login-message" class="message-box" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
$js = <<<JS
$(document).ready(function() {
    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = form.serialize();
        
        // Показываем loading
        var submitButton = form.find('[type="submit"]');
        submitButton.prop('disabled', true).html('<span class="mif-spinner mif-ani-spin"></span> Вход...');
        
        // Простой AJAX запрос
        $.post(form.attr('action'), formData, function(response) {
            // Если ответ HTML - значит не AJAX запрос
            if (typeof response === 'string' || response instanceof String) {
                // Просто перезагружаем страницу
                window.location.reload();
                return;
            }
            
            // Если ответ JSON
            if (response.success) {
                window.location.href = response.redirect || '/';
            } else {
                Metro.notify.create('Ошибка: ' + (response.message || 'Неизвестная ошибка'), 'Ошибка авторизации', {
                    cls: 'alert',
                    timeout: 5000
                });
                submitButton.prop('disabled', false).html('Войти');
            }
        }, 'json').fail(function() {
            // При ошибке AJAX просто перезагружаем страницу
            window.location.reload();
        });
    });
});
JS;

$this->registerJs($js);
?>
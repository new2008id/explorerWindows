<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
/* @var $groups array */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin([
        'id' => 'user-form',
        'enableClientValidation' => true,
        'enableAjaxValidation' => false,
    ]); ?>

    <div class="grid">
        <div class="row">
            <div class="cell-6">
                <?= $form->field($model, 'username')->textInput([
                    'maxlength' => true,
                    'data-role' => 'input',
                    'data-prepend' => '<span class="mif-user"></span>'
                ]) ?>
            </div>
            <div class="cell-6">
                <?= $form->field($model, 'email')->textInput([
                    'maxlength' => true,
                    'data-role' => 'input',
                    'data-prepend' => '<span class="mif-mail"></span>'
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="cell-6">
                <?= $form->field($model, 'full_name')->textInput([
                    'maxlength' => true,
                    'data-role' => 'input',
                    'data-prepend' => '<span class="mif-profile"></span>'
                ]) ?>
            </div>
            <div class="cell-6">
                <?= $form->field($model, 'group_id')->dropDownList(
                    $groups,
                    [
                        'prompt' => '-- Выберите группу --',
                        'data-role' => 'select'
                    ]
                ) ?>
            </div>
        </div>

        <div class="row">
            <div class="cell-6">
                <?= $form->field($model, 'password')->passwordInput([
                    'maxlength' => true,
                    'data-role' => 'input',
                    'data-prepend' => '<span class="mif-lock"></span>'
                ]) ?>
                <small class="text-muted"><?= $model->isNewRecord ? 'Введите пароль' : 'Оставьте пустым, если не хотите менять пароль' ?></small>
            </div>
            <div class="cell-6">
                <?= $form->field($model, 'status')->dropDownList([
                    User::STATUS_ACTIVE => 'Активен',
                    User::STATUS_DELETED => 'Неактивен'
                ], [
                    'data-role' => 'select'
                ]) ?>
            </div>
        </div>
    </div>

<!--    <div class="form-group mt-4" style="text-align: center;">-->
<!--        --><?php //= Html::button('Отмена', [
//            'class' => 'button secondary',
//            'onclick' => 'Metro.dialog.close("#user-modal")',
//            'style' => 'margin-right: 10px;'
//        ]) ?>
<!--        --><?php //= Html::button('Сохранить', [
//            'class' => 'button success',
//            'id' => 'save-btn',
//            'onclick' => 'submitUserForm()'
//        ]) ?>
<!--    </div>-->

    <?php ActiveForm::end(); ?>

</div>

<script>
    function submitUserForm() {
        const form = $('#user-form');
        const formData = new FormData(form[0]);

        // Показываем индикатор загрузки
        $('#save-btn').prop('disabled', true).html('<span class="mif-spinner mif-spin"></span> Сохранение...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Успешное сохранение
                    Metro.dialog.close('#user-modal');
                    refreshUserList();
                    Metro.notify.create('Пользователь успешно создан', 'Успех', {cls: 'success'});
                } else {
                    // Ошибки валидации
                    if (response.form) {
                        $('#modal-content').html(response.form);
                        Metro.init();
                        centerModal();
                    } else if (response.errors) {
                        // Показываем ошибки
                        showFormErrors(response.errors);
                    }
                }
            },
            error: function(xhr) {
                Metro.notify.create('Ошибка при сохранении', 'Ошибка', {cls: 'alert'});
            },
            complete: function() {
                $('#save-btn').prop('disabled', false).html('Сохранить');
            }
        });
    }

    function showFormErrors(errors) {
        // Очищаем предыдущие ошибки
        $('.help-block-error').remove();
        $('.has-error').removeClass('has-error');

        // Показываем новые ошибки
        $.each(errors, function(field, messages) {
            const $field = $('[name="User[' + field + ']"]');
            const $formGroup = $field.closest('.form-group');

            $formGroup.addClass('has-error');
            $.each(messages, function(index, message) {
                $formGroup.append('<div class="help-block help-block-error">' + message + '</div>');
            });
        });

        // Прокручиваем к первой ошибке
        const firstError = $('.has-error').first();
        if (firstError.length) {
            $('#modal-content').animate({
                scrollTop: firstError.offset().top - 100
            }, 500);
        }
    }

    // Функция центрирования модального окна
    function centerModal() {
        const modal = document.querySelector('#user-modal');
        if (modal) {
            const dialog = modal.querySelector('.dialog');
            if (dialog) {
                dialog.style.cssText = `
                position: fixed !important;
                top: 50% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) !important;
                margin: 0 !important;
                max-height: 90vh !important;
                overflow-y: auto !important;
                z-index: 10000 !important;
            `;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        Metro.init();
        centerModal();
    });
</script>

<style>
    .help-block-error {
        color: #ce352c;
        font-size: 12px;
        margin-top: 5px;
    }

    .has-error .form-control {
        border-color: #ce352c;
    }

    .has-error .input-prepend {
        border-color: #ce352c;
    }
</style>
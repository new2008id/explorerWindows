<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Group */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="group-form" style="padding: 10px;">

    <?php $form = ActiveForm::begin([
        'id' => 'group-form',
        'enableClientValidation' => true,
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'control-label'],
            'errorOptions' => ['class' => 'help-block-error'],
        ],
    ]); ?>

    <div class="grid" style="margin: 0 -5px;">
        <div class="row">
            <div class="cell-12">
                <?= $form->field($model, 'name', [
                    'template' => "<div style='margin-bottom: 15px;'>{label}{input}{error}</div>"
                ])->textInput([
                    'maxlength' => true,
                    'class' => 'metro-input',
                    'style' => 'width: 100%; box-sizing: border-box;',
                    'placeholder' => 'Введите название группы'
                ])->label('Название группы <span style="color: red;">*</span>') ?>
            </div>
        </div>

        <div class="row">
            <div class="cell-12">
                <?= $form->field($model, 'description', [
                    'template' => "<div style='margin-bottom: 15px;'>{label}{input}{error}</div>"
                ])->textarea([
                    'rows' => 3,
                    'class' => 'metro-textarea',
                    'style' => 'width: 100%; box-sizing: border-box; resize: vertical; min-height: 80px;',
                    'placeholder' => 'Введите описание группы'
                ])->label('Описание') ?>
            </div>
        </div>
    </div>

    <div class="form-group" style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
        <?= Html::button('Отмена', [
            'class' => 'button secondary',
            'onclick' => 'Metro.dialog.close("#group-modal")',
            'style' => 'margin-right: 10px; min-width: 100px;'
        ]) ?>
        <?= Html::button('Сохранить', [
            'class' => 'button success',
            'onclick' => 'submitGroupForm()',
            'style' => 'min-width: 100px;'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<style>
    .group-form .control-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
    }

    .group-form .metro-input,
    .group-form .metro-textarea {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 3px;
        font-size: 14px;
        transition: border-color 0.2s ease;
    }

    .group-form .metro-input:focus,
    .group-form .metro-textarea:focus {
        border-color: #1ba1e2;
        outline: none;
        box-shadow: 0 0 0 2px rgba(27, 161, 226, 0.2);
    }

    .group-form .help-block-error {
        color: #ce352c;
        font-size: 12px;
        margin-top: 4px;
    }

    .group-form .button {
        padding: 8px 20px;
        font-size: 14px;
        border-radius: 3px;
    }
</style>

<script>
    function submitGroupForm() {
        const form = $('#group-form');
        const formData = new FormData(form[0]);

        // Показываем индикатор загрузки
        const saveBtn = form.find('button[onclick="submitGroupForm()"]');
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
                    Metro.dialog.close('#group-modal');
                    refreshGroupList();
                    Metro.notify.create(response.message, 'Успех', {cls: 'success', timeout: 3000});
                } else if (response.form) {
                    $('#modal-content').html(response.form);
                    Metro.init();
                } else {
                    Metro.notify.create('Ошибка сохранения', 'Ошибка', {cls: 'alert', timeout: 3000});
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

    // Инициализация после загрузки формы
    document.addEventListener('DOMContentLoaded', function() {
        // Фокусируемся на первом поле
        setTimeout(function() {
            $('#group-form input[type="text"]').first().focus();
        }, 100);
    });
</script>
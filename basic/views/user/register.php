<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="register-form">
    <h1>Регистрация нового пользователя</h1>

    <?php $form = ActiveForm::begin([
        'id' => 'register-form',
        'action' => ['user/register-ajax'], // Указываем action для AJAX
        'enableAjaxValidation' => true,
        'enableClientValidation' => true,
    ]); ?>

    <h3>Настройка пользователя</h3>
    <?= $form->field($model, 'username')->textInput(['maxlength' => true, 'placeholder' => 'Логин']) ?>
    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true, 'placeholder' => 'Пароль']) ?>
    <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'placeholder' => 'Email']) ?>
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true, 'placeholder' => 'ФИО']) ?>

    <h3>Права доступа</h3>
    <div class="checkbox-group">
        <?= $form->field($model, 'is_admin')->checkbox(['label' => 'Администратор']) ?>
        <?= $form->field($model, 'groups[]')->checkboxList(\app\models\Group::getGroupsList(), [
            'item' => function ($index, $label, $name, $checked, $value) {
                if ($value == 1) return ''; // Исключаем группу администраторов из списка, если отдельно
                return '<label><input type="checkbox" name="' . $name . '" value="' . $value . '" ' . ($checked ? 'checked' : '') . '> ' . $label . '</label>';
            }
        ]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
        <?= Html::button('Отмена', ['class' => 'btn btn-secondary', 'onclick' => 'closeModal()']) ?>
        <!-- Предполагаем модальное окно -->
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
    // JavaScript для AJAX отправки формы
    $('#register-form').on('beforeSubmit', function (e) {
        var form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert('Пользователь успешно создан');
                    // Закрыть модал или обновить список пользователей
                    refreshUserList();
                } else {
                    alert('Ошибка: ' + (response.message || 'Неизвестная ошибка'));
                    // Показать ошибки в форме
                    if (response.errors) {
                        $.each(response.errors, function (key, value) {
                            form.yiiActiveForm('updateAttribute', key, value);
                        });
                    }
                }
            },
            error: function () {
                alert('Произошла ошибка при отправке запроса');
            }
        });
        return false; // Предотвращаем стандартную отправку
    });

    // Функция для проверки логина/email в реальном времени (опционально)
    $('#user-username').on('blur', function () {
        checkAvailability('username', $(this).val());
    });

    $('#user-email').on('blur', function () {
        checkAvailability('email', $(this).val());
    });

    function checkAvailability(field, value) {
        $.post('/user/check-' + field, {[field]: value}, function (response) {
            if (!response.available) {
                alert(response.message);
            }
        }, 'json');
    }
</script>
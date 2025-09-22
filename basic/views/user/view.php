<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\User */

$this->title = $model->full_name ?: $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="button-group">
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'button warning']) ?>
        <?php if ($model->id !== Yii::$app->user->id): ?>
            <?php if ($model->status === \app\models\User::STATUS_ACTIVE): ?>
                <?= Html::a('Деактивировать', ['deactivate', 'id' => $model->id], [
                    'class' => 'button alert',
                    'data' => [
                        'confirm' => 'Деактивировать пользователя?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php else: ?>
                <?= Html::a('Активировать', ['activate', 'id' => $model->id], [
                    'class' => 'button success',
                    'data' => [
                        'confirm' => 'Активировать пользователя?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'button danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого пользователя?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Назад к списку', ['index'], ['class' => 'button secondary']) ?>
    </div>

    <div class="mt-4">
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table striped bordered'],
            'attributes' => [
                'id',
                'username',
                'email:email',
                'full_name',
                [
                    'attribute' => 'group_id',
                    'value' => function ($model) {
                        return $model->group ? $model->group->name : 'Не назначена';
                    },
                ],
                [
                    'attribute' => 'status',
                    'value' => function ($model) {
                        return $model->status === \app\models\User::STATUS_ACTIVE ? 'Активен' : 'Неактивен';
                    },
                ],
                [
                    'attribute' => 'created_at',
                    'format' => 'datetime',
                ],
                [
                    'attribute' => 'updated_at',
                    'format' => 'datetime',
                ],
            ],
        ]) ?>
    </div>

</div>
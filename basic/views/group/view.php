<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Group */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Группы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="group-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="toolbar">
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'button primary']) ?>
        <?= Html::a('Права доступа', ['permissions', 'id' => $model->id], ['class' => 'button success']) ?>
        <?php if (!in_array($model->id, [1, 2, 3])): ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'button alert',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту группу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'description:ntext',
            [
                'attribute' => 'created_at',
                'format' => 'datetime',
            ],
            [
                'attribute' => 'created_by',
                'value' => $model->createdBy->username ?? 'Система',
            ],
            [
                'label' => 'Количество пользователей',
                'value' => count($model->users),
            ],
        ],
    ]) ?>

    <h3>Пользователи в группе</h3>
    <?php if ($model->users): ?>
        <ul>
            <?php foreach ($model->users as $user): ?>
                <li><?= Html::encode($user->username) ?> (<?= Html::encode($user->email) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>В этой группе нет пользователей.</p>
    <?php endif; ?>
</div>
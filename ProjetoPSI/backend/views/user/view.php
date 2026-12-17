<?php

use common\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'username',
            'email:email',
            [
                    'attribute' => 'status',
                    'value' => function ($model) {
                        switch ($model->status) {
                            case User::STATUS_ACTIVE:
                                return 'Ativo';
                            case User::STATUS_INACTIVE:
                                return 'Inativo';
                            case User::STATUS_DELETED:
                                return 'Eliminado';
                        }
                        return $model->status;
                    }
            ],
            [
                'attribute' => 'role',
                'format' => 'html',
                'value' => function ($model) {
                    $roles = Yii::$app->authManager ->getRolesByUser($model->id);

                    $badges = array_map(function($role) {
                    return Html::tag('span', $role->name, [
                        'class' => 'label label-primary'
                    ]);
                    }, $roles);
                    return implode(' ', $badges);
                }
            ],
            [
                    'attribute' => 'created_at',
                    'value' => function ($model) {
                        return Yii::$app->formatter->asDatetime($model->created_at);
                    }
            ],
            [
                    'attribute' => 'updated_at',
                    'value' => function ($model) {
                        return Yii::$app->formatter->asDatetime($model->created_at);
                    }
            ],
        ],
    ]) ?>

</div>

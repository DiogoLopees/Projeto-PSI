<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create User', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'username',
            'email:email',
            [
                    'attribute' => 'status',
                    'filter' => [
                            User::STATUS_ACTIVE => 'Ativo',
                            User::STATUS_INACTIVE => 'Inativo',
                            User::STATUS_DELETED => 'Eliminado',
                    ],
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
                    'filter' => [
                            User::ROLE_SYSADMIN => 'SysAdmin',
                            User::ROLE_PACIENTE => 'Paciente',
                            User::ROLE_PROFISSIONAL => 'Profissional',
                            User::ROLE_REPSRESENTATE_HOSPITAL => 'Representante Hospital',
                    ],
                    'format' => 'html',
                    'value' => function (User $model) {
                        $roles = Yii::$app->authManager->getRolesByUser($model->id);

                        $badges = array_map(function ($role) {
                            return Html::tag('span', $role->name, [
                                    'class' => 'label label-primary',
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
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>

<?php

declare(strict_types=1);

use common\models\Sessao;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'As Minhas Sessões';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sessao-index py-4">
    <div class="container">
        <h1><?= Html::encode($this->title) ?></h1>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                'idsessao',
                [
                    'attribute' => 'idespecialidade',
                    'value' => static fn(Sessao $model) => $model->especialidade->designacao ?? $model->idespecialidade,
                ],
                [
                    'attribute' => 'idprofissional',
                    'value' => static fn(Sessao $model) => $model->profissional->utilizador->username ?? $model->idprofissional,
                ],
                'datashora',
                'estado',
                [
                    'class' => yii\grid\ActionColumn::class,
                    'template' => '{remarcar}',
                    'buttons' => [
                        'remarcar' => static function (string $url, Sessao $model) {
                            if (in_array($model->estado, [Sessao::ESTADO_CANCELADA, Sessao::ESTADO_CONCLUIDA], true)) {
                                return '';
                            }
                            return Html::a('Remarcar', ['remarcar', 'id' => $model->idsessao], [
                                'class' => 'btn btn-sm btn-outline-primary',
                            ]);
                        },
                    ],
                ],
            ],
        ]) ?>
    </div>
</div>
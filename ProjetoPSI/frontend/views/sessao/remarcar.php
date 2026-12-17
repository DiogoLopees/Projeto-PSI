<?php

declare(strict_types=1);

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Sessao */
/* @var $dataHoraAnterior string */
/* @var $inputDatetime string */

$this->title = 'Remarcar Sessão #' . $model->idsessao;
$this->params['breadcrumbs'][] = ['label' => 'As Minhas Sessões', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Remarcar';
?>
<div class="sessao-remarcar py-4">
    <div class="container">
        <h1><?= Html::encode($this->title) ?></h1>

        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-1"><strong>Especialidade:</strong> <?= Html::encode($model->especialidade->designacao ?? ('#' . $model->idespecialidade)) ?></p>
                <p class="mb-1"><strong>Profissional:</strong> <?= Html::encode($model->profissional->utilizador->username ?? ('#' . $model->idprofissional)) ?></p>
                <p class="mb-1"><strong>Estado atual:</strong> <?= Html::encode($model->estado) ?></p>
                <p class="mb-0"><strong>Data/Hora atual:</strong> <?= Html::encode($dataHoraAnterior) ?></p>
            </div>
        </div>

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'datashora')->input('datetime-local', [
            'value' => $inputDatetime,
            'class' => 'form-control',
        ])->label('Nova Data e Hora') ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Confirmar Remarcação', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
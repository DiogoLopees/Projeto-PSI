<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Hospital[] $hospitais */
/** @var string $localidade */
/** @var string $nome */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Prestadores e Unidades de Saúde';
?>

<div class="prestador-index">
    <!-- Cabeçalho simples com navegação -->
    <div class="container-fluid bg-primary py-5 mb-5">
        <div class="container py-3 text-center text-white">
            <h1 class="display-4 text-white mb-3">Pesquisar Prestadores</h1>
            <p class="mb-3">Encontre unidades de saúde e terapeutas por localidade ou concelho.</p>
            <a href="<?= Url::to(['/site/index']) ?>" class="btn btn-light rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Voltar ao Início
            </a>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Formulário de Filtro Geográfico (GET) -->
        <div class="bg-light rounded p-4 mb-5 shadow-sm">
            <?= Html::beginForm(['/prestador/index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-5">
                <label for="filtro-localidade" class="form-label fw-bold">Localidade / Concelho</label>
                <?= Html::textInput('localidade', $localidade, [
                    'id' => 'filtro-localidade',
                    'class' => 'form-control py-2',
                    'placeholder' => 'Ex.: Leiria, Lisboa, Porto...',
                ]) ?>
            </div>
            <div class="col-md-4">
                <label for="filtro-nome" class="form-label fw-bold">Nome da Unidade</label>
                <?= Html::textInput('nome', $nome, [
                    'id' => 'filtro-nome',
                    'class' => 'form-control py-2',
                    'placeholder' => 'Ex.: Clínica Central...',
                ]) ?>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary text-white w-100 py-2">
                    <i class="fas fa-search me-1"></i> Filtrar
                </button>
                <?php if ($localidade !== '' || $nome !== ''): ?>
                    <a href="<?= Url::to(['/prestador/index']) ?>" class="btn btn-outline-secondary py-2">
                        Limpar
                    </a>
                <?php endif; ?>
            </div>
            <?= Html::endForm() ?>
        </div>

        <!-- Resultados -->
        <?php if (empty($hospitais)): ?>
            <div class="alert alert-info text-center py-4">
                Não foram encontradas unidades de saúde ou terapeutas para os filtros selecionados.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($hospitais as $hospital): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-primary shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary mb-3">
                                    <i class="fas fa-hospital me-2"></i><?= Html::encode($hospital->nome) ?>
                                </h5>
                                <p class="card-text mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <?= Html::encode($hospital->morada) ?>
                                </p>
                                <p class="card-text mb-3">
                                    <i class="fas fa-phone-alt text-primary me-2"></i>
                                    <?= Html::encode($hospital->telefone) ?>
                                </p>

                                <hr>
                                <h6 class="fw-bold mb-2">Terapeutas / Profissionais:</h6>
                                <?php if (empty($hospital->profissionais)): ?>
                                    <p class="text-muted small mb-0">Sem profissionais associados de momento.</p>
                                <?php else: ?>
                                    <ul class="list-unstyled small mb-0">
                                        <?php foreach ($hospital->profissionais as $prof): ?>
                                            <li class="mb-1">
                                                <i class="fas fa-user-md text-primary me-1"></i>
                                                <?= Html::encode($prof->utilizador?->perfilUtilizador?->nome ?? $prof->utilizador?->username ?? 'Profissional #' . $prof->idprofissional) ?>
                                                <span class="text-muted">(Cédula: <?= Html::encode($prof->cedulaprofissional) ?>)</span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
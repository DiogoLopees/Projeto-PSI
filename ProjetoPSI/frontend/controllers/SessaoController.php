<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Sessao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SessaoController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    // Mantém GET para abrir o formulário e POST para submeter a remarcação
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $query = Sessao::find()
            ->where(['idutente' => Yii::$app->user->id])
            ->with(['profissional.utilizador', 'especialidade'])
            ->orderBy(['datashora' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionRemarcar(int $id): string|Response
    {
        $model = $this->findModel($id);

        // Garante que o utente só mexe nas suas próprias sessões (ajusta se quiseres permitir outros papéis)
        if ((int) $model->idutente !== (int) Yii::$app->user->id) {
            throw new ForbiddenHttpException('Não tem permissão para remarcar esta sessão.');
        }

        if (in_array($model->estado, [Sessao::ESTADO_CANCELADA, Sessao::ESTADO_CONCLUIDA], true)) {
            Yii::$app->session->setFlash('error', 'Não é possível remarcar uma sessão cancelada ou concluída.');
            return $this->redirect(['index']);
        }

        $dataHoraAnterior = (string) $model->datashora;

        if ($model->load(Yii::$app->request->post())) {
            $novaDataHoraNormalizada = $this->normalizarDataHora((string) $model->datashora);

            if ($novaDataHoraNormalizada === null) {
                $model->addError('datashora', 'Indique uma data e hora válida.');
            } else {
                $model->datashora = $novaDataHoraNormalizada;

                if (strtotime($novaDataHoraNormalizada) <= time()) {
                    $model->addError('datashora', 'A nova data e hora tem de ser futura.');
                }

                // Verifica conflito de horário para o mesmo profissional noutra sessão não cancelada
                $conflito = Sessao::find()
                    ->where([
                        'idprofissional' => $model->idprofissional,
                        'datashora' => $novaDataHoraNormalizada,
                    ])
                    ->andWhere(['<>', 'idsessao', $model->idsessao])
                    ->andWhere(['<>', 'estado', Sessao::ESTADO_CANCELADA])
                    ->exists();

                if ($conflito) {
                    $model->addError('datashora', 'O profissional já tem outra sessão marcada nesse horário.');
                }
            }

            if (!$model->hasErrors()) {
                $model->estado = Sessao::ESTADO_REMARCADA;
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Sessão remarcada com sucesso.');
                    return $this->redirect(['index']);
                }
            }
        }

        // Prepara valor compatível com <input type="datetime-local"> se vier no formato SQL
        $inputDatetime = date('Y-m-d\TH:i', strtotime((string) $model->datashora) ?: time());

        return $this->render('remarcar', [
            'model' => $model,
            'dataHoraAnterior' => $dataHoraAnterior,
            'inputDatetime' => $inputDatetime,
        ]);
    }

    protected function findModel(int $id): Sessao
    {
        if (($model = Sessao::findOne(['idsessao' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('A sessão solicitada não existe.');
    }

    private function normalizarDataHora(string $valor): ?string
    {
        $valor = trim($valor);
        if ($valor === '') {
            return null;
        }

        // Suporta tanto "2026-12-20T14:30" (datetime-local) como "2026-12-20 14:30:00"
        $valorFormatado = str_replace('T', ' ', $valor);
        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $valorFormatado)) {
            $valorFormatado .= ':00';
        }

        $ts = strtotime($valorFormatado);
        if ($ts === false) {
            return null;
        }

        return date('Y-m-d H:i:s', $ts);
    }
}
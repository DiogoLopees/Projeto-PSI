<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Hospital;
use Yii;
use yii\web\Controller;

class PrestadorController extends Controller
{
    public function actionIndex(): string
    {
        $localidade = trim((string) Yii::$app->request->get('localidade', ''));
        $nome = trim((string) Yii::$app->request->get('nome', ''));

        $query = Hospital::find()->with(['profissionais.utilizador']);

        if ($localidade !== '') {
            $query->andFilterWhere(['like', 'morada', $localidade]);
        }

        if ($nome !== '') {
            $query->andFilterWhere(['like', 'nome', $nome]);
        }

        $hospitais = $query->orderBy(['nome' => SORT_ASC])->all();

        return $this->render('index', [
            'hospitais' => $hospitais,
            'localidade' => $localidade,
            'nome' => $nome,
        ]);
    }
}
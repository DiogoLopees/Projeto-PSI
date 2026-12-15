<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\LoginForm;
use common\models\PerfilUtilizador;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    private function isAdmin(): bool
    {
        $user = Yii::$app->user->identity;

        return $user !== null && $user->perfilUtilizador?->cargo === PerfilUtilizador::CARGO_ADMIN;
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => fn() => $this->isAdmin(),
                    ],
                ],
                'denyCallback' => function () {
                    if (!Yii::$app->user->isGuest) {
                        Yii::$app->user->logout();
                    }

                    return $this->redirect(['site/login']);
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * Login action.
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            if ($this->isAdmin()) {
                return $this->goHome();
            }

            Yii::$app->user->logout();
        }

        $this->layout = 'main-login';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            if ($this->isAdmin()) {
                return $this->goBack();
            }

            Yii::$app->user->logout();
            $model->password = '';
            $model->addError('username', 'Apenas administradores podem aceder ao backend.');

            return $this->render('login', [
                'model' => $model,
            ]);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
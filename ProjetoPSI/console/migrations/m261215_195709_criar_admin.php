<?php

use common\models\PerfilUtilizador;
use common\models\User;
use yii\db\Migration;

class m261215_195709_criar_admin extends Migration
{
    public function safeUp()
    {
        $antigo = User::findOne(['username' => 'admin']);
        if ($antigo !== null) {
            PerfilUtilizador::deleteAll(['id_user' => $antigo->id]);
            $antigo->delete();
        }

        $user = new User();
        $user->username = 'admin';
        $user->email = 'admin@exemplo.com';
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword('admin12345');
        $user->generateAuthKey();

        if (!$user->save()) {
            throw new \RuntimeException('Erro no User: ' . json_encode($user->errors));
        }

    }

    public function safeDown()
    {
        $user = User::findOne(['username' => 'admin']);
        if ($user !== null) {
            $user->delete();
        }
    }
}
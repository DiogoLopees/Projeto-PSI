<?php

use common\models\PerfilUtilizador;
use common\models\User;
use yii\db\Migration;

class m261207_191818_add_admin_user extends Migration
{
    public function safeUp()
    {
        $user = new User();
        $user->username = 'admin';
        $user->email = 'admin@exemplo.com';
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword('admin1234');
        $user->generateAuthKey();
        $user->save(false);

        $perfil = new PerfilUtilizador();
        $perfil->id_user = $user->id;
        $perfil->nome = 'Administrador';
        $perfil->tipo = PerfilUtilizador::CARGO_ADMIN;
        $perfil->save(false);
    }

    public function safeDown()
    {
        $user = User::findOne(['username' => 'admin']);
        if ($user !== null) {
            PerfilUtilizador::deleteAll(['id_user' => $user->id]);
            $user->delete();
        }
    }
}
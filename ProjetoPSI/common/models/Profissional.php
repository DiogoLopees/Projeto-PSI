<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Profissional extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%profissionais}}';
    }

    public function rules(): array
    {
        return [
            [['idutilizador', 'idhospitais', 'cedulaprofissional'], 'required'],
            [['idutilizador', 'idhospitais'], 'integer'],
            ['cedulaprofissional', 'string', 'max' => 50],
            ['idhospitais', 'exist', 'skipOnError' => true, 'targetClass' => Hospital::class, 'targetAttribute' => ['idhospitais' => 'idhospitais']],
            ['idutilizador', 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['idutilizador' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'idprofissional' => 'ID',
            'idutilizador' => 'Utilizador',
            'idhospitais' => 'Hospital / Unidade',
            'cedulaprofissional' => 'Cédula Profissional',
        ];
    }

    public function getHospital()
    {
        return $this->hasOne(Hospital::class, ['idhospitais' => 'idhospitais']);
    }

    public function getUtilizador()
    {
        return $this->hasOne(User::class, ['id' => 'idutilizador']);
    }
}
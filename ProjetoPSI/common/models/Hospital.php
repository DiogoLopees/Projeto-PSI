<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Hospital extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%hospitais}}';
    }

    public function rules(): array
    {
        return [
            [['nome', 'morada', 'telefone'], 'required'],
            ['nome', 'string', 'max' => 150],
            ['morada', 'string', 'max' => 255],
            ['telefone', 'string', 'max' => 20],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'idhospitais' => 'ID',
            'nome' => 'Unidade / Hospital',
            'morada' => 'Morada / Localidade',
            'telefone' => 'Telefone',
        ];
    }

    public function getProfissionais()
    {
        return $this->hasMany(Profissional::class, ['idhospitais' => 'idhospitais']);
    }
}
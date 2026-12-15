<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Disponibilidade extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%disponibilidades}}';
    }

    public function rules(): array
    {
        return [
            [['idprofissional', 'diadasemana', 'horainicio', 'horafim'], 'required'],
            ['idprofissional', 'integer'],
            ['diadasemana', 'string', 'max' => 30],
            [['horainicio', 'horafim'], 'safe'],
            ['idprofissional', 'exist', 'skipOnError' => true, 'targetClass' => Profissional::class, 'targetAttribute' => ['idprofissional' => 'idprofissional']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'iddisponibilidade' => 'ID',
            'idprofissional' => 'Profissional',
            'diadasemana' => 'Dia da Semana',
            'horainicio' => 'Hora de Início',
            'horafim' => 'Hora de Fim',
        ];
    }

    public function getProfissional()
    {
        return $this->hasOne(Profissional::class, ['idprofissional' => 'idprofissional']);
    }
}
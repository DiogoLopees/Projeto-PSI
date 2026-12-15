<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Sessao extends ActiveRecord
{
    public const ESTADO_AGENDADA = 'agendada';
    public const ESTADO_REMARCADA = 'remarcada';
    public const ESTADO_CONCLUIDA = 'concluida';
    public const ESTADO_CANCELADA = 'cancelada';

    public static function tableName(): string
    {
        return '{{%sessoes}}';
    }

    public function rules(): array
    {
        return [
            [['idutente', 'idprofissional', 'idespecialidade', 'idsala', 'datashora'], 'required'],
            [['idutente', 'idprofissional', 'idespecialidade', 'idsala'], 'integer'],
            ['datashora', 'safe'],
            ['estado', 'string', 'max' => 40],
            ['estado', 'default', 'value' => self::ESTADO_AGENDADA],
            ['estado', 'in', 'range' => [
                self::ESTADO_AGENDADA,
                self::ESTADO_REMARCADA,
                self::ESTADO_CONCLUIDA,
                self::ESTADO_CANCELADA,
            ]],
            ['idutente', 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['idutente' => 'id']],
            ['idprofissional', 'exist', 'skipOnError' => true, 'targetClass' => Profissional::class, 'targetAttribute' => ['idprofissional' => 'idprofissional']],
            ['idespecialidade', 'exist', 'skipOnError' => true, 'targetClass' => Especialidade::class, 'targetAttribute' => ['idespecialidade' => 'idespecialidade']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'idsessao' => 'ID',
            'idutente' => 'Utente',
            'idprofissional' => 'Profissional',
            'idespecialidade' => 'Especialidade',
            'idsala' => 'Sala',
            'datashora' => 'Data e Hora',
            'estado' => 'Estado',
        ];
    }

    public function getUtente()
    {
        return $this->hasOne(User::class, ['id' => 'idutente']);
    }

    public function getProfissional()
    {
        return $this->hasOne(Profissional::class, ['idprofissional' => 'idprofissional']);
    }

    public function getEspecialidade()
    {
        return $this->hasOne(Especialidade::class, ['idespecialidade' => 'idespecialidade']);
    }
}
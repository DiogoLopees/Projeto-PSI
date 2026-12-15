<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Especialidade extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%especialidades}}';
    }

    public function rules(): array
    {
        return [
            [['designacao'], 'required'],
            ['designacao', 'string', 'max' => 150],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'idespecialidade' => 'ID',
            'designacao' => 'Especialidade',
        ];
    }

    public function getSessoes()
    {
        return $this->hasMany(Sessao::class, ['idespecialidade' => 'idespecialidade']);
    }
}
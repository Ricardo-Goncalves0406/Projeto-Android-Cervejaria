<?php

namespace app\models;

use yii\db\ActiveRecord;

/** Cerveja marcada como favorita por um utilizador. */
class Favorito extends ActiveRecord
{
    public static function tableName()
    {
        return 'favorito';
    }

    public function getCerveja()
    {
        return $this->hasOne(Cerveja::class, ['id' => 'cerveja_id']);
    }

    public function fields()
    {
        return ['id', 'cerveja_id', 'cerveja'];
    }
}

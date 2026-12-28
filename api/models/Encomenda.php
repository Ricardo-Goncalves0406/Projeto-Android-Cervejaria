<?php

namespace app\models;

use yii\db\ActiveRecord;

/** Encomenda submetida por um utilizador (criada a partir do carrinho). */
class Encomenda extends ActiveRecord
{
    public static function tableName()
    {
        return 'encomenda';
    }

    public function getLinhas()
    {
        return $this->hasMany(EncomendaLinha::class, ['encomenda_id' => 'id']);
    }

    public function fields()
    {
        return ['id', 'total', 'estado', 'morada_entrega', 'created_at', 'linhas'];
    }
}

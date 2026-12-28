<?php

namespace app\models;

use yii\db\ActiveRecord;

/** Linha de uma encomenda (guarda o preço da altura da compra). */
class EncomendaLinha extends ActiveRecord
{
    public static function tableName()
    {
        return 'encomenda_linha';
    }

    public function getCerveja()
    {
        return $this->hasOne(Cerveja::class, ['id' => 'cerveja_id']);
    }

    public function fields()
    {
        return [
            'id',
            'cerveja_id',
            'cerveja_nome' => function () {
                return $this->cerveja ? $this->cerveja->nome : null;
            },
            'quantidade',
            'preco_unit',
        ];
    }
}

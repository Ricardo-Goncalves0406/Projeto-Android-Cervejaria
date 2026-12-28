<?php

namespace app\models;

use yii\db\ActiveRecord;

/** Linha do carrinho de compras de um utilizador. */
class CarrinhoItem extends ActiveRecord
{
    public static function tableName()
    {
        return 'carrinho_item';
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
            'quantidade',
            'cerveja',
            'subtotal' => function () {
                return round($this->quantidade * $this->cerveja->preco, 2);
            },
        ];
    }
}

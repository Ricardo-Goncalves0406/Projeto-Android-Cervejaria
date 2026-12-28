<?php

namespace app\models;

use yii\db\ActiveRecord;

/** Cerveja do catálogo (só leitura através da API). */
class Cerveja extends ActiveRecord
{
    public static function tableName()
    {
        return 'cerveja';
    }

    public function fields()
    {
        return ['id', 'nome', 'marca', 'estilo', 'origem', 'formato',
            'teor_alcoolico', 'descricao', 'preco', 'imagem_url'];
    }
}

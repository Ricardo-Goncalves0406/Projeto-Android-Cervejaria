<?php

namespace app\modules\api\controllers;

use app\models\CarrinhoItem;
use app\models\Encomenda;
use app\models\EncomendaLinha;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\UnprocessableEntityHttpException;

/** Encomendas do utilizador autenticado. */
class EncomendaController extends BaseController
{
    /** GET /api/encomendas */
    public function actionIndex()
    {
        return Encomenda::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('linhas.cerveja')
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /** GET /api/encomendas/2 */
    public function actionView($id)
    {
        $encomenda = Encomenda::find()
            ->where(['id' => $id, 'user_id' => Yii::$app->user->id])
            ->with('linhas.cerveja')
            ->one();
        if (!$encomenda) {
            throw new NotFoundHttpException('Encomenda não encontrada.');
        }
        return $encomenda;
    }

    /**
     * POST /api/encomendas  {morada_entrega?}
     * Converte o carrinho numa encomenda e esvazia o carrinho (numa transação).
     */
    public function actionCreate()
    {
        $user = Yii::$app->user->identity;
        $body = Yii::$app->request->bodyParams;

        $itens = CarrinhoItem::find()
            ->where(['user_id' => $user->id])
            ->with('cerveja')
            ->all();
        if (!$itens) {
            throw new UnprocessableEntityHttpException('O carrinho está vazio.');
        }

        $morada = trim(isset($body['morada_entrega']) ? $body['morada_entrega'] : (string) $user->morada);
        if ($morada === '') {
            throw new UnprocessableEntityHttpException('Indique a morada de entrega.');
        }

        $transacao = Yii::$app->db->beginTransaction();
        try {
            $encomenda = new Encomenda();
            $encomenda->user_id = $user->id;
            $encomenda->estado = 'pendente';
            $encomenda->morada_entrega = $morada;
            $encomenda->total = 0;
            $encomenda->save(false);

            $total = 0;
            foreach ($itens as $item) {
                $linha = new EncomendaLinha();
                $linha->encomenda_id = $encomenda->id;
                $linha->cerveja_id = $item->cerveja_id;
                $linha->quantidade = $item->quantidade;
                $linha->preco_unit = $item->cerveja->preco;
                $linha->save(false);

                $total += $item->quantidade * $item->cerveja->preco;
                $item->delete();
            }
            $encomenda->total = round($total, 2);
            $encomenda->save(false);

            $transacao->commit();
        } catch (\Exception $e) {
            $transacao->rollBack();
            throw $e;
        }

        $encomenda->refresh();
        Yii::$app->response->statusCode = 201;
        return $encomenda;
    }
}

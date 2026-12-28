<?php

namespace app\modules\api\controllers;

use app\models\Cerveja;
use app\models\CarrinhoItem;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\UnprocessableEntityHttpException;

/** CRUD completo do carrinho do utilizador autenticado. */
class CarrinhoController extends BaseController
{
    /** GET /api/carrinho  ->  {itens: [...], total: 12.5} */
    public function actionIndex()
    {
        $itens = CarrinhoItem::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('cerveja')
            ->all();

        $total = 0;
        foreach ($itens as $item) {
            $total += $item->quantidade * $item->cerveja->preco;
        }
        return ['itens' => $itens, 'total' => round($total, 2)];
    }

    /** POST /api/carrinho  {cerveja_id, quantidade?}  (se já existir, soma a quantidade) */
    public function actionCreate()
    {
        $body = Yii::$app->request->bodyParams;
        $cervejaId = (int) (isset($body['cerveja_id']) ? $body['cerveja_id'] : 0);
        $quantidade = (int) (isset($body['quantidade']) ? $body['quantidade'] : 1);

        if ($quantidade < 1) {
            throw new UnprocessableEntityHttpException('A quantidade tem de ser pelo menos 1.');
        }
        if (!Cerveja::findOne($cervejaId)) {
            throw new NotFoundHttpException('Cerveja não encontrada.');
        }

        $item = CarrinhoItem::findOne(['user_id' => Yii::$app->user->id, 'cerveja_id' => $cervejaId]);
        if ($item) {
            $item->quantidade += $quantidade;
        } else {
            $item = new CarrinhoItem();
            $item->user_id = Yii::$app->user->id;
            $item->cerveja_id = $cervejaId;
            $item->quantidade = $quantidade;
        }
        $item->save(false);

        Yii::$app->response->statusCode = 201;
        return $item;
    }

    /** PUT /api/carrinho/3  {quantidade} */
    public function actionUpdate($id)
    {
        $item = $this->findItem($id);
        $body = Yii::$app->request->bodyParams;
        $quantidade = (int) (isset($body['quantidade']) ? $body['quantidade'] : 0);

        if ($quantidade < 1) {
            throw new UnprocessableEntityHttpException('A quantidade tem de ser pelo menos 1.');
        }
        $item->quantidade = $quantidade;
        $item->save(false);
        return $item;
    }

    /**
     * DELETE /api/carrinho/3
     * Devolve 200 com JSON (e não 204 vazio) porque o Volley/JsonObjectRequest
     * dá erro de parsing quando a resposta vem sem corpo.
     */
    public function actionDelete($id)
    {
        $this->findItem($id)->delete();
        return ['mensagem' => 'Item removido do carrinho.'];
    }

    private function findItem($id)
    {
        $item = CarrinhoItem::findOne(['id' => $id, 'user_id' => Yii::$app->user->id]);
        if (!$item) {
            throw new NotFoundHttpException('Item do carrinho não encontrado.');
        }
        return $item;
    }
}

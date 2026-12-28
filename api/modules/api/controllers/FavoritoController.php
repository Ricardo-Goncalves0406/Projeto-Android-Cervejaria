<?php

namespace app\modules\api\controllers;

use app\models\Cerveja;
use app\models\Favorito;
use Yii;
use yii\web\NotFoundHttpException;

/** Favoritos do utilizador autenticado. */
class FavoritoController extends BaseController
{
    /** GET /api/favoritos */
    public function actionIndex()
    {
        return Favorito::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('cerveja')
            ->all();
    }

    /** POST /api/favoritos  {cerveja_id}  (idempotente) */
    public function actionCreate()
    {
        $body = Yii::$app->request->bodyParams;
        $cervejaId = (int) (isset($body['cerveja_id']) ? $body['cerveja_id'] : 0);

        if (!Cerveja::findOne($cervejaId)) {
            throw new NotFoundHttpException('Cerveja não encontrada.');
        }

        $favorito = Favorito::findOne(['user_id' => Yii::$app->user->id, 'cerveja_id' => $cervejaId]);
        if (!$favorito) {
            $favorito = new Favorito();
            $favorito->user_id = Yii::$app->user->id;
            $favorito->cerveja_id = $cervejaId;
            $favorito->save(false);
            Yii::$app->response->statusCode = 201;
        }
        return $favorito;
    }

    /** DELETE /api/favoritos/5   (5 = id da CERVEJA, mais simples para a app) */
    public function actionDelete($cerveja_id)
    {
        $favorito = Favorito::findOne(['user_id' => Yii::$app->user->id, 'cerveja_id' => $cerveja_id]);
        if (!$favorito) {
            throw new NotFoundHttpException('Favorito não encontrado.');
        }
        $favorito->delete();
        return ['mensagem' => 'Favorito removido.'];
    }
}

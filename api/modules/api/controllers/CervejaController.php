<?php

namespace app\modules\api\controllers;

use app\models\Cerveja;
use Yii;
use yii\web\NotFoundHttpException;

/** Catálogo (leitura pública). Master = index, Detail = view. */
class CervejaController extends ApiController
{
    /** GET /api/cervejas?pesquisa=lager&estilo=Stout&marca=Super Bock */
    public function actionIndex()
    {
        $request = Yii::$app->request;
        $query = Cerveja::find();

        $pesquisa = $request->get('pesquisa');
        if ($pesquisa) {
            $query->andWhere(['or',
                ['like', 'nome', $pesquisa],
                ['like', 'marca', $pesquisa],
                ['like', 'estilo', $pesquisa],
            ]);
        }
        $query->andFilterWhere(['estilo' => $request->get('estilo')]);
        $query->andFilterWhere(['marca' => $request->get('marca')]);

        return $query->orderBy('nome')->all();
    }

    /** GET /api/cervejas/5 */
    public function actionView($id)
    {
        $cerveja = Cerveja::findOne($id);
        if (!$cerveja) {
            throw new NotFoundHttpException('Cerveja não encontrada.');
        }
        return $cerveja;
    }
}

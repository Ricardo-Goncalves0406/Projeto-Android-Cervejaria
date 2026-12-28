<?php

namespace app\modules\api\controllers;

use Yii;

/** Perfil do utilizador autenticado. */
class PerfilController extends BaseController
{
    /** GET /api/perfil */
    public function actionView()
    {
        return Yii::$app->user->identity;
    }

    /** PUT /api/perfil  {nome?, email?, telefone?, morada?, nova_password?} */
    public function actionUpdate()
    {
        $user = Yii::$app->user->identity;
        $body = Yii::$app->request->bodyParams;

        $user->load($body, '');

        if (!empty($body['nova_password'])) {
            if (strlen($body['nova_password']) < 6) {
                Yii::$app->response->statusCode = 422;
                return ['nova_password' => ['A password tem de ter pelo menos 6 caracteres.']];
            }
            $user->setPassword($body['nova_password']);
        }

        if (!$user->save()) {
            Yii::$app->response->statusCode = 422;
            return $user->getErrors();
        }
        return $user;
    }
}

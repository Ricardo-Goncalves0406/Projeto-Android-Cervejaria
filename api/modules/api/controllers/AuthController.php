<?php

namespace app\modules\api\controllers;

use app\models\User;
use Yii;
use yii\web\UnauthorizedHttpException;

/** Registo e login (rotas públicas, sem token). */
class AuthController extends ApiController
{
    /** POST /api/auth/registo  {username, email, password, nome, telefone?, morada?} */
    public function actionRegisto()
    {
        $user = new User();
        $user->scenario = 'registo';
        $user->load(Yii::$app->request->bodyParams, '');

        if (!$user->validate()) {
            Yii::$app->response->statusCode = 422;
            return $user->getErrors();
        }

        $user->setPassword($user->password);
        $user->generateAccessToken();
        $user->save(false);

        Yii::$app->response->statusCode = 201;
        return ['token' => $user->access_token, 'user' => $user];
    }

    /** POST /api/auth/login  {username, password} */
    public function actionLogin()
    {
        $body = Yii::$app->request->bodyParams;
        $user = User::findOne(['username' => isset($body['username']) ? $body['username'] : '']);

        if (!$user || !$user->validatePassword(isset($body['password']) ? $body['password'] : '')) {
            throw new UnauthorizedHttpException('Credenciais inválidas.');
        }

        $user->generateAccessToken();   // novo token em cada login
        $user->save(false, ['access_token']);

        return ['token' => $user->access_token, 'user' => $user];
    }
}

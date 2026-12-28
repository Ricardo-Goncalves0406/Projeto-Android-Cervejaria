<?php

namespace app\modules\api\controllers;

use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

/**
 * Base de todos os controllers protegidos.
 * Autenticação: cabeçalho "Authorization: Bearer <token>"
 * ou, em alternativa, "?access-token=<token>" no URL.
 */
class BaseController extends ApiController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [
                HttpBearerAuth::class,
                ['class' => QueryParamAuth::class, 'tokenParam' => 'access-token'],
            ],
        ];
        return $behaviors;
    }
}

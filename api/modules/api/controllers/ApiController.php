<?php

namespace app\modules\api\controllers;

use yii\rest\Controller;
use yii\web\Response;

/** Base de todos os controllers: responde sempre em JSON (mesmo no browser). */
class ApiController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats'] = ['application/json' => Response::FORMAT_JSON];
        return $behaviors;
    }
}

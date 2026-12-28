<?php

return [
    'id' => 'cervejaria-api',
    'basePath' => dirname(__DIR__),
    'language' => 'pt',               // mensagens de validação em português
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'modules' => [
        'api' => ['class' => 'app\modules\api\Module'],
    ],
    'components' => [
        // A API usa token: não há cookies, sessões nem CSRF
        'request' => [
            'enableCookieValidation' => false,
            'enableCsrfValidation' => false,
            'parsers' => ['application/json' => 'yii\web\JsonParser'],
        ],
        'response' => ['format' => 'json'],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableSession' => false,
            'loginUrl' => null,
        ],
        'db' => require __DIR__ . '/db.php',
        'cache' => ['class' => 'yii\caching\FileCache'],
        // Erros do servidor ficam em runtime/logs/app.log
        'log' => [
            'targets' => [
                ['class' => 'yii\log\FileTarget', 'levels' => ['error', 'warning'], 'logVars' => []],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'POST api/auth/registo' => 'api/auth/registo',
                'POST api/auth/login'   => 'api/auth/login',

                'GET api/cervejas'                => 'api/cerveja/index',
                'GET api/cervejas/<id:\d+>'       => 'api/cerveja/view',

                'GET api/carrinho'                => 'api/carrinho/index',
                'POST api/carrinho'               => 'api/carrinho/create',
                'PUT api/carrinho/<id:\d+>'       => 'api/carrinho/update',
                'DELETE api/carrinho/<id:\d+>'    => 'api/carrinho/delete',

                'GET api/favoritos'                      => 'api/favorito/index',
                'POST api/favoritos'                     => 'api/favorito/create',
                'DELETE api/favoritos/<cerveja_id:\d+>'  => 'api/favorito/delete',

                'GET api/encomendas'              => 'api/encomenda/index',
                'GET api/encomendas/<id:\d+>'     => 'api/encomenda/view',
                'POST api/encomendas'             => 'api/encomenda/create',

                'GET api/perfil'                  => 'api/perfil/view',
                'PUT api/perfil'                  => 'api/perfil/update',
            ],
        ],
    ],
];

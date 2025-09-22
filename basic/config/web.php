<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'response' => [
            'formatters' => [
                \yii\web\Response::FORMAT_RAW => [
                    'class' => 'yii\web\ResponseFormatterInterface',
                ],
            ],
            'on beforeSend' => function ($event) {
                $response = $event->sender;
                if ($response->format == \yii\web\Response::FORMAT_RAW) {
                    $response->headers->set('Accept-Ranges', 'bytes');
                    $response->headers->set('Content-Length', $response->data['fileSize'] ?? null);
                }
            },
        ],
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'enableCsrfValidation' => true,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],

            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '9FFkMD-Nak-Fb9-uD48tYL3PlbyPNbq6',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'],
            'identityCookie' => [
                'name' => '_identity-filemanager',
                'httpOnly' => true,
                'secure' => false,
            ],
        ],
        'session' => [
            'name' => 'filemanager-session',
            'class' => 'yii\web\Session',
            'cookieParams' => [
                'httpOnly' => true,
                'secure' => false, // поставьте true если используете HTTPS
            ],
            'timeout' => 3600,
            'useCookies' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'datetimeFormat' => 'php:d.m.Y H:i',
            'dateFormat' => 'php:d.m.Y',
            'timeFormat' => 'php:H:i',
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'document' => 'document/index',
                'document/<folder_id:\d+>' => 'document/index',

                'documents/create-folder' => 'documents/create-folder',
                'documents/rename-folder' => 'documents/rename-folder',
                'documents/delete-folder' => 'documents/delete-folder',
                'documents/folder-properties/<id:\d+>' => 'documents/folder-properties',
                'documents/folder-properties' => 'documents/folder-properties',

                // Можно также использовать шаблонное правило
                'documents/<action>' => 'documents/<action>',

                'search' => 'search/index',
                'search/global' => 'search/global',
                'search/check-folder-access' => 'search/check-folder-access',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;

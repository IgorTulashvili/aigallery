<?php

namespace app\controllers\api;

use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;

class BaseActiveController extends ActiveController
{
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $authenticator = $behaviors['authenticator'] ?? null;
        unset($behaviors['authenticator']);

        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['Authorization', 'Content-Type'],
                'Access-Control-Allow-Credentials' => false,
                'Access-Control-Max-Age' => 86400,
            ],
        ];

        $behaviors['authenticator'] = $authenticator ?? [
            'class' => HttpBearerAuth::class,
        ];
        $behaviors['authenticator']['class'] = HttpBearerAuth::class;
        $behaviors['authenticator']['optional'] = $this->optionalActions();

        return $behaviors;
    }

    protected function optionalActions(): array
    {
        return ['index', 'view', 'options'];
    }
}

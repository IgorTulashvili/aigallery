<?php

namespace app\controllers\api;

use app\models\LoginRequest;
use app\models\User;
use Yii;
use yii\web\UnauthorizedHttpException;
use yii\web\UnprocessableEntityHttpException;

class AuthController extends BaseApiController
{
    public function verbs(): array
    {
        return [
            'login' => ['POST', 'OPTIONS'],
            'options' => ['OPTIONS'],
        ];
    }

    public function actionLogin(): array
    {
        $model = new LoginRequest();
        $model->load(Yii::$app->request->getBodyParams(), '');

        if (!$model->validate()) {
            throw new UnprocessableEntityHttpException(json_encode($model->getFirstErrors(), JSON_UNESCAPED_UNICODE));
        }

        $user = User::findByUsername($model->username);
        if ($user === null || !$user->validatePassword($model->password) || $user->username !== 'admin') {
            throw new UnauthorizedHttpException('Invalid credentials.');
        }

        return ['token' => $user->accessToken];
    }

    public function actionOptions(): void
    {
        Yii::$app->response->statusCode = 204;
    }
}

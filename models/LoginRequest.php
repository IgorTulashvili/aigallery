<?php

namespace app\models;

use yii\base\Model;

class LoginRequest extends Model
{
    public $username;
    public $password;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            [['username', 'password'], 'string'],
        ];
    }
}

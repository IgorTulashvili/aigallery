<?php

namespace app\controllers\api;

use app\models\Album;

class AlbumsController extends BaseActiveController
{
    public $modelClass = Album::class;

    public function actions(): array
    {
        $actions = parent::actions();
        unset($actions['delete'], $actions['update'], $actions['create'], $actions['view']);

        $actions['index']['prepareDataProvider'] = function () {
            return new \yii\data\ActiveDataProvider([
                'query' => Album::find()->orderBy(['id' => SORT_ASC]),
                'pagination' => false,
            ]);
        };

        $actions['create'] = [
            'class' => \yii\rest\CreateAction::class,
            'modelClass' => $this->modelClass,
            'checkAccess' => [$this, 'checkAccess'],
        ];

        return $actions;
    }

    protected function optionalActions(): array
    {
        return ['index', 'options'];
    }
}

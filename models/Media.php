<?php

namespace app\models;

use yii\db\ActiveRecord;

class Media extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%media}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'url', 'type'], 'required'],
            [['album_id'], 'integer'],
            [['created_at'], 'safe'],
            [['title', 'url'], 'string', 'max' => 255],
            [['aspect_ratio'], 'string', 'max' => 20],
            [['type'], 'in', 'range' => ['image', 'video']],
            [
                ['album_id'],
                'exist',
                'targetClass' => Album::class,
                'targetAttribute' => ['album_id' => 'id'],
                'skipOnEmpty' => true,
            ],
        ];
    }

    public function fields(): array
    {
        return [
            'id',
            'title',
            'url',
            'type',
            'albumId' => static fn(self $model) => $model->album_id === null ? null : (int) $model->album_id,
            'aspectRatio' => 'aspect_ratio',
            'createdAt' => static fn(self $model) => $model->created_at === null
                ? null
                : gmdate('Y-m-d\TH:i:s\Z', strtotime($model->created_at)),
        ];
    }

    public function beforeSave($insert): bool
    {
        if ($insert && empty($this->created_at)) {
            $this->created_at = gmdate('Y-m-d H:i:s');
        }

        return parent::beforeSave($insert);
    }

    public function getAlbum()
    {
        return $this->hasOne(Album::class, ['id' => 'album_id']);
    }
}

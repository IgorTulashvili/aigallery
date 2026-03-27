<?php

namespace app\models;

use yii\db\ActiveRecord;

class Album extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%albums}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'slug'], 'required'],
            [['title', 'slug'], 'string', 'max' => 255],
            [['slug'], 'unique'],
        ];
    }

    public function fields(): array
    {
        return [
            'id',
            'title',
            'slug',
        ];
    }

    public function getMedia()
    {
        return $this->hasMany(Media::class, ['album_id' => 'id']);
    }
}

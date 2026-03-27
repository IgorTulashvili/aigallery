<?php

use yii\db\Migration;

class m260327_090000_create_gallery_tables extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%albums}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'slug' => $this->string()->notNull()->unique(),
        ], $tableOptions);

        $this->createTable('{{%media}}', [
            'id' => $this->primaryKey(),
            'album_id' => $this->integer()->null(),
            'title' => $this->string()->notNull(),
            'url' => $this->string()->notNull(),
            'type' => $this->string(16)->notNull(),
            'aspect_ratio' => $this->string(20)->null(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ], $tableOptions);

        $this->createIndex('idx-media-album_id', '{{%media}}', 'album_id');
        $this->addForeignKey(
            'fk-media-album_id',
            '{{%media}}',
            'album_id',
            '{{%albums}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-media-album_id', '{{%media}}');
        $this->dropIndex('idx-media-album_id', '{{%media}}');
        $this->dropTable('{{%media}}');
        $this->dropTable('{{%albums}}');
    }
}

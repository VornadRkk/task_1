<?php

declare(strict_types=1);

use yii\db\Migration;

class m260410_000001_create_short_url_tables extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;

        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%short_url}}', [
            'id' => $this->primaryKey(),
            'original_url' => $this->string(2048)->notNull(),
            'short_code' => $this->string(12)->notNull(),
            'hits' => $this->integer()->notNull()->defaultValue(0),
            'last_visited_at' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-short_url-short_code', '{{%short_url}}', 'short_code', true);
        $this->createIndex('idx-short_url-created_at', '{{%short_url}}', 'created_at');

        $this->createTable('{{%short_url_visit}}', [
            'id' => $this->primaryKey(),
            'short_url_id' => $this->integer()->notNull(),
            'ip_address' => $this->string(45)->notNull(),
            'referer' => $this->string(2048)->null(),
            'user_agent' => $this->string(1024)->null(),
            'visited_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-short_url_visit-short_url_id', '{{%short_url_visit}}', 'short_url_id');
        $this->createIndex('idx-short_url_visit-visited_at', '{{%short_url_visit}}', 'visited_at');
        $this->addForeignKey(
            'fk-short_url_visit-short_url_id',
            '{{%short_url_visit}}',
            'short_url_id',
            '{{%short_url}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-short_url_visit-short_url_id', '{{%short_url_visit}}');
        $this->dropTable('{{%short_url_visit}}');
        $this->dropTable('{{%short_url}}');
    }
}

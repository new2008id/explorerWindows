<?php

use yii\db\Migration;

class m250910_065542_add_personal_folder_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'personal_folder_id', $this->integer()->after('group_id'));

        // Добавляем внешний ключ
        $this->addForeignKey(
            'fk_user_personal_folder',
            'user',
            'personal_folder_id',
            'folder',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_user_personal_folder', 'user');
        $this->dropColumn('user', 'personal_folder_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250910_065542_add_personal_folder_to_user cannot be reverted.\n";

        return false;
    }
    */
}

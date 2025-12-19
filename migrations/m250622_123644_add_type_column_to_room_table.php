<?php

use yii\db\Migration;

/**
 * Class m250622_123644_add_type_column_to_room_table
 */
class m250622_123644_add_type_column_to_room_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Check if the column already exists
        $tableSchema = Yii::$app->db->schema->getTableSchema('room');
        if ($tableSchema === null || !isset($tableSchema->columns['type'])) {
            $this->addColumn('room', 'type', $this->string()->notNull()->defaultValue('Bedsitter'));
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('room', 'type');
    }
}

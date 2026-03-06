<?php

use yii\db\Migration;

class m260306_171800_create_loan_request_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('loan_request', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'amount' => $this->integer()->notNull(),
            'term' => $this->integer()->notNull(),
            'status' => $this->string()->notNull()->defaultValue('pending'),
            'created_at' => $this->integer()->notNull()->defaultValue(time()),
            'updated_at' => $this->integer()->notNull()->defaultValue(time()),
        ]);
        $this->createIndex('idx_loan_request_user_id', 'loan_request', 'user_id');
        $this->execute("CREATE UNIQUE INDEX ux_loan_request_user_approved ON loan_request (user_id) WHERE status = 'approved'");
    }

    public function safeDown()
    {
        $this->execute("DROP INDEX IF EXISTS ux_loan_request_user_approved");
        $this->dropTable('loan_request');
    }
}

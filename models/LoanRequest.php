<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $user_id
 * @property int $amount
 * @property int $term
 * @property string $status
 * @property int $created_at
 * @property int $updated_at
 */
class LoanRequest extends ActiveRecord
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_PROCESSING = 'processing';

    public const DELAY_MIN = 0;
    public const DELAY_MAX = 60;
    public const APPROVE_MIN = 0;
    public const APPROVE_MAX = 100;

    /**
     * @inheritdoc
     */
    public static function tableName(): string
    {
        return 'loan_request';
    }

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['user_id', 'amount', 'term'], 'required'],
            [['user_id', 'amount', 'term'], 'integer', 'min' => 1],
            [['status'], 'string'],
        ];
    }
}

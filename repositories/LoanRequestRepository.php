<?php

namespace app\repositories;

use app\models\LoanRequest;
use yii\db\Connection;

class LoanRequestRepository
{
    private Connection $db;

    /**
     * @param Connection $db
     */
    public function __construct(Connection $db)
    {
        $this->db = $db;
    }

    /**
     * @param LoanRequest $loanRequest
     * @return bool
     */
    public function save(LoanRequest $loanRequest): bool
    {
        return $loanRequest->save(false);
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function hasApprovedForUser(int $userId): bool
    {
        return LoanRequest::find()
            ->where(['user_id' => $userId, 'status' => LoanRequest::STATUS_APPROVED])
            ->exists();
    }

    /**
     * @return array|null
     */
    public function fetchPendingForProcessing(): ?array
    {
        $row = $this->db->createCommand(
            'SELECT id, user_id FROM loan_request WHERE status = :status FOR UPDATE SKIP LOCKED LIMIT 1',
            [':status' => LoanRequest::STATUS_PENDING]
        )->queryOne();

        return $row ?: null;
    }

    /**
     * @param int $id
     * @return int
     */
    public function markProcessing(int $id): int
    {
        return (int)$this->db->createCommand()->update('loan_request', [
            'status' => LoanRequest::STATUS_PROCESSING,
            'updated_at' => time(),
        ], ['id' => $id, 'status' => LoanRequest::STATUS_PENDING])->execute();
    }

    /**
     * @param int $userId
     * @return bool
     */
    public function hasApprovedForUserForUpdate(int $userId): bool
    {
        return (bool)$this->db->createCommand(
            'SELECT 1 FROM loan_request WHERE user_id = :uid AND status = :st FOR UPDATE LIMIT 1',
            [':uid' => $userId, ':st' => LoanRequest::STATUS_APPROVED]
        )->queryScalar();
    }

    /**
     * @param int $id
     * @param string $finalStatus
     * @return int
     */
    public function finalizeStatus(int $id, string $finalStatus): int
    {
        return (int)$this->db->createCommand()->update('loan_request', [
            'status' => $finalStatus,
            'updated_at' => time(),
        ], ['id' => $id, 'status' => LoanRequest::STATUS_PROCESSING])->execute();
    }

    /**
     * @param int $id
     * @return int
     */
    public function revertToPending(int $id): int
    {
        return (int)$this->db->createCommand()->update('loan_request', [
            'status' => LoanRequest::STATUS_PENDING,
            'updated_at' => time(),
        ], ['id' => $id, 'status' => LoanRequest::STATUS_PROCESSING])->execute();
    }
}

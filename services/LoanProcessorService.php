<?php

namespace app\services;

use Yii;
use app\models\LoanRequest;
use app\repositories\LoanRequestRepository;
use yii\db\Connection;

class LoanProcessorService
{
    private LoanRequestRepository $repo;
    private Connection $db;

    public int $approveProbability = 10;

    /**
     * @param LoanRequestRepository $repo
     * @param Connection $db
     */
    public function __construct(LoanRequestRepository $repo, Connection $db)
    {
        $this->repo = $repo;
        $this->db = $db;
    }

    /**
     * @param int $delay
     * @return void
     */
    public function processAll(int $delay = 0): void
    {
        $delay = max(LoanRequest::DELAY_MIN, min(LoanRequest::DELAY_MAX, $delay));
        $p = (int)$this->approveProbability;

        $requests = LoanRequest::find()->where(['status' => LoanRequest::STATUS_PENDING])->all();

        foreach ($requests as $request) {
            try {
                $request->status = LoanRequest::STATUS_PROCESSING;
                $request->save(false);

                if ($delay > 0) {
                    sleep($delay);
                }

                $this->db->transaction(function () use ($request, $p): void {
                    $approvedExists = $this->repo->hasApprovedForUserForUpdate($request->user_id);

                    $finalStatus = LoanRequest::STATUS_DECLINED;
                    if (!$approvedExists && mt_rand(1, 100) <= $p) {
                        $finalStatus = LoanRequest::STATUS_APPROVED;
                    }

                    $request->status = $finalStatus;
                    $request->updated_at = time();
                    $request->save(false);
                });
            } catch (\Throwable $e) {
            }
        }
    }
}

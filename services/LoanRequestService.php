<?php

namespace app\services;

use app\models\LoanRequest;
use app\repositories\LoanRequestRepository;
use yii\web\HttpException;

class LoanRequestService
{
    private LoanRequestRepository $repository;

    /**
     * @param LoanRequestRepository $repository
     */
    public function __construct(LoanRequestRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param array $data
     * @return LoanRequest
     * @throws HttpException
     */
    public function create(array $data): LoanRequest
    {
        $model = new LoanRequest();
        $model->load($data, '');
        $model->status = LoanRequest::STATUS_PENDING;
        $now = time();
        $model->created_at = $now;
        $model->updated_at = $now;

        if (!$model->validate()) {
            throw new HttpException(400, 'Invalid data');
        }

        if ($this->repository->hasApprovedForUser($model->user_id)) {
            throw new HttpException(400, 'User already has an approved loan request');
        }

        if (!$this->repository->save($model)) {
            throw new HttpException(500, 'Could not save loan request');
        }

        return $model;
    }
}

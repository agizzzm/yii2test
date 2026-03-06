<?php

namespace app\controllers;

use app\services\LoanRequestService;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\HttpException;
use yii\web\Response;

class RequestsController extends Controller
{
    public $enableCsrfValidation = false;
    private LoanRequestService $service;

    /**
     * @param string $id
     * @param \yii\base\Module $module
     * @param LoanRequestService $service
     * @param array $config
     */
    public function __construct($id, $module, LoanRequestService $service, $config = [])
    {
        $this->service = $service;
        parent::__construct($id, $module, $config);
    }

    /**
     * @inheritdoc
     */
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function actionCreate(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $loanRequest = $this->service->create(Yii::$app->request->getBodyParams());
            Yii::$app->response->statusCode = 201;
            return ['result' => true, 'id' => (int)$loanRequest->id];
        } catch (HttpException $e) {
            Yii::$app->response->statusCode = $e->statusCode;
            return ['result' => false];
        }
    }
}

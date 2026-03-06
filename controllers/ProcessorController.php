<?php

namespace app\controllers;

use app\services\LoanProcessorService;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class ProcessorController extends Controller
{
    public $enableCsrfValidation = false;
    private LoanProcessorService $service;

    /**
     * @param string $id
     * @param \yii\base\Module $module
     * @param LoanProcessorService $service
     * @param array $config
     */
    public function __construct($id, $module, LoanProcessorService $service, $config = [])
    {
        $this->service = $service;
        parent::__construct($id, $module, $config);
    }

    /**
     * @param int $delay
     * @return array
     */
    public function actionIndex($delay = 0): array
    {
        set_time_limit(0);
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $this->service->processAll((int)$delay);
        } catch (\Throwable $e) {
        }

        return ['result' => true];
    }
}

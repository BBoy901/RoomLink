<?php

namespace app\controllers;

use Yii;
use yii\web\Controller as YiiController;

class Controller extends YiiController
{
    public function behaviors()
    {
        return [
            'sessionSecurity' => [
                'class' => \app\components\SessionSecurityBehavior::class,
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            $storedToken = Yii::$app->session->get('session_token');
            if ($user->session_token !== $storedToken) {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'Session invalid. Please log in again.');
                Yii::$app->response->redirect(['site/login'])->send();
                return false;
            }
        }
        return parent::beforeAction($action);
    }
} 
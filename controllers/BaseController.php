<?php

namespace app\controllers;

use yii\web\Controller;

class BaseController extends \yii\web\Controller
{
    public function behaviors()
    {
        return [
            'sessionSecurity' => [
                'class' => \app\components\SessionSecurityBehavior::class,
            ],
        ];
    }
} 
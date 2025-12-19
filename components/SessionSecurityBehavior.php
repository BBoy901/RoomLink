<?php
namespace app\components;

use Yii;
use yii\base\Behavior;
use yii\web\User;
use yii\web\Controller;

class SessionSecurityBehavior extends Behavior
{
    public function events()
    {
        return [
            Controller::EVENT_BEFORE_ACTION => 'checkSessionSecurity',
        ];
    }

    public function checkSessionSecurity($event)
    {
        $user = Yii::$app->user;
        if ($user->isGuest) {
            return;
        }

        $session = Yii::$app->session;
        $key = '__session_security';

        $userAgent = Yii::$app->request->userAgent;
        $sessionId = $session->getId();

        $expected = [
            'user_id' => $user->id,
            'user_agent' => $userAgent,
            'session_id' => $sessionId,
        ];

        $stored = $session->get($key);

        if ($stored === null) {
            // First login, store the fingerprint
            $session->set($key, $expected);
        } else {
            // Check for mismatch
            if (
                $stored['user_id'] !== $user->id ||
                $stored['user_agent'] !== $userAgent ||
                $stored['session_id'] !== $sessionId
            ) {
                $user->logout();
                Yii::$app->session->setFlash('error', 'Session security check failed. Please log in again.');
                Yii::$app->response->redirect(['/site/login'])->send();
                $event->isValid = false;
                Yii::$app->end();
            }
        }
    }
} 
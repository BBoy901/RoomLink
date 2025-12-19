<?php
namespace app\controllers;

use yii\web\Controller;
use app\models\User;
use app\models\Room;
use app\models\Order;
use app\models\Message;
use Yii;

class DashboardController extends Controller
{
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $role = $user->role;
        
        // Initialize variables
        $totalUsers = 0;
        $totalRooms = 0;
        $totalOrders = 0;
        $totalAgents = 0;
        $totalStudents = 0;
        $myRooms = 0;
        $myOrders = 0;
        $pendingOrders = 0;
        $completedOrders = 0;
        $myMessages = 0;
        
        if ($role === 'admin') {
            // Admin sees all data
            $totalUsers = User::find()->count();
            $totalRooms = Room::find()->count();
            $totalOrders = Order::find()->count();
            $totalAgents = User::find()->where(['role' => 'agent'])->count();
            $totalStudents = User::find()->where(['role' => 'student'])->count();
            $pendingOrders = Order::find()->where(['status' => 'pending'])->count();
            $completedOrders = Order::find()->where(['status' => 'completed'])->count();
        } elseif ($role === 'agent') {
            // Agent sees their own data
            $totalRooms = Room::find()->where(['agent_id' => $user->id])->count();
            $totalOrders = Order::find()
                ->joinWith('room')
                ->where(['room.agent_id' => $user->id])
                ->count();
            $pendingOrders = Order::find()
                ->joinWith('room')
                ->where(['room.agent_id' => $user->id, 'order.status' => 'pending'])
                ->count();
            $completedOrders = Order::find()
                ->joinWith('room')
                ->where(['room.agent_id' => $user->id, 'order.status' => 'completed'])
                ->count();
            $myMessages = Message::find()->where(['sender_id' => $user->id])->count();
        } elseif ($role === 'student') {
            // Student sees their own data
            $totalOrders = Order::find()->where(['student_id' => $user->id])->count();
            $pendingOrders = Order::find()->where(['student_id' => $user->id, 'status' => 'pending'])->count();
            $completedOrders = Order::find()->where(['student_id' => $user->id, 'status' => 'completed'])->count();
            $myMessages = Message::find()->where(['sender_id' => $user->id])->count();
        }
        
        return $this->render('index', [
            'totalUsers' => $totalUsers,
            'totalRooms' => $totalRooms,
            'totalOrders' => $totalOrders,
            'totalAgents' => $totalAgents,
            'totalStudents' => $totalStudents,
            'myRooms' => $myRooms,
            'myOrders' => $myOrders,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
            'myMessages' => $myMessages,
            'role' => $role,
        ]);
    }
} 
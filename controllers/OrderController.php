<?php
namespace app\controllers;

use Yii;
use app\models\Order;
use app\models\OrderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\User;

class OrderController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $params = Yii::$app->request->queryParams;
        // If the user is a student, only show their orders
        if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'student') {
            $params['OrderSearch']['student_id'] = Yii::$app->user->id;
        }
        $dataProvider = $searchModel->search($params);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Order();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user is authorized to update this order
        if (Yii::$app->user->isGuest) {
            throw new \yii\web\ForbiddenHttpException('You must be logged in to update orders.');
        }
        
        $user = Yii::$app->user->identity;
        
        // Only allow students to update their own orders, or agents to update orders for their rooms
        if ($user->role === 'student' && $model->student_id !== $user->id) {
            throw new \yii\web\ForbiddenHttpException('You can only update your own orders.');
        }
        
        if ($user->role === 'agent' && $model->agent_id !== $user->id) {
            throw new \yii\web\ForbiddenHttpException('You can only update orders for your rooms.');
        }
        
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Only allow status updates for security
            $oldStatus = $model->getOldAttribute('status');
            $newStatus = $model->status;
            
            if ($model->save(false)) {
                // Send notification if status changed
                if ($oldStatus !== $newStatus) {
                    $this->sendStatusChangeNotification($model, $oldStatus, $newStatus);
                }
                
                Yii::$app->session->setFlash('success', 'Order updated successfully!');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update order.');
            }
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    public function actionAgent()
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'agent') {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
        }
        // Get all orders for rooms owned by this agent
        $orders = \app\models\Order::find()
            ->joinWith('room')
            ->where(['room.agent_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
        return $this->render('agent', [
            'orders' => $orders,
        ]);
    }

    public function actionOrder($roomId)
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'student') {
            throw new \yii\web\ForbiddenHttpException('Only students can order rooms.');
        }
        $studentId = Yii::$app->user->id;
        $room = \app\models\Room::findOne($roomId);
        if (!$room) {
            throw new \yii\web\NotFoundHttpException('Room not found.');
        }
        // Prevent duplicate orders
        $existingOrder = \app\models\Order::findOne(['student_id' => $studentId, 'room_id' => $roomId]);
        if ($existingOrder) {
            Yii::$app->session->setFlash('info', 'You have already ordered this room.');
            return $this->redirect(['view', 'id' => $existingOrder->id]);
        }
        $order = new \app\models\Order();
        $order->student_id = $studentId;
        $order->room_id = $roomId;
        $order->agent_id = $room->agent_id;
        $order->status = 'pending';
        $order->created_at = time();
        if ($order->save(false)) {
            Yii::$app->session->setFlash('success', 'Order placed successfully!');
            return $this->redirect(['view', 'id' => $order->id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to place order.');
            return $this->redirect(['../room/view', 'id' => $roomId]);
        }
    }

    public function actionApprove($id)
    {
        $order = $this->findModel($id);
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->id != $order->agent_id) {
            throw new \yii\web\ForbiddenHttpException('Only the assigned agent can approve this order.');
        }
        if ($order->status !== 'pending') {
            Yii::$app->session->setFlash('info', 'Order is already processed.');
            return $this->redirect(['view', 'id' => $order->id]);
        }
        $order->status = 'approved';

        // Mark the room as unavailable
        if ($order->room) {
            $order->room->status = 'unavailable';
            $order->room->save(false); // Skip validation, just update status
        }

        if ($order->save()) {
            // Send email to student
            $student = $order->student;
            if ($student && !empty($student->email)) {
                Yii::$app->mailer->compose()
                    ->setTo($student->email)
                    ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                    ->setSubject('Your Room Order Has Been Approved')
                    ->setTextBody("Dear {$student->username},\n\nYour order for room #{$order->room_id} has been approved by the agent. Please log in to your account for more details.\n\nThank you for using RoomLink!")
                    ->send();
            }
            Yii::$app->session->setFlash('success', 'Order approved and student notified by email.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to approve order.');
        }
        return $this->redirect(['view', 'id' => $order->id]);
    }

    public function actionReject($id)
    {
        $order = $this->findModel($id);
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->id != $order->agent_id) {
            throw new \yii\web\ForbiddenHttpException('Only the assigned agent can reject this order.');
        }
        if ($order->status !== 'pending') {
            Yii::$app->session->setFlash('info', 'Order is already processed.');
            return $this->redirect(['view', 'id' => $order->id]);
        }
        $order->status = 'rejected';
        if ($order->save(false)) {
            // Send email to student
            $student = $order->student;
            if ($student && !empty($student->email)) {
                Yii::$app->mailer->compose()
                    ->setTo($student->email)
                    ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                    ->setSubject('Your Room Order Has Been Rejected')
                    ->setTextBody("Dear {$student->username},\n\nYour order for room #{$order->room_id} has been rejected by the agent. Please contact support for more details.\n\nThank you for using RoomLink!")
                    ->send();
            }
            Yii::$app->session->setFlash('success', 'Order rejected and student notified by email.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to reject order.');
        }
        return $this->redirect(['view', 'id' => $order->id]);
    }

    public function actionCancel($id)
    {
        $order = $this->findModel($id);
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'student' || $order->student_id !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Only the student who placed the order can cancel it.');
        }
        if ($order->status !== 'pending') {
            Yii::$app->session->setFlash('info', 'Order cannot be cancelled as it is already processed.');
            return $this->redirect(['view', 'id' => $order->id]);
        }
        $order->status = 'cancelled';
        if ($order->save(false)) {
            // Send email to agent
            $agent = $order->agent;
            if ($agent && !empty($agent->email)) {
                Yii::$app->mailer->compose()
                    ->setTo($agent->email)
                    ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                    ->setSubject('Order Cancelled by Student')
                    ->setTextBody("Dear {$agent->username},\n\nOrder #{$order->id} for room #{$order->room_id} has been cancelled by the student.\n\nThank you for using RoomLink!")
                    ->send();
            }
            Yii::$app->session->setFlash('success', 'Order cancelled successfully and agent notified.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to cancel order.');
        }
        return $this->redirect(['view', 'id' => $order->id]);
    }

    public function actionComplete($id)
    {
        $order = $this->findModel($id);
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity) {
            throw new \yii\web\ForbiddenHttpException('You must be logged in to complete orders.');
        }
        
        $user = Yii::$app->user->identity;
        
        // Allow both students and agents to mark orders as completed
        if ($user->role === 'student' && $order->student_id !== $user->id) {
            throw new \yii\web\ForbiddenHttpException('You can only complete your own orders.');
        }
        
        if ($user->role === 'agent' && $order->agent_id !== $user->id) {
            throw new \yii\web\ForbiddenHttpException('You can only complete orders for your rooms.');
        }
        
        if ($order->status !== 'approved') {
            Yii::$app->session->setFlash('info', 'Order must be approved before it can be completed.');
            return $this->redirect(['view', 'id' => $order->id]);
        }
        
        $order->status = 'completed';
        if ($order->save(false)) {
            // Send email notification
            if ($user->role === 'student') {
                // Student completed - notify agent
                $agent = $order->agent;
                if ($agent && !empty($agent->email)) {
                    Yii::$app->mailer->compose()
                        ->setTo($agent->email)
                        ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                        ->setSubject('Order Marked as Completed by Student')
                        ->setTextBody("Dear {$agent->username},\n\nOrder #{$order->id} for room #{$order->room_id} has been marked as completed by the student.\n\nThank you for using RoomLink!")
                        ->send();
                }
            } else {
                // Agent completed - notify student
                $student = $order->student;
                if ($student && !empty($student->email)) {
                    Yii::$app->mailer->compose()
                        ->setTo($student->email)
                        ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                        ->setSubject('Order Marked as Completed')
                        ->setTextBody("Dear {$student->username},\n\nYour order #{$order->id} for room #{$order->room_id} has been marked as completed by the agent.\n\nThank you for using RoomLink!")
                        ->send();
                }
            }
            
            Yii::$app->session->setFlash('success', 'Order marked as completed successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to complete order.');
        }
        return $this->redirect(['view', 'id' => $order->id]);
    }

    protected function findModel($id)
    {
        if (($model = Order::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    protected function sendStatusChangeNotification($order, $oldStatus, $newStatus)
    {
        $student = $order->student;
        $agent = $order->agent;
        $room = $order->room;
        
        if ($student && !empty($student->email)) {
            $statusMessages = [
                'approved' => "Your order for room '{$room->title}' has been approved! Please contact the agent to proceed with the rental process.",
                'rejected' => "Your order for room '{$room->title}' has been rejected. Please contact support for more information.",
                'completed' => "Your order for room '{$room->title}' has been completed. Thank you for using RoomLink!",
            ];
            
            $message = $statusMessages[$newStatus] ?? "Your order status has been changed from '{$oldStatus}' to '{$newStatus}'.";
            
            Yii::$app->mailer->compose()
                ->setTo($student->email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName'] ?? 'RoomLink'])
                ->setSubject("Order #{$order->id} Status Updated")
                ->setTextBody("Dear {$student->username},\n\n{$message}\n\nOrder Details:\n- Order ID: #{$order->id}\n- Room: {$room->title}\n- Agent: {$agent->email}\n\nThank you for using RoomLink!")
                ->send();
        }
    }
} 
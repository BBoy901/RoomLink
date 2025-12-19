<?php
namespace app\controllers;

use Yii;
use app\models\Message;
use app\models\MessageSearch;
use app\models\Order;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;

class MessageController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete', 'conversation', 'send'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Only authenticated users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'send' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new MessageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // Get user's orders for creating new messages
        $user = Yii::$app->user->identity;
        $orders = [];
        
        if ($user->role === 'student') {
            $orders = Order::find()->with(['room', 'agent'])->where(['student_id' => $user->id])->all();
        } elseif ($user->role === 'agent') {
            $orders = Order::find()->with(['room', 'student'])->joinWith(['room'])->where(['room.agent_id' => $user->id])->all();
        }
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'orders' => $orders,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate($order_id = null)
    {
        $model = new Message();
        
        if ($order_id) {
            $order = Order::findOne($order_id);
            if (!$order) {
                throw new NotFoundHttpException('Order not found.');
            }
            
            // Check if user has permission to message about this order
            $user = Yii::$app->user->identity;
            if ($user->role === 'student' && $order->student_id !== $user->id) {
                throw new NotFoundHttpException('You can only message about your own orders.');
            }
            if ($user->role === 'agent' && $order->agent_id !== $user->id) {
                throw new NotFoundHttpException('You can only message about orders for your rooms.');
            }
            
            $model->order_id = $order_id;
        }
        
        if ($model->load(Yii::$app->request->post())) {
            $model->sender_id = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Message sent successfully!');
                return $this->redirect(['conversation', 'order_id' => $model->order_id]);
            }
        }
        
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionConversation($order_id)
    {
        $order = Order::find()->with(['room', 'student', 'agent'])->where(['id' => $order_id])->one();
        if (!$order) {
            throw new NotFoundHttpException('Order not found.');
        }
        
        // Check if user has permission to view this conversation
        $user = Yii::$app->user->identity;
        if ($user->role === 'student' && $order->student_id !== $user->id) {
            throw new NotFoundHttpException('You can only view conversations for your own orders.');
        }
        if ($user->role === 'agent' && $order->agent_id !== $user->id) {
            throw new NotFoundHttpException('You can only view conversations for orders of your rooms.');
        }
        
        $messages = Message::find()->with(['sender'])->where(['order_id' => $order_id])->orderBy(['created_at' => SORT_ASC])->all();
        
        $newMessage = new Message();
        $newMessage->order_id = $order_id;
        
        return $this->render('conversation', [
            'order' => $order,
            'messages' => $messages,
            'newMessage' => $newMessage,
        ]);
    }

    public function actionSend()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $model = new Message();
        if ($model->load(Yii::$app->request->post())) {
            $model->sender_id = Yii::$app->user->id;
            
            // Validate that user can send message for this order
            $order = Order::findOne($model->order_id);
            if (!$order) {
                return ['success' => false, 'message' => 'Order not found.'];
            }
            
            $user = Yii::$app->user->identity;
            if ($user->role === 'student' && $order->student_id !== $user->id) {
                return ['success' => false, 'message' => 'You can only message about your own orders.'];
            }
            if ($user->role === 'agent' && $order->agent_id !== $user->id) {
                return ['success' => false, 'message' => 'You can only message about orders for your rooms.'];
            }
            
            if ($model->save()) {
                // Reload the model with relationships
                $model->refresh();
                $model->populateRelation('sender', $model->sender);
                
                return [
                    'success' => true, 
                    'message' => 'Message sent successfully!',
                    'messageHtml' => $this->renderPartial('_message', ['message' => $model])
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to send message: ' . json_encode($model->getErrors())];
            }
        }
        
        return ['success' => false, 'message' => 'Invalid data: ' . json_encode(Yii::$app->request->post())];
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Only allow sender to update their own message
        if ($model->sender_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('You can only edit your own messages.');
        }
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Only allow sender to delete their own message
        if ($model->sender_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('You can only delete your own messages.');
        }
        
        $model->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Message::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
} 
<?php
namespace app\controllers;

use Yii;
use app\models\Room;
use app\models\RoomSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class RoomController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete', 'admin', 'agent'],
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
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new RoomSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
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
        $model = new Room();
        
        // Debug: Log the request
        Yii::info('Create room request received', 'room');
        
        if ($model->load(Yii::$app->request->post())) {
            Yii::info('Form data loaded: ' . json_encode($model->attributes), 'room');
            
            $city = trim($model->city);
            $area = trim($model->area);
            
            // First try to find existing location with exact match
            $location = \app\models\Location::findOne(['city' => $city, 'area' => $area]);
            
            // If not found, try to find by city only
            if (!$location && !empty($city)) {
                $location = \app\models\Location::findOne(['city' => $city]);
            }
            
            // If still not found, try to find by area only
            if (!$location && !empty($area)) {
                $location = \app\models\Location::findOne(['area' => $area]);
            }
            
            // If still not found, create new location
            if (!$location) {
                $location = new \app\models\Location();
                $location->city = $city;
                $location->area = $area;
                $location->save(false);
            } else {
                // Update existing location if needed
                $updated = false;
                if (empty($location->city) && !empty($city)) {
                    $location->city = $city;
                    $updated = true;
                }
                if (empty($location->area) && !empty($area)) {
                    $location->area = $area;
                    $updated = true;
                }
                if ($updated) {
                    $location->save(false);
                }
            }
            
            $model->location_id = $location->id;

            if (Yii::$app->user->identity->role === 'agent') {
                $model->agent_id = Yii::$app->user->id;
            } elseif (Yii::$app->user->identity->role === 'admin') {
                $model->agent_id = (int)$model->agent_id;
            }

            $model->imageFiles = \yii\web\UploadedFile::getInstances($model, 'imageFiles');

            // Debug: Log before validation
            Yii::info('About to validate model', 'room');
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                if ($model->validate() && $model->save(false)) {
                    Yii::info('Model saved successfully', 'room');
                    
                    if ($model->imageFiles) {
                        $uploadPath = \Yii::getAlias('@webroot/uploads/');
                        if (!is_dir($uploadPath)) {
                            mkdir($uploadPath, 0777, true);
                        }
                        
                        foreach ($model->imageFiles as $imageFile) {
                            $fileName = uniqid('room_') . '.' . $imageFile->extension;
                            $filePath = $uploadPath . $fileName;
                            if ($imageFile->saveAs($filePath)) {
                                $roomImage = new \app\models\RoomImage();
                                $roomImage->room_id = $model->id;
                                $roomImage->file_path = '/uploads/' . $fileName;
                                $roomImage->save(false);
                            }
                        }
                    }
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Room successfully created!');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                    Yii::error('Model validation failed: ' . json_encode($model->getErrors()), 'room');
                    Yii::$app->session->setFlash('error', 'Failed to create room. Please check the form and try again.');
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error('Exception during room creation: ' . $e->getMessage(), 'room');
                Yii::$app->session->setFlash('error', 'An error occurred: ' . $e->getMessage());
            }
        } else {
            Yii::info('Form data not loaded or validation failed', 'room');
        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->location_id && ($model->city === null || $model->area === null)) {
            $location = \app\models\Location::findOne($model->location_id);
            if ($location) {
                $model->city = $location->city;
                $model->area = $location->area;
            }
        }
        if ($model->load(Yii::$app->request->post())) {
            $city = trim($model->city);
            $area = trim($model->area);
            
            // First try to find existing location with exact match
            $location = \app\models\Location::findOne(['city' => $city, 'area' => $area]);
            
            // If not found, try to find by city only
            if (!$location && !empty($city)) {
                $location = \app\models\Location::findOne(['city' => $city]);
            }
            
            // If still not found, try to find by area only
            if (!$location && !empty($area)) {
                $location = \app\models\Location::findOne(['area' => $area]);
            }
            
            // If still not found, create new location
            if (!$location) {
                $location = new \app\models\Location();
                $location->city = $city;
                $location->area = $area;
                $location->save(false);
            } else {
                // Update existing location if needed
                $updated = false;
                if (empty($location->city) && !empty($city)) {
                    $location->city = $city;
                    $updated = true;
                }
                if (empty($location->area) && !empty($area)) {
                    $location->area = $area;
                    $updated = true;
                }
                if ($updated) {
                    $location->save(false);
                }
            }
            
            $model->location_id = $location->id;

            if (Yii::$app->user->identity->role === 'agent') {
                $model->agent_id = Yii::$app->user->id;
            } elseif (Yii::$app->user->identity->role === 'admin') {
                $model->agent_id = (int)$model->agent_id;
            }

            $model->imageFiles = \yii\web\UploadedFile::getInstances($model, 'imageFiles');
            
            if ($model->save(false)) {
                if ($model->imageFiles) {
                    $uploadPath = \Yii::getAlias('@webroot/uploads/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    
                    foreach ($model->imageFiles as $imageFile) {
                        $fileName = uniqid('room_') . '.' . $imageFile->extension;
                        $filePath = $uploadPath . $fileName;
                        if ($imageFile->saveAs($filePath)) {
                            $roomImage = new \app\models\RoomImage();
                            $roomImage->room_id = $model->id;
                            $roomImage->file_path = '/uploads/' . $fileName;
                            $roomImage->save(false);
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Room successfully updated!');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    public function actionDeleteImage($id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $image = \app\models\RoomImage::findOne($id);
        if (!$image) {
            return ['success' => false, 'message' => 'Image not found'];
        }
        
        // Check if user has permission to delete this image
        $room = $image->room;
        if (!$room) {
            return ['success' => false, 'message' => 'Room not found'];
        }
        
        if (Yii::$app->user->identity->role === 'agent' && $room->agent_id !== Yii::$app->user->id) {
            return ['success' => false, 'message' => 'You can only delete images from your own rooms'];
        }
        
        if (Yii::$app->user->identity->role !== 'admin' && Yii::$app->user->identity->role !== 'agent') {
            return ['success' => false, 'message' => 'Permission denied'];
        }
        
        // Delete the physical file
        $filePath = \Yii::getAlias('@webroot') . $image->file_path;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Delete the database record
        if ($image->delete()) {
            return ['success' => true, 'message' => 'Image deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete image'];
        }
    }

    public function actionAdmin()
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
        }
        $rooms = Room::find()->with(['location', 'roomImages', 'agent'])->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('admin', [
            'rooms' => $rooms,
        ]);
    }

    public function actionUpdateStatus($id)
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
        }
        $room = $this->findModel($id);
        if (Yii::$app->request->isPost && isset(Yii::$app->request->post()['status'])) {
            $room->status = Yii::$app->request->post()['status'];
            $room->save(false);
        }
        return $this->redirect(['admin']);
    }

    public function actionAgent()
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity || Yii::$app->user->identity->role !== 'agent') {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
        }
        $rooms = Room::find()->where(['agent_id' => Yii::$app->user->id])->with(['location', 'roomImages'])->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('agent', [
            'rooms' => $rooms,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Room::find()->with(['location', 'roomImages', 'agent'])->where(['id' => $id])->one()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Fix existing rooms with location issues
     * This method can be called to fix rooms that have incorrect location_id values
     */
    public function actionFixLocations()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Only admins can access this page.');
        }

        $rooms = Room::find()->all();
        $fixed = 0;
        $errors = [];

        foreach ($rooms as $room) {
            try {
                // If room has city/area but no location_id, try to find or create location
                if (($room->city || $room->area) && !$room->location_id) {
                    $city = trim($room->city);
                    $area = trim($room->area);
                    
                    // Try to find existing location
                    $location = \app\models\Location::findOne(['city' => $city, 'area' => $area]);
                    
                    if (!$location && !empty($city)) {
                        $location = \app\models\Location::findOne(['city' => $city]);
                    }
                    
                    if (!$location && !empty($area)) {
                        $location = \app\models\Location::findOne(['area' => $area]);
                    }
                    
                    if (!$location) {
                        $location = new \app\models\Location();
                        $location->city = $city;
                        $location->area = $area;
                        $location->save(false);
                    }
                    
                    $room->location_id = $location->id;
                    $room->save(false);
                    $fixed++;
                }
            } catch (\Exception $e) {
                $errors[] = "Room ID {$room->id}: " . $e->getMessage();
            }
        }

        Yii::$app->session->setFlash('success', "Fixed {$fixed} rooms. " . (count($errors) > 0 ? "Errors: " . implode(', ', $errors) : ''));
        return $this->redirect(['admin']);
    }

    /**
     * Debug action to check room statuses and locations
     */
    public function actionDebug()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Only admins can access this page.');
        }

        $rooms = Room::find()->select(['id', 'title', 'status', 'agent_id', 'location_id'])->all();
        $statusCounts = [];
        $totalRooms = count($rooms);
        $roomsWithLocation = 0;
        $roomsWithoutLocation = 0;

        foreach ($rooms as $room) {
            $status = $room->status ?? 'null';
            $statusCounts[$status] = ($statusCounts[$status] ?? 0) + 1;
            
            if ($room->location_id) {
                $roomsWithLocation++;
            } else {
                $roomsWithoutLocation++;
            }
        }

        echo "<h2>Room Status & Location Debug</h2>";
        echo "<p>Total rooms: {$totalRooms}</p>";
        echo "<p>Rooms with location_id: {$roomsWithLocation}</p>";
        echo "<p>Rooms without location_id: {$roomsWithoutLocation}</p>";
        
        echo "<h3>Status distribution:</h3>";
        echo "<ul>";
        foreach ($statusCounts as $status => $count) {
            echo "<li><strong>{$status}</strong>: {$count} rooms</li>";
        }
        echo "</ul>";

        echo "<h3>Sample rooms with location details:</h3>";
        echo "<ul>";
        foreach (array_slice($rooms, 0, 10) as $room) {
            $locationInfo = 'No location_id';
            if ($room->location_id) {
                $location = \app\models\Location::findOne($room->location_id);
                if ($location) {
                    $locationInfo = "Location ID: {$room->location_id}, City: {$location->city}, Area: {$location->area}";
                } else {
                    $locationInfo = "Location ID: {$room->location_id} (but location not found in database)";
                }
            }
            echo "<li>ID: {$room->id}, Title: {$room->title}, Status: {$room->status}, {$locationInfo}</li>";
        }
        echo "</ul>";
    }

    /**
     * Debug action to check location data specifically
     */
    public function actionDebugLocation()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Only admins can access this page.');
        }

        $locations = \app\models\Location::find()->all();
        echo "<h2>Location Data Debug</h2>";
        echo "<p>Total locations: " . count($locations) . "</p>";
        
        echo "<h3>All locations:</h3>";
        echo "<ul>";
        foreach ($locations as $location) {
            echo "<li>ID: {$location->id}, City: {$location->city}, Area: {$location->area}</li>";
        }
        echo "</ul>";

        // Check rooms and their location relationships
        $rooms = Room::find()->with(['location'])->limit(10)->all();
        echo "<h3>Sample rooms with location relationship:</h3>";
        echo "<ul>";
        foreach ($rooms as $room) {
            $locationText = $room->getLocationDisplay();
            echo "<li>Room ID: {$room->id}, Title: {$room->title}, Location Display: '{$locationText}', Location ID: {$room->location_id}</li>";
        }
        echo "</ul>";
    }

    /**
     * Fix location display issues
     */
    public function actionFixLocationDisplay()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new \yii\web\ForbiddenHttpException('Only admins can access this page.');
        }

        $rooms = Room::find()->all();
        $fixed = 0;
        $errors = [];

        foreach ($rooms as $room) {
            try {
                $needsUpdate = false;
                
                // If room has location_id but no location data, try to find/create location
                if ($room->location_id) {
                    $location = \app\models\Location::findOne($room->location_id);
                    if (!$location) {
                        // Location doesn't exist, create it with default data
                        $location = new \app\models\Location();
                        $location->city = 'Unknown City';
                        $location->area = 'Unknown Area';
                        $location->save(false);
                        $room->location_id = $location->id;
                        $needsUpdate = true;
                    }
                } else {
                    // No location_id, try to create one from city/area if available
                    if (!empty($room->city) || !empty($room->area)) {
                        $city = trim($room->city ?? '');
                        $area = trim($room->area ?? '');
                        
                        // Try to find existing location
                        $location = \app\models\Location::findOne(['city' => $city, 'area' => $area]);
                        
                        if (!$location && !empty($city)) {
                            $location = \app\models\Location::findOne(['city' => $city]);
                        }
                        
                        if (!$location && !empty($area)) {
                            $location = \app\models\Location::findOne(['area' => $area]);
                        }
                        
                        if (!$location) {
                            $location = new \app\models\Location();
                            $location->city = $city ?: 'Unknown City';
                            $location->area = $area ?: 'Unknown Area';
                            $location->save(false);
                        }
                        
                        $room->location_id = $location->id;
                        $needsUpdate = true;
                    }
                }
                
                if ($needsUpdate) {
                    $room->save(false);
                    $fixed++;
                }
            } catch (\Exception $e) {
                $errors[] = "Room ID {$room->id}: " . $e->getMessage();
            }
        }

        Yii::$app->session->setFlash('success', "Fixed {$fixed} rooms. " . (count($errors) > 0 ? "Errors: " . implode(', ', $errors) : ''));
        return $this->redirect(['admin']);
    }
}

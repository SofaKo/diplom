<?php

namespace app\controllers;

use Yii;
use app\models\Order;
use app\models\OrderSearch;
use app\models\OrderStatus;
use app\models\OrderStatusHistory;
use app\models\Notification;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
/**
 * OrderController implements the CRUD actions for Order model.
 */
class OrderController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Только авторизованные админы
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

    /**
     * Lists all Order models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
    
        $newCount = Order::find()->where(['status_id' => 1])->count();
        $inProgressCount = Order::find()->where(['status_id' => [2, 3, 4, 5]])->count();
        $completedCount = Order::find()->where(['status_id' => 6])->count();
        $cancelledCount = Order::find()->where(['status_id' => 7])->count();
    
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'newCount' => $newCount,
            'inProgressCount' => $inProgressCount,
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
        ]);
    }

    /**
     * Displays a single Order model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    
    
    /**
     * Смена статуса заказа
     */
    public function actionChangeStatus($id)
    {
        $model = $this->findModel($id);
        
        if (Yii::$app->request->isPost) {
            $newStatusId = Yii::$app->request->post('status_id');
            $comment = Yii::$app->request->post('comment', '');
            
            if ($newStatusId && $newStatusId != $model->status_id) {
                $history = new OrderStatusHistory();
                $history->order_id = $model->id;
                $history->status_id = $newStatusId;
                $history->comment = $comment;
                $history->created_at = time();
                $history->save();
                $model->status_id = $newStatusId;
                $model->save();
                
                $newStatus = OrderStatus::findOne($newStatusId);
                $notification = new Notification();
                $notification->client_id = $model->client_id;
                $notification->order_id = $model->id;
                $notification->type = 'system';
               $notification->title = 'Статус заказа изменён';
                $notification->message = 'Статус заказа #' . $model->order_number . ' изменён на "' . ($newStatus->name ?? '') . '"';
                if ($comment) {
                    $notification->message .= '. Комментарий: ' . $comment;
                }
                $notification->created_at = time();
                $notification->save();
                
                Yii::$app->session->setFlash('success', 'Статус обновлён');
            }
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }
    
    /**
     * Загрузка фото букета
     */
    public function actionUploadPhoto($id)
    {
        $model = $this->findModel($id);
    
        if (Yii::$app->request->isPost) {
            $photo = UploadedFile::getInstanceByName('photo');
    
            if ($photo) {
                $uploadPath = Yii::getAlias('@webroot/images/orders/' . $model->id . '/');
                if (!is_dir($uploadPath)) {
                    FileHelper::createDirectory($uploadPath, 0777);
                }
    
                $fileName = 'order_' . $model->id . '_' . time() . '.' . $photo->extension;
                $filePath = $uploadPath . $fileName;
    
                if ($photo->saveAs($filePath)) {
                    $model->delivery_photo = 'images/orders/' . $model->id . '/' . $fileName;
                    
                    if ($model->save(false)) { 
                        $notification = new Notification();
                        $notification->client_id = $model->client_id;
                        $notification->order_id = $model->id;
                        $notification->type = 'system';
                        $notification->title = 'Фото букета загружено';
                        $notification->message = 'Флорист загрузил фото вашего букета #' . $model->order_number . ' перед отправкой.';
                        $notification->created_at = time();
                        $notification->save(false);
    
                        Yii::$app->session->setFlash('success', 'Фото успешно загружено');
                    } else {
                        Yii::$app->session->setFlash('error', 'Ошибка сохранения: ' . json_encode($model->errors));
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Не удалось сохранить файл');
                }
            } else {
                Yii::$app->session->setFlash('error', 'Файл не выбран');
            }
        }
    
        return $this->redirect(['view', 'id' => $model->id]);
    }
    /**
     * Creates a new Order model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Order();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Order model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Order model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Order the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Order::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

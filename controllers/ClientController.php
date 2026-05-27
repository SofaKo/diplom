<?php

namespace app\controllers;

use Yii;
use app\models\Client;
use app\models\ClientSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class ClientController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['login', 'register', 'logout'], 
                        'roles' => ['?'], 
                    ],
                    [
                        'allow' => true,
                        'actions' => ['logout', 'profile', 'orders'], 
                        'roles' => ['@'], 
                    ],
                    // ... остальные правила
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

public function actionLogin()
{
    $this->layout = 'main';
    $model = new Client();
    $model->scenario = Client::SCENARIO_LOGIN;

    if (Yii::$app->request->isPost) {
        $post = Yii::$app->request->post('Client');
        
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $client = Client::findByPhone($model->phone);
            
            if ($client && $client->validatePassword($model->password)) {
                Yii::$app->session->set('client_id', $client->id);
                Yii::$app->session->set('client_phone', $client->phone);
                Yii::$app->session->set('client_name', $client->full_name);
                
                Yii::$app->session->setFlash('success', 'Добро пожаловать, ' . $client->full_name . '!');
                return $this->redirect(['site/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Неверный телефон или пароль');
            }
        }
    }

    return $this->render('login', ['model' => $model]);
}

public function actionRegister($phone = '')
{
    $this->layout = 'main';
    $model = new Client();
    $model->scenario = Client::SCENARIO_REGISTER;

    if ($phone) {
        $model->phone = $phone;
    }

    if (Yii::$app->request->isPost) {
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->set('client_id', $model->id);
            Yii::$app->session->set('client_phone', $model->phone);
            Yii::$app->session->set('client_name', $model->full_name);
            
            Yii::$app->session->setFlash('success', 'Регистрация успешна! Добро пожаловать, ' . $model->full_name . '!');
            return $this->redirect(['site/index']);
        }
    }

    return $this->render('register', ['model' => $model]);
}

    public function actionLogout()
    {
        Yii::$app->session->remove('client_id');
        Yii::$app->session->remove('client_phone');
        Yii::$app->session->remove('client_name');
        
        Yii::$app->session->setFlash('success', 'Вы вышли из аккаунта');
        return $this->redirect(['site/index']);
    }

    public function actionProfile()
    {
        $clientId = Yii::$app->session->get('client_id');
        if (!$clientId) {
            return $this->redirect(['client/login']);
        }

        $model = Client::findOne($clientId);
        if (!$model) {
            throw new NotFoundHttpException('Клиент не найден');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Профиль обновлён');
            return $this->refresh();
        }

        return $this->render('profile', ['model' => $model]);
    }

    public function actionIndex()
    {
        $searchModel = new ClientSearch();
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
        $model = new Client();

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

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Client::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Клиент не найден');
    }
}
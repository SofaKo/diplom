<?php

namespace app\controllers;

use Yii;
use app\models\LoginForm;
use app\models\User;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use app\models\Category;
use app\models\Order;
use app\models\Product;
use app\models\Client;
use app\models\OrderStatus;
class AdminController extends Controller
{
    public $layout = 'admin'; 

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['login', 'create-admin'], 
                        'roles' => ['?'], 
                    ],
                    [
                        'allow' => true,
                        'actions' => ['logout', 'index', 'dashboard'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'dashboard', 'users', 'create-user'],
                        'roles' => ['admin'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post', 'get'],
                ],
            ],
        ];
    }

    public function actionIndex()
{
    $totalOrders = Order::find()->count();
    $newOrders = Order::find()->where(['status_id' => 1])->count(); 
    $totalProducts = Product::find()->count();
    $activeProducts = Product::find()->where(['is_active' => 1])->count();
    $totalClients = Client::find()->count();
    $totalCategories = Category::find()->count();
    $totalRevenue = Order::find()->where(['status_id' => 6])->sum('total_amount') ?: 0; 
    
    $recentOrders = Order::find()
        ->with(['client', 'status'])
        ->orderBy(['created_at' => SORT_DESC])
        ->limit(5)
        ->all();
    
    $popularProducts = Product::find()
        ->where(['is_active' => 1])
        ->orderBy(['created_at' => SORT_DESC])
        ->limit(5)
        ->all();
    
    $ordersByStatus = Order::find()
        ->select(['status_id', 'COUNT(*) as count'])
        ->groupBy('status_id')
        ->asArray()
        ->all();
    
    $statusCounts = [];
    foreach ($ordersByStatus as $item) {
        $status = OrderStatus::findOne($item['status_id']);
        $statusCounts[] = [
            'name' => $status->name ?? 'Неизвестно',
            'color' => $status->color ?? '#000',
            'count' => $item['count'],
        ];
    }
    
    $ordersByDay = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $count = Order::find()
            ->where(['>=', 'created_at', strtotime($date)])
            ->andWhere(['<', 'created_at', strtotime($date . ' +1 day')])
            ->count();
        $ordersByDay[] = [
            'date' => date('d.m', strtotime($date)),
            'count' => $count,
        ];
    }
    
    return $this->render('index', [
        'totalOrders' => $totalOrders,
        'newOrders' => $newOrders,
        'totalProducts' => $totalProducts,
        'activeProducts' => $activeProducts,
        'totalClients' => $totalClients,
        'totalCategories' => $totalCategories,
        'totalRevenue' => $totalRevenue,
        'recentOrders' => $recentOrders,
        'popularProducts' => $popularProducts,
        'statusCounts' => $statusCounts,
        'ordersByDay' => $ordersByDay,
    ]);
}
    public function actionDashboard()
    {
        return $this->render('dashboard');
    }

    public function actionLogin()
    {
        $this->layout = 'main';
        
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['admin/index']);
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;
            if ($user->isAdmin() || $user->isManager()) {
                return $this->redirect(['admin/index']);
            } else {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'У вас нет доступа к админ-панели');
                return $this->refresh();
            }
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        Yii::$app->session->setFlash('success', 'Вы вышли из админ-панели');
        return $this->redirect(['site/index']);
    }

    public function actionCreateAdmin()
    {
        $existingAdmin = User::findOne(['role' => User::ROLE_ADMIN]);
        if ($existingAdmin) {
            return 'Администратор уже существует. Удалите этого пользователя или выполните SQL запрос вручную.';
        }

        $user = new User();
        $user->username = 'admin';
        $user->email = 'admin@PureFlora.ru';
        $user->password = 'admin123'; 
        $user->role = User::ROLE_ADMIN;
        $user->status = User::STATUS_ACTIVE;
        $user->generateAuthKey();
        $user->generatePasswordResetToken();
        
        if ($user->save()) {
            return 'Администратор создан! Логин: admin, Пароль: admin123';
        } else {
            return 'Ошибка создания: ' . print_r($user->errors, true);
        }
    }
}
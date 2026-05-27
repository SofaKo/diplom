<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Category;
use app\models\Product;
use app\models\Favorite;
use app\models\Client;
use app\models\Order;
use app\models\OrderItem;
use app\models\PromoCode;
use app\models\Notification;
use app\models\OrderStatus;
use app\models\PromoCodeUsage;
use app\controllers\OrderStatusController;
use app\models\Review;
class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex()
    {
        $categories = Category::find()
            ->where(['is_active' => 1, 'parent_id' => null])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
            
        $popularProducts = Product::find()
            ->where(['is_active' => 1, 'in_stock' => 1])
            ->limit(8)
            ->all();
            
        $newProducts = Product::find()
            ->where(['is_active' => 1, 'in_stock' => 1])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(8)
            ->all();
            
        $bouquets = Product::find()
            ->where(['is_active' => 1, 'in_stock' => 1, 'is_bouquet' => 1])
            ->limit(8)
            ->all();
    
        // ← ДОБАВЬ ЭТО
        $reviews = Review::find()
            ->where(['is_published' => 1])
            ->with(['client'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(6)
            ->all();
    
        return $this->render('index', [
            'categories' => $categories,
            'popularProducts' => $popularProducts,
            'newProducts' => $newProducts,
            'bouquets' => $bouquets,
            'reviews' => $reviews,
        ]);
    }
    public function actionDelivery()
    {
        return $this->render('delivery');
    }
    public function actionCatalog($category = null)
    {
        $query = Product::find()->where(['is_active' => 1, 'in_stock' => 1]);
        
        if ($category) {
            $categoryModel = Category::findOne(['slug' => $category]);
            if ($categoryModel) {
                $query->joinWith('productCategories')
                    ->andWhere(['product_category.category_id' => $categoryModel->id]);
            }
        }
        
        $search = Yii::$app->request->get('search');
        if ($search) {
            $query->andWhere(['like', 'product.name', $search]);
        }
        
        $sort = Yii::$app->request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy(['price' => SORT_ASC]);
                break;
            case 'price_desc':
                $query->orderBy(['price' => SORT_DESC]);
                break;
            case 'name':
                $query->orderBy(['name' => SORT_ASC]);
                break;
            default:
                $query->orderBy(['created_at' => SORT_DESC]);
        }
        
        $products = $query->all();
        $categories = Category::find()->where(['is_active' => 1])->all();
        $categoryModel = isset($categoryModel) ? $categoryModel : null;
        
        return $this->render('catalog', [
            'products' => $products,
            'categories' => $categories,
            'categoryModel' => $categoryModel,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function actionProduct($slug)
    {
        $product = Product::findOne(['slug' => $slug]);
        if (!$product) {
            throw new \yii\web\NotFoundHttpException('Товар не найден');
        }
        
        $relatedProducts = Product::find()
            ->joinWith('productCategories')
            ->where(['product_category.category_id' => $product->productCategories[0]->category_id ?? null])
            ->andWhere(['!=', 'product.id', $product->id])
            ->andWhere(['product.is_active' => 1])
            ->limit(4)
            ->all();
            
        return $this->render('product', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function actionAddToCart($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $product = Product::findOne($id);
        if (!$product || !$product->isAvailable()) {
            return ['success' => false, 'message' => 'Товар недоступен'];
        }
        
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->getFinalPrice(),
                'quantity' => 1,
                'image' => $product->getMainImage(),
            ];
        }
        
        $session->set('cart', $cart);
        
        return [
            'success' => true,
            'message' => 'Товар добавлен в корзину',
            'cartCount' => count($cart),
            'cartTotal' => array_sum(array_map(function($item) {
                return $item['price'] * $item['quantity'];
            }, $cart)),
        ];
    }
/**
 * Отметить уведомление как прочитанное
 */
public function actionReadNotification($id)
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $clientId = Yii::$app->session->get('client_id');
    if (!$clientId) {
        return ['success' => false, 'message' => 'Не авторизован'];
    }
    
    $notification = Notification::findOne(['id' => $id, 'client_id' => $clientId]);
    if ($notification) {
        $notification->is_read = 1;
        $notification->save(false);
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Уведомление не найдено'];
}

/**
 * Отметить все уведомления как прочитанные
 */
public function actionReadAllNotifications()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $clientId = Yii::$app->session->get('client_id');
    if (!$clientId) {
        return ['success' => false, 'message' => 'Не авторизован'];
    }
    
    Notification::updateAll(['is_read' => 1], ['client_id' => $clientId, 'is_read' => 0]);
    
    return ['success' => true];
}
    public function actionCart()
    {
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);
        
        return $this->render('cart', [
            'cart' => $cart,
        ]);
    }

    public function actionUpdateCart()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $id = Yii::$app->request->post('id');
        $quantity = Yii::$app->request->post('quantity');
        
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);
        
        if (isset($cart[$id])) {
            if ($quantity > 0) {
                $cart[$id]['quantity'] = $quantity;
            } else {
                unset($cart[$id]);
            }
            $session->set('cart', $cart);
        }
        
        return ['success' => true];
    }

    public function actionRemoveFromCart($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $session->set('cart', $cart);
        }
        
        return ['success' => true];
    }

    public function actionCheckout()
    {
        $session = Yii::$app->session;
        $cart = $session->get('cart', []);
        
        if (empty($cart)) {
            return $this->redirect(['cart']);
        }
        
        $model = new Order();
        $client = new Client();
        $appliedPromo = null; 
        
        $clientId = $session->get('client_id');
        if ($clientId) {
            $client = Client::findOne($clientId);
            if (!$client) {
                $client = new Client();
            }
        }
        
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $action = $post['action'] ?? 'submit'; 
            
            if ($action === 'apply_promo') {
                $promoCode = $post['promo_code'] ?? '';
                
                if (!empty($promoCode)) {
                    if (strtoupper($promoCode) === 'WELCOME10') {
                        $clientId = $session->get('client_id');
                        $hasCompletedOrder = false;
                        
                        if ($clientId) {
                            $hasCompletedOrder = Order::find()
                                ->where(['client_id' => $clientId])
                                ->andWhere(['!=', 'status_id', 7]) 
                                ->exists();
                        }
                        
                        if ($hasCompletedOrder) {
                            $session->remove('applied_promo');
                            Yii::$app->session->setFlash('error', 'Промокод WELCOME10 доступен только для первого заказа');
                            return $this->refresh();
                        }
                    }
                    
                    $tempOrder = new Order();
                    $result = $tempOrder->applyPromoCode($promoCode);
                    
                    if ($result['success']) {
                        $session->set('applied_promo', [
                            'code' => $promoCode,
                            'discount' => $result['discount'],
                            'total' => $result['total'],
                        ]);
                        Yii::$app->session->setFlash('success', $result['message']);
                    } else {
                        $session->remove('applied_promo');
                        Yii::$app->session->setFlash('error', $result['message']);
                    }
                } else {
                    $session->remove('applied_promo');
                }
                
                return $this->refresh();
            }
            
            if (!$clientId) {
                $client = Client::findByPhone($post['Client']['phone'] ?? '');
                if (!$client) {
                    $client = new Client();
                    $client->load($post, 'Client');
                    $client->created_at = time();
                    $client->updated_at = time();
                    $client->save();
                } else {
                    $client->load($post, 'Client');
                    $client->save();
                }
            }
            
            if ($client->hasErrors()) {
                Yii::$app->session->setFlash('error', 'Проверьте данные получателя');
                return $this->render('checkout', [
                    'model' => $model,
                    'client' => $client,
                    'cart' => $cart,
                    'total' => $this->getCartTotal($cart),
                ]);
            }
            
            $model->client_id = $client->id;
            $model->contact_phone = $post['Order']['contact_phone'] ?? $client->phone;
            $model->delivery_address = $post['Order']['delivery_address'] ?? $client->address;
            $model->delivery_date = $post['Order']['delivery_date'] ?? date('Y-m-d');
            $model->delivery_time = $post['Order']['delivery_time'] ?? '09:00-12:00';
            $model->comment = $post['Order']['comment'] ?? '';
            $model->payment_method = 'cash';
            
            $cartTotal = $this->getCartTotal($cart);
            $model->total_amount = $cartTotal;
            
            $appliedPromo = $session->get('applied_promo');
            if ($appliedPromo) {
                $model->promo_code = $appliedPromo['code'];
                $model->discount_amount = $appliedPromo['discount'];
                $model->total_amount = $appliedPromo['total'];
            }
            
            $model->order_number = Order::generateOrderNumber();
            
            $newStatus = OrderStatus::findOne(['code' => 'new']);
            if ($newStatus) {
                $model->status_id = $newStatus->id;
            }
            
            $model->created_at = time();
            $model->updated_at = time();
            
            if ($model->save()) {
                foreach ($cart as $item) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $model->id;
                    $orderItem->product_id = $item['id'];
                    $orderItem->product_name = $item['name'];
                    $orderItem->quantity = $item['quantity'];
                    $orderItem->price = $item['price'];
                    $orderItem->total_price = $item['price'] * $item['quantity'];
                    $orderItem->save();
                }
                
                if ($appliedPromo) {
                    $promoCodeModel = PromoCode::findOne(['code' => $appliedPromo['code']]);
                    if ($promoCodeModel) {
                        $promoCodeModel->used_count++;
                        $promoCodeModel->save();
                        
                        $usage = new PromoCodeUsage();
                        $usage->promo_code_id = $promoCodeModel->id;
                        $usage->order_id = $model->id;
                        $usage->client_id = $client->id;
                        $usage->discount_applied = $appliedPromo['discount'];
                        $usage->created_at = time();
                        $usage->save();
                    }
                }
                
                $notification = new Notification();
                $notification->client_id = $client->id;
                $notification->order_id = $model->id;
                $notification->type = 'order_created';
                $notification->title = 'Заказ оформлен';
                $notification->message = 'Ваш заказ #' . $model->order_number . ' успешно оформлен. Ожидайте подтверждения. Сумма: ' . number_format($model->total_amount, 0, '', ' ') . ' ₽';
                $notification->created_at = time();
                $notification->save();
                
                $session->remove('cart');
                $session->remove('applied_promo');
                
                Yii::$app->session->setFlash('success', 'Заказ успешно оформлен! Номер заказа: ' . $model->order_number);
                return $this->redirect(['order-success', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при создании заказа: ' . implode(', ', $model->getFirstErrors()));
            }
        }
        
        $appliedPromo = $session->get('applied_promo');
        $total = $this->getCartTotal($cart);
        if ($appliedPromo) {
            $total = $appliedPromo['total'];
        }
        
        return $this->render('checkout', [
            'model' => $model,
            'client' => $client,
            'cart' => $cart,
            'total' => $total,
            'appliedPromo' => $appliedPromo,
        ]);
    }
/**
 * Удаление применённого промокода
 */
public function actionRemovePromo()
{
    Yii::$app->session->remove('applied_promo');
    Yii::$app->session->setFlash('info', 'Промокод удалён');
    return $this->redirect(['checkout']);
}
    public function actionOrderSuccess($id)
    {
        $order = Order::findOne($id);
        if (!$order) {
            throw new NotFoundHttpException('Заказ не найден');
        }
        
        return $this->render('order-success', [
            'order' => $order,
        ]);
    }

    public function actionFavorites()
    {
        $clientId = Yii::$app->session->get('client_id');
        
        if (!$clientId) {
            Yii::$app->session->setFlash('error', 'Войдите в аккаунт, чтобы увидеть избранное');
            return $this->redirect(['client/login']);
        }
        
        $favorites = Favorite::find()
            ->where(['client_id' => $clientId])
            ->with('product')
            ->all();
            
        return $this->render('favorites', [
            'favorites' => $favorites,
        ]);
    }
    

 public function actionNotifications()
{
    $clientId = Yii::$app->session->get('client_id');
    
    if (!$clientId) {
        Yii::$app->session->setFlash('error', 'Войдите в аккаунт, чтобы увидеть уведомления');
        return $this->redirect(['client/login']);
    }
    
    $notifications = Notification::find()
        ->where(['client_id' => $clientId])
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
        
    return $this->render('notifications', [
        'notifications' => $notifications,
    ]);
}


    public function actionProfile($tab = 'orders')
{
    $clientId = Yii::$app->session->get('client_id');
    
    if (!$clientId) {
        Yii::$app->session->setFlash('error', 'Войдите в аккаунт');
        return $this->redirect(['client/login']);
    }
    
    $client = Client::findOne($clientId);
    if (!$client) {
        throw new NotFoundHttpException('Клиент не найден');
    }
    
    $orders = Order::find()
        ->where(['client_id' => $clientId])
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
        
    $notifications = Notification::find()
        ->where(['client_id' => $clientId])
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
        
    $favorites = Favorite::find()
        ->where(['client_id' => $clientId])
        ->with('product')
        ->all();
    
    return $this->render('profile', [
        'client' => $client,
        'orders' => $orders,
        'notifications' => $notifications,
        'favorites' => $favorites,
        'activeTab' => $tab,
    ]);
}
/**
 * Добавление/удаление из избранного
 */
public function actionToggleFavorite($id)
{
    Yii::$app->response->format = Response::FORMAT_JSON;
    
    $clientId = Yii::$app->session->get('client_id');
    if (!$clientId) {
        return ['success' => false, 'message' => 'Войдите в аккаунт'];
    }
    
    $favorite = Favorite::findOne(['client_id' => $clientId, 'product_id' => $id]);
    
    if ($favorite) {
        $favorite->delete();
        return ['success' => true, 'action' => 'removed', 'message' => 'Удалено из избранного'];
    } else {
        $favorite = new Favorite();
        $favorite->client_id = $clientId;
        $favorite->product_id = $id;
        $favorite->created_at = time();
        $favorite->save();
        return ['success' => true, 'action' => 'added', 'message' => 'Добавлено в избранное'];
    }
}
    public function actionOrders()
    {
        $clientId = Yii::$app->session->get('client_id');
        
        if (!$clientId) {
            Yii::$app->session->setFlash('error', 'Войдите в аккаунт, чтобы увидеть заказы');
            return $this->redirect(['client/login']);
        }
        
        $orders = Order::find()
            ->where(['client_id' => $clientId])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        return $this->render('orders', [
            'orders' => $orders,
        ]);
    }

    private function getCartTotal($cart)
    {
        return array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
    }
/**
 * Детальная страница заказа
 */
public function actionOrderView($id)
{
    $clientId = Yii::$app->session->get('client_id');
    
    if (!$clientId) {
        Yii::$app->session->setFlash('error', 'Войдите в аккаунт');
        return $this->redirect(['client/login']);
    }
    
    $order = Order::find()
        ->where(['id' => $id, 'client_id' => $clientId])
        ->with(['orderItems', 'status', 'orderStatusHistories'])
        ->one();
        
    if (!$order) {
        throw new \yii\web\NotFoundHttpException('Заказ не найден');
    }
    
    return $this->render('order-view', [
        'order' => $order,
    ]);
}
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->redirect(['client/login']);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    public function actionAbout()
    {
        return $this->render('about');
    }
    /**
 * Оставить отзыв
 */
public function actionAddReview()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $clientId = Yii::$app->session->get('client_id');
    if (!$clientId) {
        return ['success' => false, 'message' => 'Войдите в аккаунт'];
    }
    
    $orderId = Yii::$app->request->post('order_id');
    $rating = Yii::$app->request->post('rating');
    $text = Yii::$app->request->post('text', '');
    
    // Проверяем, что заказ принадлежит клиенту и доставлен
    $order = Order::findOne(['id' => $orderId, 'client_id' => $clientId]);
    if (!$order) {
        return ['success' => false, 'message' => 'Заказ не найден'];
    }
    
    if ($order->status->code !== 'completed') {
        return ['success' => false, 'message' => 'Отзыв можно оставить только после доставки'];
    }
    
    // Проверяем, нет ли уже отзыва
    $existingReview = Review::findOne(['order_id' => $orderId]);
    if ($existingReview) {
        return ['success' => false, 'message' => 'Вы уже оставили отзыв к этому заказу'];
    }
    
    $review = new Review();
    $review->order_id = $orderId;
    $review->client_id = $clientId;
    $review->rating = $rating;
    $review->text = $text;
    $review->is_published = 1;
    
    if ($review->save()) {
        return ['success' => true, 'message' => 'Спасибо за отзыв!'];
    }
    
    return ['success' => false, 'message' => 'Ошибка: ' . json_encode($review->errors)];
}
    
}
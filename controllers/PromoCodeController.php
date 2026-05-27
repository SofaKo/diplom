<?php

namespace app\controllers;

use Yii;
use app\models\PromoCode;
use app\models\PromoCodeSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class PromoCodeController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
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
        $searchModel = new PromoCodeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new PromoCode();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('PromoCode');
            
            $model->load(Yii::$app->request->post());
            
            $model->starts_at = !empty($post['starts_at']) ? strtotime($post['starts_at']) : time();
            $model->expires_at = !empty($post['expires_at']) ? strtotime($post['expires_at']) : time() + (86400 * 30);
            $model->code = strtoupper(trim($post['code']));
            $model->used_count = 0;
            $model->created_at = time();
            $model->updated_at = time();
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Промокод «' . $model->code . '» создан');
                return $this->redirect(['index']);
            } else {
                $errors = [];
                foreach ($model->errors as $field => $msgs) {
                    $errors[] = $model->getAttributeLabel($field) . ': ' . implode(', ', $msgs);
                }
                Yii::$app->session->setFlash('error', implode('<br>', $errors));
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('PromoCode');
            
            $model->load(Yii::$app->request->post());
            
            $model->starts_at = !empty($post['starts_at']) ? strtotime($post['starts_at']) : $model->starts_at;
            $model->expires_at = !empty($post['expires_at']) ? strtotime($post['expires_at']) : $model->expires_at;
            $model->code = strtoupper(trim($post['code']));
            $model->updated_at = time();
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Промокод «' . $model->code . '» обновлён');
                return $this->redirect(['index']);
            } else {
                $errors = [];
                foreach ($model->errors as $field => $msgs) {
                    $errors[] = $model->getAttributeLabel($field) . ': ' . implode(', ', $msgs);
                }
                Yii::$app->session->setFlash('error', implode('<br>', $errors));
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

    protected function findModel($id)
    {
        if (($model = PromoCode::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Промокод не найден');
    }
}
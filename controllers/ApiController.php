<?php

namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use Yii;
use app\models\Product;

class ApiController extends Controller
{
    public $enableCsrfValidation = false;

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    // 🧾 1. Barcha mahsulotlarni olish
    public function actionProducts()
    {
        $products = Product::find()->asArray()->all();
        return [
            'status' => 'success',
            'data' => $products
        ];
    }

    // ➕ 2. Yangi mahsulot qo‘shish
    public function actionAddProduct()
    {
        $data = json_decode(Yii::$app->request->getRawBody(), true);
        $product = new Product();
        $product->load($data, '');

        if ($product->save()) {
            return [
                'status' => 'success',
                'message' => 'Mahsulot muvaffaqiyatli qo‘shildi',
                'data' => $product
            ];
        }

        return [
            'status' => 'error',
            'errors' => $product->errors
        ];
    }

    // ✏️ 3. Mahsulotni yangilash
    public function actionUpdateProduct($id)
    {
        $product = Product::findOne($id);
        if (!$product) {
            throw new NotFoundHttpException("Mahsulot topilmadi.");
        }

        $data = json_decode(Yii::$app->request->getRawBody(), true);
        $product->load($data, '');

        if ($product->save()) {
            return [
                'status' => 'success',
                'message' => 'Mahsulot yangilandi',
                'data' => $product
            ];
        }

        return [
            'status' => 'error',
            'errors' => $product->errors
        ];
    }

    // 🗑 4. Mahsulotni o‘chirish
    public function actionDeleteProduct($id)
    {
        $product = Product::findOne($id);
        if (!$product) {
            throw new NotFoundHttpException("Mahsulot topilmadi.");
        }

        $product->delete();

        return [
            'status' => 'success',
            'message' => "Mahsulot ID {$id} o‘chirildi."
        ];
    }

    // 🧾 5. Bitta mahsulotni olish
    public function actionProduct($id)
    {
        $product = \app\models\Product::findOne($id);

        if (!$product) {
            return [
                'status' => 'error',
                'message' => "ID {$id} bo‘yicha mahsulot topilmadi."
            ];
        }

        return [
            'status' => 'success',
            'data' => $product
        ];
    }
}

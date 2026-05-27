<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $short_description
 * @property float $price
 * @property float|null $discount_price
 * @property int|null $is_bouquet 0-цветок, 1-букет
 * @property int|null $is_active
 * @property int|null $in_stock
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Category[] $categories
 * @property Client[] $clients
 * @property Favorite[] $favorites
 * @property OrderItem[] $orderItems
 * @property ProductCategory[] $productCategories
 * @property ProductImage[] $productImages
 * @property ProductView[] $productViews
 */
class Product extends \yii\db\ActiveRecord
{
    /** @var UploadedFile[] */
    public $imageFiles;
    
    /** @var array */
    public $categoryIds;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'slug', 'price', 'created_at', 'updated_at'], 'required'],
            [['description', 'meta_description'], 'string'],
            [['price', 'discount_price'], 'number'],
            [['is_bouquet', 'is_active', 'in_stock', 'created_at', 'updated_at'], 'integer'],
            [['name', 'slug', 'meta_title'], 'string', 'max' => 255],
            [['short_description'], 'string', 'max' => 500],
            [['slug'], 'unique'],
            [['imageFiles'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp', 'maxFiles' => 10, 'maxSize' => 10*1024*1024],
            [['categoryIds'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'slug' => 'Slug (URL)',
            'description' => 'Описание',
            'short_description' => 'Краткое описание',
            'price' => 'Цена',
            'discount_price' => 'Цена со скидкой',
            'is_bouquet' => 'Букет',
            'is_active' => 'Активен',
            'in_stock' => 'В наличии',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
            'imageFiles' => 'Изображения',
            'categoryIds' => 'Категории',
        ];
    }

    /**
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['id' => 'category_id'])->viaTable('product_category', ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Clients]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClients()
    {
        return $this->hasMany(Client::class, ['id' => 'client_id'])->viaTable('favorite', ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Favorites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFavorites()
    {
        return $this->hasMany(Favorite::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductCategories()
    {
        return $this->hasMany(ProductCategory::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductImages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductImages()
    {
        return $this->hasMany(ProductImage::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductViews]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductViews()
    {
        return $this->hasMany(ProductView::class, ['product_id' => 'id']);
    }

    /**
     * Получить главное изображение
     * @return string
     */
    public function getMainImage()
    {
        $image = $this->getProductImages()->where(['is_main' => 1])->one();
        if (!$image) {
            $image = $this->getProductImages()->one();
        }
        
        if ($image && file_exists(Yii::getAlias('@webroot') . '/' . $image->image_path)) {
            return '/' . $image->image_path;
        }
        
        return 'https://placehold.co/400x400/f8f9fa/e84393?text=' . urlencode($this->name);
    }

    /**
     * Получить все изображения
     * @return ProductImage[]
     */
    public function getImages()
    {
        return $this->getProductImages()->orderBy(['sort_order' => SORT_ASC])->all();
    }

    /**
     * Получить цену с учётом скидки
     * @return float
     */
    public function getFinalPrice()
    {
        return $this->discount_price && $this->discount_price < $this->price 
            ? $this->discount_price 
            : $this->price;
    }

    /**
     * Проверка наличия
     * @return bool
     */
    public function isAvailable()
    {
        return $this->in_stock && $this->is_active;
    }

    /**
     * Получить активные товары
     * @return Product[]
     */
    public static function getActiveProducts()
    {
        return self::find()->where(['is_active' => 1, 'in_stock' => 1])->all();
    }

    /**
     * Поиск товаров по категории
     * @param int $categoryId
     * @return Product[]
     */
    public static function findByCategory($categoryId)
    {
        return self::find()
            ->joinWith('productCategories')
            ->where(['product_category.category_id' => $categoryId])
            ->andWhere(['product.is_active' => 1])
            ->all();
    }

    /**
     * Популярные товары
     * @param int $limit
     * @return Product[]
     */
    public static function getPopular($limit = 8)
    {
        return self::find()
            ->select(['product.*', 'COUNT(product_view.id) as views_count'])
            ->leftJoin('product_view', 'product_view.product_id = product.id')
            ->where(['product.is_active' => 1])
            ->groupBy('product.id')
            ->orderBy(['views_count' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Загрузка изображений товара
     * @return bool
     */
    public function uploadImages()
    {
        if (empty($this->imageFiles)) {
            return true;
        }
        
        $uploadPath = Yii::getAlias('@webroot/images/products/' . $this->id . '/');
        if (!is_dir($uploadPath)) {
            FileHelper::createDirectory($uploadPath, 0777);
        }
        
        $existingImages = ProductImage::find()->where(['product_id' => $this->id])->count();
        $isFirst = ($existingImages === 0);
        
        foreach ($this->imageFiles as $index => $file) {
            $imageModel = new ProductImage();
            $imageModel->product_id = $this->id;
            $imageModel->is_main = ($isFirst && $index === 0) ? 1 : 0;
            $imageModel->sort_order = $existingImages + $index;
            $imageModel->created_at = time();
            
            $fileName = 'product_' . $this->id . '_' . time() . '_' . $index . '.' . $file->extension;
            $filePath = $uploadPath . $fileName;
            
            if ($file->saveAs($filePath)) {
                $imageModel->image_path = 'images/products/' . $this->id . '/' . $fileName;
                
                $thumbName = 'thumb_' . $fileName;
                $thumbPath = $uploadPath . $thumbName;
                if ($this->createThumbnail($filePath, $thumbPath, 300, 300)) {
                    $imageModel->thumb_path = 'images/products/' . $this->id . '/' . $thumbName;
                } else {
                    $imageModel->thumb_path = $imageModel->image_path;
                }
                
                if (!$imageModel->save()) {
                    Yii::error('Ошибка сохранения изображения: ' . print_r($imageModel->errors, true));
                }
            }
        }
        
        return true;
    }

    /**
     * Создание миниатюры изображения
     * @param string $sourcePath
     * @param string $targetPath
     * @param int $width
     * @param int $height
     * @return bool
     */
    private function createThumbnail($sourcePath, $targetPath, $width, $height)
    {
        $imageInfo = @getimagesize($sourcePath);
        if (!$imageInfo) {
            return false;
        }
        
        $mime = $imageInfo['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
                $sourceImage = @imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $sourceImage = @imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                $sourceImage = @imagecreatefromwebp($sourcePath);
                break;
            default:
                return false;
        }
        
        if (!$sourceImage) {
            return false;
        }
        
        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);
        
        $ratio = min($width / $sourceWidth, $height / $sourceHeight);
        $newWidth = (int)($sourceWidth * $ratio);
        $newHeight = (int)($sourceHeight * $ratio);
        
        $thumbImage = imagecreatetruecolor($newWidth, $newHeight);
        
        if ($mime === 'image/png') {
            imagealphablending($thumbImage, false);
            imagesavealpha($thumbImage, true);
            $transparent = imagecolorallocatealpha($thumbImage, 255, 255, 255, 127);
            imagefilledrectangle($thumbImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        imagecopyresampled(
            $thumbImage, $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $sourceWidth, $sourceHeight
        );
        
        $result = false;
        switch ($mime) {
            case 'image/jpeg':
                $result = imagejpeg($thumbImage, $targetPath, 85);
                break;
            case 'image/png':
                $result = imagepng($thumbImage, $targetPath, 8);
                break;
            case 'image/webp':
                $result = imagewebp($thumbImage, $targetPath, 85);
                break;
        }
        
        imagedestroy($sourceImage);
        imagedestroy($thumbImage);
        
        return $result;
    }

    /**
     * Сохранение категорий товара
     */
    public function saveCategories()
    {
        if (empty($this->categoryIds)) {
            return;
        }
        
        ProductCategory::deleteAll(['product_id' => $this->id]);
            foreach ($this->categoryIds as $categoryId) {
            $pc = new ProductCategory();
            $pc->product_id = $this->id;
            $pc->category_id = $categoryId;
            $pc->save();
        }
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->created_at = time();
                if (empty($this->slug)) {
                    $this->slug = $this->generateSlug($this->name);
                }
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }

    /**
     * Генерация slug из названия
     * @param string $string
     * @return string
     */
    private function generateSlug($string)
    {
        $string = $this->transliterate($string);
        $string = preg_replace('/[^a-zA-Z0-9\s-]/', '', $string);
        $string = strtolower(trim($string));
        $string = preg_replace('/[\s-]+/', '-', $string);
        return $string . '-' . time();
    }

    /**
     * Простая транслитерация
     * @param string $string
     * @return string
     */
    private function transliterate($string)
    {
        $converter = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ь' => '', 'ы' => 'y', 'ъ' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
            'Е' => 'E', 'Ё' => 'E', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
            'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
            'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
            'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C', 'Ч' => 'Ch',
            'Ш' => 'Sh', 'Щ' => 'Sch', 'Ь' => '', 'Ы' => 'Y', 'Ъ' => '',
            'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
        ];
        
        return strtr($string, $converter);
    }
}
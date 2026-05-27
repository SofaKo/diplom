<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $full_name
 * @property string $phone
 * @property string $password_hash
 * @property string $auth_key
 * @property string|null $email
 * @property string|null $address
 * @property int $created_at
 * @property int $updated_at
 */
class Client extends ActiveRecord implements IdentityInterface
{
    const SCENARIO_LOGIN = 'login';
    const SCENARIO_REGISTER = 'register';
    
    public $password; 
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['full_name', 'phone'], 'required', 'on' => self::SCENARIO_REGISTER],
            [['phone', 'password'], 'required', 'on' => self::SCENARIO_LOGIN],
            [['full_name', 'phone'], 'required'],
            [['address'], 'string'],
            [['created_at', 'updated_at'], 'integer'],
            [['full_name', 'email'], 'string', 'max' => 255],
            [['phone', 'password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            ['phone', 'validatePhone'],
            [['email'], 'email', 'message' => 'Введите корректный email'],
            ['password', 'string', 'min' => 4, 'message' => 'Пароль должен быть минимум 4 символа'],
            ['password', 'required', 'on' => self::SCENARIO_REGISTER],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'ФИО',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_hash' => 'Хеш пароля',
            'auth_key' => 'Ключ авторизации',
            'email' => 'Email',
            'address' => 'Адрес доставки',
            'created_at' => 'Дата регистрации',
            'updated_at' => 'Обновлено',
        ];
    }

    public function validatePhone($attribute, $params)
    {
        $phone = preg_replace('/[^0-9+]/', '', $this->$attribute);
        
        if (empty($phone)) {
            $this->addError($attribute, 'Введите номер телефона');
            return;
        }
        
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digits) < 10 || strlen($digits) > 12) {
            $this->addError($attribute, 'Введите корректный номер телефона');
            return;
        }
        
        if (strlen($digits) == 11 && substr($digits, 0, 1) == '8') {
            $this->$attribute = '+7' . substr($digits, 1);
        } elseif (strlen($digits) == 11 && substr($digits, 0, 1) == '7') {
            $this->$attribute = '+' . $digits;
        } elseif (strlen($digits) == 10) {
            $this->$attribute = '+7' . $digits;
        } else {
            $this->$attribute = '+' . $digits;
        }
    }

    // Интерфейс IdentityInterface
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public static function findByPhone($phone)
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        return static::find()->where(['phone' => $phone])->one();
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->generateAuthKey();
                if (!empty($this->password)) {
                    $this->setPassword($this->password);
                }
            } else {
                if (!empty($this->password)) {
                    $this->setPassword($this->password);
                }
            }
            return true;
        }
        return false;
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['login'] = ['phone', 'password'];
        $scenarios['register'] = ['full_name', 'phone', 'password', 'email', 'address'];
        return $scenarios;
    }

    public function getFavorites()
    {
        return $this->hasMany(Favorite::class, ['client_id' => 'id']);
    }

    public function getNotifications()
    {
        return $this->hasMany(Notification::class, ['client_id' => 'id']);
    }

    public function getOrders()
    {
        return $this->hasMany(Order::class, ['client_id' => 'id']);
    }

    public function getProducts()
    {
        return $this->hasMany(Product::class, ['id' => 'product_id'])->viaTable('favorite', ['client_id' => 'id']);
    }

    public function getPromoCodeUsages()
    {
        return $this->hasMany(PromoCodeUsage::class, ['client_id' => 'id']);
    }
}
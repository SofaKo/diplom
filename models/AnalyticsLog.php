<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "analytics_log".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $client_id
 * @property string $action
 * @property string|null $entity_type
 * @property int|null $entity_id
 * @property string|null $data
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property int $created_at
 */
class AnalyticsLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'analytics_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'client_id', 'entity_id', 'created_at'], 'integer'],
            [['action', 'created_at'], 'required'],
            [['data'], 'safe'],
            [['user_agent'], 'string'],
            [['action'], 'string', 'max' => 100],
            [['entity_type'], 'string', 'max' => 50],
            [['ip_address'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'client_id' => 'Client ID',
            'action' => 'Action',
            'entity_type' => 'Entity Type',
            'entity_id' => 'Entity ID',
            'data' => 'Data',
            'ip_address' => 'Ip Address',
            'user_agent' => 'User Agent',
            'created_at' => 'Created At',
        ];
    }
}

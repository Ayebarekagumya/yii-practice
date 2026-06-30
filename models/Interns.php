<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "interns".
 *
 * @property int $id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property int|null $university_id
 * @property string|null $created_on
 * @property string|null $email
 *
 * @property Interns[] $interns
 * @property Interns $university
 */
class Interns extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'interns';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'last_name', 'university_id', 'email'], 'default', 'value' => null],
            [['first_name', 'last_name', 'email'], 'string'],
            [['university_id'], 'default', 'value' => null],
            [['university_id'], 'integer'],
            [['created_on'], 'safe'],
            [['university_id'], 'exist', 'skipOnError' => true, 'targetClass' => Interns::class, 'targetAttribute' => ['university_id' => 'id']],
            [['email'],'email'],
            [['email'],'unique'],
            [['first_name','email'],'required'],
            [['last_name'], 'string', 'max'=>5]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'university_id' => 'University ID',
            'created_on' => 'Created On',
            'email' => 'Email',
        ];
    }

    /**
     * Gets query for [[Interns]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInterns()
    {
        return $this->hasMany(Interns::class, ['university_id' => 'id']);
    }

    /**
     * Gets query for [[University]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUniversity()
    {
        return $this->hasOne(Interns::class, ['id' => 'university_id']);
    }

}

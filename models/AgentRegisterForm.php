<?php
namespace app\models;

use yii\base\Model;
use app\models\User;
use Yii;

class AgentRegisterForm extends Model
{
    public $email;
    public $password;
    public $confirm_password;
    public $full_name;
    public $phone;
    public $agency_name;
    public $city;
    public $area;
    public $terms;

    public function rules()
    {
        return [
            [['email', 'password', 'confirm_password', 'full_name', 'phone', 'city', 'area', 'terms'], 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ['password', 'string', 'min' => 8],
            ['confirm_password', 'compare', 'compareAttribute' => 'password'],
            ['phone', 'match', 'pattern' => '/^\+?\d{9,15}$/'],
            [['agency_name'], 'string'],
            [['city', 'area'], 'string'],
            ['terms', 'boolean'],
            ['terms', 'compare', 'compareValue' => true, 'message' => 'You must agree to the terms.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'Email Address',
            'password' => 'Password',
            'confirm_password' => 'Confirm Password',
            'full_name' => 'Full Name',
            'phone' => 'Phone Number',
            'agency_name' => 'Agency Name (Optional)',
            'city' => 'City',
            'area' => 'Area/Neighborhood',
            'terms' => 'I agree to the Terms of Service and Privacy Policy',
        ];
    }

    public function register()
    {
        if (!$this->validate()) {
            return false;
        }
        $user = new User();
        $user->username = $this->email;
        $user->email = $this->email;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->role = 'agent';
        $user->created_at = time();
        $user->updated_at = time();
        return $user->save();
    }
} 
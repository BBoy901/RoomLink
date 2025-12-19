<?php
namespace app\models;

use yii\base\Model;
use app\models\User;
use Yii;

class StudentRegisterForm extends Model
{
    public $email;
    public $password;
    public $confirm_password;
    public $full_name;
    public $phone;
    public $university;
    public $terms;

    public function rules()
    {
        return [
            [['email', 'password', 'confirm_password', 'full_name', 'phone', 'terms'], 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ['password', 'string', 'min' => 8],
            ['confirm_password', 'compare', 'compareAttribute' => 'password'],
            ['phone', 'match', 'pattern' => '/^\+?\d{9,15}$/'],
            ['terms', 'boolean'],
            ['terms', 'compare', 'compareValue' => true, 'message' => 'You must agree to the terms.'],
            [['university'], 'string'],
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
            'university' => 'University/College',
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
        $user->role = 'student';
        $user->created_at = time();
        $user->updated_at = time();
        return $user->save();
    }
} 
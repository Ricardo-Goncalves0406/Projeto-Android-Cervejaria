<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Utilizador da cervejaria. Substitui o models/User.php do template basic do Yii2.
 * A password nunca é guardada em texto simples: só o hash bcrypt (password_hash).
 */
class User extends ActiveRecord implements IdentityInterface
{
    /** Atributo virtual, só usado para validar a password no registo. */
    public $password;

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['username', 'email', 'nome'], 'required'],
            [['username', 'email'], 'unique'],
            ['email', 'email'],
            [['username', 'nome'], 'string', 'max' => 100],
            ['telefone', 'string', 'max' => 30],
            ['morada', 'string', 'max' => 255],
            ['password', 'required', 'on' => 'registo'],
            ['password', 'string', 'min' => 6, 'on' => 'registo'],
        ];
    }

    /** Campos devolvidos em JSON (esconde password_hash e access_token). */
    public function fields()
    {
        return ['id', 'username', 'email', 'nome', 'telefone', 'morada'];
    }

    // ---- IdentityInterface ----

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        if (!$token) {
            return null;
        }
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey()
    {
        return $this->access_token;
    }

    public function validateAuthKey($authKey)
    {
        return $this->access_token === $authKey;
    }

    // ---- Password e token ----

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function generateAccessToken()
    {
        $this->access_token = Yii::$app->security->generateRandomString(40);
    }
}

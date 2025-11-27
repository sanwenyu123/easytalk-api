<?php

namespace app\controllers;

use Yii;
use app\services\UserService;

class UserController extends ApiController
{
    private $userService;

    public function init()
    {
        parent::init();
        $this->userService = new UserService();
    }

    public function actionLogin()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        return $this->userService->login($username, $password);
    }

    public function actionRegister()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        return $this->userService->register($username, $password);
    }
}

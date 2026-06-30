<?php

namespace app\controllers;
use app\models\Interns;
use app\models\University;
use yii;

class InternController extends \yii\web\Controller
{
    public function actionTest()
    {
        return $this->render('test');
    }

    public function actionCreate(){
         $model = new Interns();
         $universities = University::find()->all();

        if($model->load(Yii::$app->request->post())){

           $model->save(false);
           return $this->refresh();

        }

        $resp = [
            'model' => $model,
            'universe' => $universities,
        ];


        return $this->render('create',$resp);
    }
    public function actionView(){
         $data = Interns::find()->all();// getting all data from the db

        return $this->render('view',['query' => $data]);
    }

}


<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Interns $model */
/** @var ActiveForm $form */


?>
<div class="intern-create">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-sm-6">
            <?= $form->field($model, 'first_name')->label('First Name*')->textInput(['placeholder' => 'Enter your first name']) ?>
        </div>
        <div class="col-sm-6">
            <?= $form->field($model, 'last_name') ?>
        </div>
    </div>
    <br>

    <div class="row">
        <div class="col-sm-6">
        <?= $form->field($model, 'email') ?>
        </div>
        <div class="col-sm-6">
        <?= $form->field($model, 'university_id')->label('University')

        ->dropDownList(ArrayHelper::map($universe, 'id', 'name',['prompt' => 'select university'])); 
        
        ?>
        </div>
    </div>
    <br>

        
    
        <div class="form-group">
            <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
        </div>
    <?php ActiveForm::end(); ?>

</div><!-- intern-create -->

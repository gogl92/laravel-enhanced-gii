<?php
/**
 * @var yii\web\View $this
 * @var app\gii\laravelModel\Generator $generator
 * @var yii\widgets\ActiveForm $form
 */
use yii\helpers\Html;
use yii\gii\generators\model\Generator as BaseModelGenerator;

?>
<div class="laravel-model-generator-form">

    <?= $form->field($generator, 'tableName')->textInput([
        'placeholder' => 'e.g., users',
    ]) ?>

    <?= $form->field($generator, 'modelClass')->textInput([
        'placeholder' => 'e.g., User',
    ]) ?>

    <?= $form->field($generator, 'outputPath')->textInput([
        'placeholder' => '../laravel-app/app/Models',
    ])->hint('You can use @app alias or relative paths like ../laravel-app/app/Models') ?>

</div>

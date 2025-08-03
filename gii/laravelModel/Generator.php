<?php
namespace app\gii\laravelModel;

use yii\gii\Generator as BaseGenerator;
use yii\gii\CodeFile;
use Yii;

class Generator extends BaseGenerator
{
    /** @var string Database table name */
    public $tableName;

    /** @var string Model class name */
    public $modelClass;

    /** @var string Output folder for the Laravel model */
    public $outputPath = '@app/laravelModels'; // Default

    public function getName()
    {
        return 'Laravel Model Generator';
    }

    public function getDescription()
    {
        return 'Generates a Laravel Eloquent model with $fillable and $casts from DB schema.';
    }

    public function rules()
    {
        return array_merge(parent::rules(), [
            [['tableName', 'modelClass'], 'required'],
            [['outputPath'], 'string'],
        ]);
    }

    public function attributeLabels()
    {
        return [
            'tableName' => 'DB Table Name',
            'modelClass' => 'Model Class Name',
            'outputPath' => 'Output Path (Laravel Models Folder)',
        ];
    }

    public function hints()
    {
        return [
            'tableName' => 'Enter the database table name (e.g., users).',
            'modelClass' => 'Enter the Laravel model class name (e.g., User).',
            'outputPath' => 'Path to your Laravel Models folder. Example: ../laravel-app/app/Models',
        ];
    }

    public function generate()
    {
        $files = [];

        $modelName = $this->modelClass;

        // Resolve output folder
        $outputDir = Yii::getAlias($this->outputPath);
        if (!is_dir($outputDir)) {
            @mkdir($outputDir, 0777, true);
        }

        $path = $outputDir . DIRECTORY_SEPARATOR . "{$modelName}.php";

        // Get DB schema
        $schema = Yii::$app->db->schema->getTableSchema($this->tableName);
        $columns = $schema->columns;

        // Prepare fillable & casts
        $fillable = array_keys($columns);
        $casts = $this->generateCasts($columns);

        $files[] = new CodeFile($path, $this->render('model.php', [
            'modelName' => $modelName,
            'tableName' => $this->tableName,
            'fillable' => $fillable,
            'casts' => $casts,
        ]));

        return $files;
    }

    /**
     * Generate Laravel $casts based on Yii column types
     */
    protected function generateCasts($columns)
    {
        $casts = [];
        foreach ($columns as $name => $column) {
            switch ($column->type) {
                case 'integer':
                case 'smallint':
                case 'bigint':
                    $casts[$name] = 'integer';
                    break;
                case 'boolean':
                    $casts[$name] = 'boolean';
                    break;
                case 'float':
                case 'double':
                case 'decimal':
                    $casts[$name] = 'float';
                    break;
                case 'date':
                case 'datetime':
                case 'timestamp':
                    $casts[$name] = 'datetime';
                    break;
            }
        }
        return $casts;
    }
}

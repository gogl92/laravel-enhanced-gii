<?php
/**
 * Auto-generated Laravel model by Gii
 */
echo "<?php\n";
?>

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class <?= $modelName ?> extends Model
{
    protected $table = '<?= $tableName ?>';

    protected $fillable = [
<?php foreach ($fillable as $field): ?>
        '<?= $field ?>',
<?php endforeach; ?>
    ];

    protected $casts = [
<?php foreach ($casts as $field => $type): ?>
        '<?= $field ?>' => '<?= $type ?>',
<?php endforeach; ?>
    ];
}

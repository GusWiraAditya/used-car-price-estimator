<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_id',
        'filename',
        'version_name',
        'mape',
        'rmse',
        'r2',
        'is_active',
    ];

    public function dataset()
    {
        return $this->belongsTo(Dataset::class);
    }
}

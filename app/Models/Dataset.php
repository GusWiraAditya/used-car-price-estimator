<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'original_name',
        'row_count',
        'status',
    ];

    public function mlModels()
    {
        return $this->hasMany(MlModel::class);
    }
}

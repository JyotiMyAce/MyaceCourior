<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Usps extends Model
{
    use HasFactory , HasUuids;
    protected $table = 'usps';
    protected $fillable = ['user_id','page_id','heading','sub_heading','image','description','order'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}

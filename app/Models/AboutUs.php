<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AboutUs extends Model
{
    use HasFactory , HasUuids;
    protected $table = 'about_us';
    protected $fillable = ['user_id','heading','image','description','status'];

     public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}

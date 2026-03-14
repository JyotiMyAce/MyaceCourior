<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ourstory extends Model
{
     use HasFactory , HasUuids;
    protected $table = 'our_story';
    protected $fillable = ['user_id','title','sub_title','description','image'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}

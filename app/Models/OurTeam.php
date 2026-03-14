<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OurTeam extends Model
{
    use HasFactory , HasUuids;
    protected $table = 'our_teams';
    protected $fillable = ['user_id','name','position','image','description','status'];

     public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}

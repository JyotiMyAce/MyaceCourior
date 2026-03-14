<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonsectionData extends Model
{
     use HasFactory , HasUuids;
    protected $table = 'common_section_data';
    protected $fillable = ['user_id','page_id','section_id','title','image','description','order'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}

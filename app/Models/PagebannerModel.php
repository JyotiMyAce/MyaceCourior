<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagebannerModel extends Model
{
    use HasFactory , HasUuids;
    protected $table = 'page_banner';
    protected $fillable = ['user_id','page_id','heading','sub_heading','banner_img','status'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerReview extends Model
{
    use HasFactory, HasUuids;
    protected $table ='customer_reviews';
    protected $fillable = ['user_id','name','busines_name','position_name','description','image','review_type'];

    public function admin():BelongsTo{
        return $this->belongsTo(Admin::class);
    }
}

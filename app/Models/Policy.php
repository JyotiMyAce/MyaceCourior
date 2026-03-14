<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory,HasUuids;
    protected $table = 'policy';
    protected $fillable = ['user_id','name','slug','sub_heading','image','description'];

}

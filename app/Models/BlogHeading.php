<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogHeading extends Model
{
    use HasFactory, HasUuids;
    protected $table ='blog_heading';
    protected $fillable = ['user_id','heading','description','type'];
}

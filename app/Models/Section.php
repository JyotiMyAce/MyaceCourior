<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'page_sections';
    protected $fillable = ['user_id','page_id','section_key','title','description','order','slug'];
}

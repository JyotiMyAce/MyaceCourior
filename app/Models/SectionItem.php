<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionItem extends Model
{
    use HasFactory , HasUuids;
    protected $table = 'section_items';
    protected $fillable = ['user_id','section_id','title','image','description','order'];
}

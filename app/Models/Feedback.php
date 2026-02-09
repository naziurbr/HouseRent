<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;
class Feedback extends Model
{
    protected $fillable = [
    'house_id',
    'name',
    'email',
    'title',
    'description',
    ];
    

}

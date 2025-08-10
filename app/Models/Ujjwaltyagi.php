<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ujjwaltyagi extends Model
{
    protected $table = 'ujjwaltyagi'; // यहाँ custom table का नाम दिया
    protected $fillable = ['name', 'email','mobile'];
}

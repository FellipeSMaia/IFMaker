<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LinkImportante extends Model
{
    protected $table = 'links_importantes';
    protected $fillable = ['titulo', 'url', 'icone'];
}
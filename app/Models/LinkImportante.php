<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LinkImportante extends Model
{
    use SoftDeletes;

    protected $table = 'links_importantes';
    protected $fillable = ['titulo', 'url', 'icone'];
}
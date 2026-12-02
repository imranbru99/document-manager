<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocFile extends Model
{
    protected $table = 'doc_files';

    protected $fillable = ['title', 'doc_type', 'year', 'paper'];

    protected $casts = ['paper' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avaliacoes extends Model
{
    protected $table = 'avaliacoes';
    protected $fillable = ['likes', 'deslike', 'publicao_id'];
    public $timestamps = false;
}
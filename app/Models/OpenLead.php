<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenLead extends Model
{
    protected $table = 'open_leads';

    protected $fillable = ['name', 'source', 'heat', 'next_call'];

    protected $casts = ['next_call' => 'date'];
}

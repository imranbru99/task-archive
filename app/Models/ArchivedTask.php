<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivedTask extends Model
{
    protected $table = 'archived_tasks';

    protected $fillable = ['task', 'left_on', 'reason', 'searchable', 'note'];

    protected $casts = ['left_on' => 'date', 'searchable' => 'boolean'];
}

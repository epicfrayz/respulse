<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimerHistory extends Model
{
    //
    protected $fillable = [
        'timer_id', 'entity_id', "index_server", 'user_id', 'action', 'old_data', 'new_data', 'changes', 'text_changes'
    ];
    
    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];
}

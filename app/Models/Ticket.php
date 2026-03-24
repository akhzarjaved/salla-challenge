<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{

    /**
     * NOTE: $guarded = [] allows mass assignment of all attributes.
     * Leaving it empty can be dangerous because it lets users set any column,
     * including sensitive ones like 'id' or 'user_id'.
     * It's safer to either define $fillable with allowed fields or explicitly guard sensitive columns.
     */
    protected $guarded = [];
}

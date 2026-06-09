<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Payment extends Model
{

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'payment-database';
    protected static $logOnlyDirty = true;

    protected $casts = [
    'data' => 'array',
    ];

    public function message()
    {
        return $this->belongsTo('App\Message');
    }
}

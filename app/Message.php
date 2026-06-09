<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Message extends Model
{

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'message-database';
    protected static $logOnlyDirty = true;

    protected $fillable = [
        'from', 'message',
    ];

    public function pledge()
    {
        return $this->belongsTo('App\Pledge');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function invitation()
    {
        return $this->belongsTo('App\Invitation');
    }

    public function payments()
    {
        return $this->hasMany('App\Payment');
    }
}

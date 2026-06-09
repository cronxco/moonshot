<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Pledge extends Model
{

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'pledge-database';
    protected static $logOnlyDirty = true;

    public function gift()
    {
        return $this->belongsTo('App\Gift');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function messages()
    {
        return $this->hasMany('App\Message');
    }
}

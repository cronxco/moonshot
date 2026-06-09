<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Gift extends Model
{

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'gift-database';
    protected static $logOnlyDirty = true;

    public function pledges()
    {
        return $this->hasMany('App\Pledge');
    }
}

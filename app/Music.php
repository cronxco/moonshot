<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Music extends Model
{

    use LogsActivity;
    protected $table = 'music';
    protected static $logAttributes = ['*'];
    protected static $logName = 'music-database';
    protected static $logOnlyDirty = true;

}

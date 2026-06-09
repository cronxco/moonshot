<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Notifications\Notifiable;

class Person extends Model
{

    use Notifiable;

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'person-database';
    protected static $logOnlyDirty = true;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'vegetarian', 'dietary_requirements', 'rsvp', 'child', 'plus_one',
    ];

    public function invitation()
    {
        return $this->belongsTo('App\Invitation');
    }
}

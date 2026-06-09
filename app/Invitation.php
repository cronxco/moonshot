<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Invitation extends Model
{

    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logName = 'invitation-database';
    protected static $logOnlyDirty = true;

    protected $fillable = [
        'short_description', 'code', 'address_first', 'address_second', 'address_town', 'address_postcode', 'address_country', 'evening',
    ];

    public function people()
    {
        return $this->hasMany('App\Person');
    }

    public function users()
    {
        return $this->hasMany('App\User');
    }

    public function messages()
    {
        return $this->hasMany('App\Message');
    }
}

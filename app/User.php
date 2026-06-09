<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Activitylog\Traits\HasActivity;

class User extends \TCG\Voyager\Models\User
{
    use Notifiable;

    use HasActivity;

    protected static $logAttributes = ['*'];
    protected static $ignoreChangedAttributes = ['remember_token'];
    protected static $logName = 'user-database';
    protected static $logOnlyDirty = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'invitation_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function invitation()
    {
        return $this->belongsTo('App\Invitation');
    }
}

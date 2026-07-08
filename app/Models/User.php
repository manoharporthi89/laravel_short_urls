<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class User extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $fillable = [

        'company_id',
        'name',
        'email',
        'password',
        'role'

    ];


    protected $hidden = [

        'password',
        'remember_token',

    ];


    protected function casts(): array
    {
        return [

            'password' => 'hashed',

        ];
    }



    public function company()
    {
        return $this->belongsTo(Company::class);
    }



    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class);
    }



    // role helpers

    public function isSuperAdmin()
    {
        return $this->role === 'SuperAdmin';
    }


    public function isAdmin()
    {
        return $this->role === 'Admin';
    }


    public function isMember()
    {
        return $this->role === 'Member';
    }


   public function canCreateShortUrl()
{

    return in_array(
        $this->role,
        [
            'Admin',
            'Member'
        ]
    );

}

}
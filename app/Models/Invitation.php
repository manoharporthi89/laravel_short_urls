<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Invitation extends Model
{

use HasFactory;



protected $fillable=[

'user_id',

'company_id',

'invited_by',

'status',

'accepted_at'

];





public function user()
{

return $this->belongsTo(User::class);

}





public function company()
{

return $this->belongsTo(Company::class);

}





public function invitedBy()
{

return $this->belongsTo(
User::class,
'invited_by'
);

}



}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{


public function up(): void
{


Schema::dropIfExists('invitations');



Schema::create('invitations', function(Blueprint $table){



$table->id();



$table->foreignId('user_id')
->constrained('users')
->cascadeOnDelete();



$table->foreignId('company_id')
->constrained('companies')
->cascadeOnDelete();



$table->foreignId('invited_by')
->constrained('users')
->cascadeOnDelete();




$table->enum('status',[

'pending',
'accepted'

])
->default('pending');




$table->timestamp('accepted_at')
->nullable();



$table->timestamps();



});



}




public function down(): void
{

Schema::dropIfExists('invitations');

}


};
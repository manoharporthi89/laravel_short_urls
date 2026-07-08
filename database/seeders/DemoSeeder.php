<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;


class DemoSeeder extends Seeder
{


public function run(): void
{


$companies = [


'Sembark Technologies',


'Google Solutions',


'Amazon Services',


'Microsoft Systems',


'OpenAI Labs'


];





foreach($companies as $companyName)
{



$company = Company::create([

'name'=>$companyName

]);






// create Admin

User::create([


'name'=>$companyName.' Admin',


'email'=>
strtolower(
str_replace(
' ',
'',
$companyName
)
)
.'admin@test.com',



'password'=>'password',



'role'=>'Admin',



'company_id'=>$company->id



]);









// create Members


for($i=1;$i<=3;$i++)
{



User::create([


'name'=>$companyName.' Member '.$i,



'email'=>

strtolower(
str_replace(
' ',
'',
$companyName
)
)

.'member'.$i.'@test.com',




'password'=>'password',



'role'=>'Member',



'company_id'=>$company->id




]);



}



}




}


}
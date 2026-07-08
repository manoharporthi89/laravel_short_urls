<?php

namespace Tests\Feature;


use Tests\TestCase;

use App\Models\User;
use App\Models\Company;
use App\Models\ShortUrl;

use Illuminate\Foundation\Testing\RefreshDatabase;


class ShortUrlTest extends TestCase
{

use RefreshDatabase;



/*
|--------------------------------------------------------------------------
| Admin can create short URL
|--------------------------------------------------------------------------
*/


public function test_admin_can_create_short_url()
{


$company = Company::factory()->create();



$admin = User::factory()->create([

'company_id'=>$company->id,

'role'=>'Admin'

]);



$response = $this
->actingAs($admin)
->post('/urls',[


'original_url'=>
'https://google.com'


]);



$response
->assertRedirect();



$this->assertDatabaseHas(
'short_urls',
[

'user_id'=>$admin->id

]);



}






/*
|--------------------------------------------------------------------------
| Member can create short URL
|--------------------------------------------------------------------------
*/


public function test_member_can_create_short_url()
{


$company = Company::factory()->create();



$member = User::factory()->create([

'company_id'=>$company->id,

'role'=>'Member'

]);




$response = $this
->actingAs($member)
->post('/urls',[

'original_url'=>
'https://laravel.com'

]);




$response
->assertRedirect();



$this->assertDatabaseHas(
'short_urls',
[

'user_id'=>$member->id

]);


}









/*
|--------------------------------------------------------------------------
| SuperAdmin cannot create short URL
|--------------------------------------------------------------------------
*/


public function test_superadmin_cannot_create_short_url()
{


$superAdmin = User::factory()->create([


'role'=>'SuperAdmin',

'company_id'=>null


]);




$response = $this
->actingAs($superAdmin)
->post('/urls',[


'original_url'=>
'https://test.com'


]);




$response
->assertForbidden();


}









/*
|--------------------------------------------------------------------------
| Admin sees own company URLs
|--------------------------------------------------------------------------
*/



public function test_admin_can_see_only_company_urls()
{


$companyOne = Company::factory()->create();


$companyTwo = Company::factory()->create();




$admin = User::factory()->create([


'role'=>'Admin',

'company_id'=>$companyOne->id


]);




$urlOne = ShortUrl::factory()->create([


'company_id'=>$companyOne->id


]);




$urlTwo = ShortUrl::factory()->create([


'company_id'=>$companyTwo->id


]);





$response = $this
->actingAs($admin)
->get('/urls');




$response
->assertSee(
$urlOne->short_code
);



$response
->assertDontSee(
$urlTwo->short_code
);



}










/*
|--------------------------------------------------------------------------
| Member sees own URLs
|--------------------------------------------------------------------------
*/


public function test_member_can_see_only_own_urls()
{


$company = Company::factory()->create();




$member = User::factory()->create([


'role'=>'Member',

'company_id'=>$company->id


]);





$myUrl = ShortUrl::factory()->create([


'user_id'=>$member->id,

'company_id'=>$company->id


]);





$otherUrl = ShortUrl::factory()->create([


'company_id'=>$company->id


]);





$response = $this
->actingAs($member)
->get('/urls');




$response
->assertSee(
$myUrl->short_code
);




$response
->assertDontSee(
$otherUrl->short_code
);



}









/*
|--------------------------------------------------------------------------
| Public Redirect Test
|--------------------------------------------------------------------------
*/


public function test_short_url_redirects()
{


$url = ShortUrl::factory()->create([


'original_url'=>'https://google.com',


'short_code'=>'abc123'


]);





$response = $this->get(

'/s/abc123'

);




$response
->assertRedirect(

'https://google.com'

);



}




}
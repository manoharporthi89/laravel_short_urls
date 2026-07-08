<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;
use App\Models\Company;


class ShortUrlFactory extends Factory
{


public function definition()
{


return [


'company_id'=>
Company::factory(),



'user_id'=>
User::factory(),



'original_url'=>
$this->faker->url(),



'short_code'=>
$this->faker->unique()->regexify('[A-Za-z0-9]{6}'),



'visits'=>0


];


}


}
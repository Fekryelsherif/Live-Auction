<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
 use RefreshDatabase;

 public function test_user_can_register()
 {
  $response = $this->post('/api/auth/register',[
   'fname'=>'Ahmed',
   'lname'=>'Mohamed',
   'phone'=>'0123456789',
   'address'=>'Cairo',
   'profile_image'=>null,
   'email'=>'test@test.com',
   'password'=>'123456'
  ]);

  $response->assertStatus(200);

  $this->assertDatabaseHas('users',[
   'email'=>'test@test.com'
  ]);
 }
}

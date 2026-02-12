<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\State;
use App\Models\District;
use App\Models\City;
use App\Models\Zone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Passport\Passport;

class LocationHierarchyTest extends TestCase
{
  use RefreshDatabase;

  protected $user;

  protected function setUp(): void
  {
    parent::setUp();
    $this->user = User::factory()->create();
    Passport::actingAs($this->user);
  }

  public function test_can_manage_states()
  {
    $response = $this->postJson('/api/v2/locations/states', [
      'name' => 'Maharashtra',
      'code' => 'MH'
    ]);

    $response->assertStatus(201)
      ->assertJsonPath('data.name', 'Maharashtra');

    $stateId = $response->json('data.id');

    $this->getJson("/api/v2/locations/states/$stateId")
      ->assertStatus(200)
      ->assertJsonPath('data.code', 'MH');

    $this->putJson("/api/v2/locations/states/$stateId", ['name' => 'New Maharashtra'])
      ->assertStatus(200);

    $this->deleteJson("/api/v2/locations/states/$stateId")
      ->assertStatus(200);
  }

  public function test_can_manage_districts()
  {
    $state = State::create(['name' => 'Gujarat', 'code' => 'GJ']);

    $response = $this->postJson('/api/v2/locations/districts', [
      'state_id' => $state->id,
      'name' => 'Ahmedabad'
    ]);

    $response->assertStatus(201);
    $districtId = $response->json('data.id');

    $this->getJson('/api/v2/locations/districts')
      ->assertStatus(200)
      ->assertJsonCount(1, 'data');
  }

  public function test_can_manage_cities()
  {
    $state = State::create(['name' => 'Punjab', 'code' => 'PB']);
    $district = District::create(['state_id' => $state->id, 'name' => 'Ludhiana']);

    $response = $this->postJson('/api/v2/locations/cities', [
      'district_id' => $district->id,
      'name' => 'Ludhiana City',
      'pincode' => '141001'
    ]);

    $response->assertStatus(201);
  }

  public function test_can_manage_zones_and_assignments()
  {
    $zone = Zone::create(['name' => 'North Zone']);
    $state = State::create(['name' => 'Delhi', 'code' => 'DL']);
    $district = District::create(['state_id' => $state->id, 'name' => 'Central Delhi']);
    $city = City::create(['district_id' => $district->id, 'name' => 'New Delhi', 'pincode' => '110001']);

    $response = $this->postJson("/api/v2/locations/zones/{$zone->id}/cities", [
      'city_ids' => [$city->id]
    ]);

    $response->assertStatus(200)
      ->assertJsonCount(1, 'data.cities');
  }
}

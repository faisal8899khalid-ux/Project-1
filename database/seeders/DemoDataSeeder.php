<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Property;
use App\Models\Room;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
	public function run(): void
	{
		$owner = User::where('role','owner')->first();
		if (!$owner) return;

		$property = Property::firstOrCreate([
			'name' => 'Seaside Villa',
			'user_id' => $owner->id,
		], [
			'beds' => 3,
			'baths' => 2,
		]);

		$roomLiving = Room::firstOrCreate(['property_id'=>$property->id, 'name'=>'Living Room']);
		$roomKitchen = Room::firstOrCreate(['property_id'=>$property->id, 'name'=>'Kitchen']);

		Task::firstOrCreate(['property_id'=>$property->id, 'room_id'=>$roomLiving->id, 'task_name'=>'Sweep floor']);
		Task::firstOrCreate(['property_id'=>$property->id, 'room_id'=>$roomLiving->id, 'task_name'=>'Dust shelves']);
		Task::firstOrCreate(['property_id'=>$property->id, 'room_id'=>$roomKitchen->id, 'task_name'=>'Clean sink']);
		Task::firstOrCreate(['property_id'=>$property->id, 'room_id'=>$roomKitchen->id, 'task_name'=>'Mop floor']);

		$hk = User::where('role','housekeeper')->inRandomOrder()->first();
		if ($hk) {
			Assignment::firstOrCreate([
				'property_id' => $property->id,
				'housekeeper_id' => $hk->id,
				'date' => now()->toDateString(),
			]);
		}
	}
}

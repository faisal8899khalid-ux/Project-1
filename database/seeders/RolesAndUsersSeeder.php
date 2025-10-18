<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndUsersSeeder extends Seeder
{
	public function run(): void
	{
		User::updateOrCreate(['email' => 'admin@example.com'], [
			'name' => 'Admin',
			'password' => Hash::make('password'),
			'role' => 'admin',
		]);

		$owner = User::updateOrCreate(['email' => 'owner@example.com'], [
			'name' => 'Owner One',
			'password' => Hash::make('password'),
			'role' => 'owner',
		]);

		User::updateOrCreate(['email' => 'hk1@example.com'], [
			'name' => 'Housekeeper 1',
			'password' => Hash::make('password'),
			'role' => 'housekeeper',
		]);

		User::updateOrCreate(['email' => 'hk2@example.com'], [
			'name' => 'Housekeeper 2',
			'password' => Hash::make('password'),
			'role' => 'housekeeper',
		]);
	}
}

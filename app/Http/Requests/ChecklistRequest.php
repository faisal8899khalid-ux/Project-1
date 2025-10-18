<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChecklistRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user() !== null;
	}

	public function rules(): array
	{
		return [
			'property_id' => ['required','exists:properties,id'],
			'room_id' => ['required','exists:rooms,id'],
			'task_id' => ['required','exists:tasks,id'],
			'checked_off' => ['sometimes','boolean'],
			'gps_confirmed' => ['sometimes','boolean'],
			'notes' => ['nullable','string','max:2000'],
			'photos' => ['nullable','array','min:8'],
			'photos.*' => ['file','image','mimes:jpeg,png','max:5120'],
		];
	}
}

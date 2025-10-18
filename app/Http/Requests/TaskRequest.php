<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user() !== null;
	}

	public function rules(): array
	{
		return [
			'property_id' => ['nullable','exists:properties,id'],
			'room_id' => ['nullable','exists:rooms,id'],
			'task_name' => ['required','string','max:255'],
			'description' => ['nullable','string','max:2000'],
			'is_default' => ['sometimes','boolean'],
			'active' => ['sometimes','boolean'],
		];
	}
}

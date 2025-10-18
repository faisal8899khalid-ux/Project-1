<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user() !== null;
	}

	public function rules(): array
	{
		return [
			'property_id' => ['required','exists:properties,id'],
			'name' => ['required','string','max:255'],
			'is_default' => ['sometimes','boolean'],
		];
	}
}

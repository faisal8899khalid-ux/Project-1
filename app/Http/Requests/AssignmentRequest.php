<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignmentRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user() !== null;
	}

	public function rules(): array
	{
		return [
			'property_id' => ['required','exists:properties,id'],
			'housekeeper_id' => ['required','exists:users,id'],
			'date' => ['required','date'],
		];
	}
}

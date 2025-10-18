<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user() !== null;
	}

	public function rules(): array
	{
		return [
			'name' => ['required','string','max:255'],
			'beds' => ['required','integer','min:0','max:100'],
			'baths' => ['required','integer','min:0','max:100'],
		];
	}
}

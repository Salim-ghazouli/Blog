<?php

namespace App\Http\Requests\post;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Traits\ApiResponseTrait;

class CreatePostRequest extends FormRequest
{
    use ApiResponseTrait;
    public function authorize(): bool
    {
        return True;
    }

    public function rules(): array
    {
        return [
            'description' => 'required',
            'image' => 'required|mimes:jpg,png,jped|max:5048'
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        return $this->validationError($validator);
    }
}

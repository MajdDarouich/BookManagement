<?php

namespace App\Http\Requests;

use App\FormatStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'author' => ['required', 'string'],
            'published_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'is_available' => ['boolean', 'required'],
            'color' => ['required', 'string'],
            'format' => ["required", 'string', Rule::enum(FormatStatus::class)],
        ];
    }
}

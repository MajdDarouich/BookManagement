<?php

namespace App\Http\Requests;

use App\CategorySelection;
use App\FormatStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookUpdateRequest extends FormRequest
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
            'title' => ['sometimes', 'string'],
            'author' => ['sometimes', 'string'],
            'published_year' => ['sometimes', 'integer', 'min:1900', 'max:2100'],
            'is_available' => ['boolean', 'sometimes'],
            'color' => ['sometimes', 'string'],
            'format' => ['sometimes', 'string', Rule::enum(FormatStatus::class)],
            'category' => ['sometimes', 'array'],
        ];
    }
}

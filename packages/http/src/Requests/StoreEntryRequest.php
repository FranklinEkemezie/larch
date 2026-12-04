<?php

namespace Larch\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEntryRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:255'],
            'completed' => ['nullable', 'numeric', 'gte:0', 'lte:total'],
            'total' => ['required', 'numeric', 'gt:0'],
            'groups' => ['nullable', 'array'],
            'groups.*' => [
                'string',
                'distinct',
                Rule::exists('groups', 'uuid')->where('user_id', $this->user()->id),
            ],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'completed.gte' => 'Completed must be zero or more.',
            'completed.lte' => 'Completed must be less than or equal to total.',
        ];
    }
}

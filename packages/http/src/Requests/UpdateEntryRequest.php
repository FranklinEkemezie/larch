<?php

namespace Larch\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Larch\Core\Models\Entry;

class UpdateEntryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Entry $entry */
        $entry = $this->route('entry');

        return $this->user()->is($entry->user);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        /** @var Entry $entry */
        $entry = $this->route('entry');

        $total = $this->input('total', $entry->total);

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'unit' => ['sometimes', 'required', 'string', 'max:255'],
            'completed' => ['sometimes', 'required', 'numeric', 'gte:0', 'lte:'.$total],
            'total' => ['sometimes', 'required', 'numeric', 'gt:0'],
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

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBarrierCodeAttemptRequest extends FormRequest
{
    /**
     * Anyone holding the game session link may play it.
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
            'ceramides' => ['required', 'integer', 'between:0,9'],
            'cholesterol' => ['required', 'integer', 'between:0,9'],
            'free_fatty_acid' => ['required', 'integer', 'between:0,9'],
        ];
    }
}

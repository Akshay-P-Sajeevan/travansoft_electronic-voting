<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_id.required' => 'Please select a candidate to vote for.',
            'candidate_id.exists' => 'The selected candidate is invalid.',
        ];
    }
}

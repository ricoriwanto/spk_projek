<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePairwiseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comparisons' => 'required|array',
            'comparisons.*.row' => 'required|string',
            'comparisons.*.col' => 'required|string',
            'comparisons.*.value' => 'required|numeric',
        ];
    }
}
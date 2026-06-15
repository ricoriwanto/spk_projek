<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'scores' => 'required|array',
            'scores.*.alternative_id' => 'required|string',
            'scores.*.criteria_id' => 'required|string',
            'scores.*.value' => 'required|numeric|min:1|max:10',
        ];
    }
}
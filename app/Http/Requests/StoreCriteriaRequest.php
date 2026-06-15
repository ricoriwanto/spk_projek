<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|string|max:5|unique:criteria,id,' . $this->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:cost,benefit',
        ];
    }
}
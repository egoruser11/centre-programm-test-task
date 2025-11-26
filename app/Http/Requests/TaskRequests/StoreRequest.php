<?php

namespace App\Http\Requests\TaskRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|string|in:planned,in_progress,done',
            'assigner_id' => 'required|exists:users,id',
            'ended_at' => 'nullable|date|date_format:Y-m-d',
            'files' => 'array|nullable',
            'files.*' => 'nullable|file|max:10240',
            ];

    }

    public function messages()
    {
        return [

        ];
    }
}

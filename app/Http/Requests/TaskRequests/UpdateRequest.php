<?php

namespace App\Http\Requests\TaskRequests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => 'string',
            'description' => 'string',
            'status' => 'string|in:planned,in_progress,done',
            'assigner_id' => 'exists:users,id',
            'ended_at' => 'nullable|date|date_format:Y-m-d',
            'files' => 'array',
            'files.*' => 'file|max:10240',
        ];

    }

    public function messages()
    {
        return [

        ];
    }
}

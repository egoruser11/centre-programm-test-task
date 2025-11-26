<?php

namespace App\Http\Requests\TaskRequests;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'assigner_ids' => 'nullable|array',
            'assigner_ids.*' => 'integer|exists:users,id',
            'statuses' => 'nullable|array',
            'statuses.*' => 'string|in:planned,in_progress,done',
            'ended_at_from' => 'nullable|date_format:Y-m-d',
            'ended_at_to' => 'nullable|date_format:Y-m-d|after_or_equal:ended_at_from',
            'sort_by' => 'nullable|string|in:ended_at,created_at',
            'sort_order' => 'nullable|string|in:asc,desc',
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}

<?php

namespace App\Http\Requests\Tasks;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'nullable', Rule::in(Task::STATUSES)],
            'priority' => ['sometimes', 'nullable', Rule::in(Task::PRIORITIES)],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'sort_by' => [
                'sometimes',
                Rule::in(['title', 'due_date', 'priority', 'status', 'created_at', 'updated_at']),
            ],
            'sort_direction' => ['sometimes', Rule::in(['asc', 'desc'])],
        ];
    }
}

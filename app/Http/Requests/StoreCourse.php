<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourse extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255', Rule::unique('courses', 'name')->ignore($courseId)],
            'description' => ['required', 'string', 'max:2000'],
            'syllabus' => ['nullable', 'string', 'max:5000'],
            'level' => ['required', 'string', Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'duration_weeks' => ['required', 'integer', 'min:1', 'max:52'],
            'hours' => ['required', 'integer', 'min:1', 'max:500'],
            'instructor' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'tech_stack' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}

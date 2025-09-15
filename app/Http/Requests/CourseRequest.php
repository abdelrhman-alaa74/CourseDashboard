<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'courseName'=> 'required|string|max:255',
            'courseDescription'=> 'required|string',
            'courseInstructor'=> 'required|exists:instructors,id',
            'courseSale'=> 'required|numeric|min:0',
            'courseStatus'=> 'required|string|in:draft,published,archived',
        ];
    }
}

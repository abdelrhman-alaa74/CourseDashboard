<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstructorRequest extends FormRequest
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
        'instructorName'     => 'required|string|max:100',
        'instructorEmail'    => 'required|email|max:100',
        'instructorPassword' => 'required|min:8|max:32',
        'instructorPhone'    => 'required|numeric|digits:11',
        'instructorPhoto'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'instructorCourses'   => 'required|array|min:1',
        'instructorCourses.*' => 'exists:courses,id',
    ];
}
}

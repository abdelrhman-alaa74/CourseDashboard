<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends FormRequest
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
            'studentName' => 'required|string|max:100',
            'studentEmail' => 'required|email|max:100',
            'studentPassword' => 'required|min:8|max:32',
            'studentPhone' => 'required|numeric|digits:11',
            'studentCourse' => 'required|exists:courses,id',
            'studentPhoto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            
        ];
    }
}

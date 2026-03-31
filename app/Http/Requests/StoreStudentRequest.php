<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreStudentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
      public function rules(): array
    {
        $id = $this->route('student_id');

        return [
            'student_id'    => ['sometimes','string',
                Rule::unique('students', 'student_id')->ignore($id, 'student_id'),
            ],
            'first_name'    => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255',
            'institution'   => 'nullable|string|max:255',
            'level'         => 'nullable|string|max:255',
            'speciality'    => 'nullable|string|max:255',
            'academic_year' => 'nullable|string|max:9|regex:/^\d{4}-\d{4}$/',
            'status'        => 'nullable|in:active,inactive,graduated,suspended',
        ];
    }

    public function messages(): array
    {
        return [
           'student_id.required'      => 'The student matricule is required.',
            'student_id.unique'        => 'This matricule is already registered.',
            'first_name.required'      => 'First name is required.',
            'last_name.required'       => 'Last name is required.',
            'academic_year.regex'      => 'Academic year must be in the format 2024-2025.',
            'status.in'                => 'Status must be active, inactive, graduated or suspended.',
        ];
    }
    protected function failedValidation(Validator $validator): void
    {
    throw new HttpResponseException(
        response()->json([
            'status'  => 'error',
            'message' => 'Validation failed.',
            'errors'  => $validator->errors(),
        ], 422)
    );
    }
}

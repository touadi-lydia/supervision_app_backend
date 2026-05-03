<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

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
        return [
            'id'=> ['sometimes','string', Rule::unique('students', 'id')],
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email' => ['sometimes','email','max:50',Rule::unique('students', 'email')],
            'institution'   => 'required|string|max:255',
            'level'         => 'required|string|max:255',
            'speciality'    => 'nullable|string|max:255',
            'status'        => 'nullable|in:active,inactive,graduated',
        ];
    }
    
    public function withValidator($validator) {
        $validator->after(function($validator) {

            $levelsWithoutSpeciality = ['1CP', '2CP', '1CS'];

            if (
                in_array($this->level, $levelsWithoutSpeciality) &&
                !empty($this->speciality)
            ) {
                $validator->errors()->add(
                    'speciality',
                    "Students at level {$this->level} do not have a speciality."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
           'id.required'      => 'The student id is required.',
           'email.required'      => 'The email is required.',
            'id.unique'        => 'This id is already registered.',
            'email.unique'        => 'This email is already registered.',
           'level.required'      => 'The student level is required.',
           'institution.required'      => 'The student institution is required.',
            'first_name.required'      => 'First name is required.',
            'last_name.required'       => 'Last name is required.',
            'status.in'                => 'Status must be active, inactive.',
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

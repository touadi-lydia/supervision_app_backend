<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
        $id = $this->route('id'); // gets the {id} from URL
        return [
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'     => 'required|string|max:255',
            'institution'   => 'required|string|max:255',
            'level'         => 'required|string|max:255',
            'speciality'    => 'nullable|string|max:255',
            'status'        => 'required|in:active,inactive',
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
           'email.required'      => 'The student email is required.',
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

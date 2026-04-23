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
            'id'=> ['sometimes','string', Rule::unique('students', 'id')->ignore($id, 'id'),],
            'first_name'    => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255',
            'institution'   => 'nullable|string|max:255',
            'level'         => 'nullable|string|max:255',
            'speciality'    => 'nullable|string|max:255',
            'academic_year' => 'nullable|string|max:9',
            'status'        => 'nullable|in:active,inactive,graduated',
        ];
    }
    public function messages(): array
    {
        return [
           'id.required'      => 'The student id is required.',
            'id.unique'        => 'This id is already registered.',
            'first_name.required'      => 'First name is required.',
            'last_name.required'       => 'Last name is required.',
            'status.in'                => 'Status must be active, inactive, graduated.',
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

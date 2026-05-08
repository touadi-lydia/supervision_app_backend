<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateUserResearcherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        $id = $this->route('id');
       
        return [
            // User fields
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => ['required','email',Rule::unique('users', 'email')->ignore($id),],
            'role'       => 'required|in:supervisor,labo_director,labo_assistant,admin',
            'phone'      => 'required|string|max:20',
            'is_active'  => 'required|boolean',
            'password'=>'nullable|string',

            // Researcher fields
            'degree'              => 'nullable|string',
            'research_grade'       => 'required|in:research_associate,research_officer,research_director',
            'researcher_status'    => 'required|in:teacher_researcher,researcher,phd_student',
            'original_institution' => 'required|string|max:50',
            'hindex'               => 'nullable|integer',
            'team'                 => 'nullable|string',
            'url_dblp'             => 'nullable|url',
            'url_google_scholar'   => 'nullable|url',
            'url_researchgate'     => 'nullable|url',
            'url_personal' => 'nullable|url',
        ];
    }

     public function messages(): array
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'last_name.required'    => 'The last name field is required.',
            'email.required'    => 'The email field is required.',
            'phone.required'    => 'The phone number field is required.',
            'research_grade.required'    => 'The research_grade field is required.',
            'researcher_status.required'    => 'The researcher_status field is required.',
            'role.required'    => 'The role field is required.',
            'is_active.required'    => 'The active field is required.',
            'original_institution.required'    => 'The institution field is required.',
            'email.unique' => 'This email is already taken.',
        ];
    }

    protected function failedValidation(Validator $validator): void {
    throw new HttpResponseException(
        response()->json([
            'status'  => 'error',
            'message' => 'Validation failed.',
            'errors'  => $validator->errors(),
        ], 422)
    );
    }
}

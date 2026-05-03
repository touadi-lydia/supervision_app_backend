<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProjectSupervisionRequest extends FormRequest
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
            // Supervisors — must exist in researchers table
            'supervisor1_id' => 'required|string|exists:researchers,researcher_id',
            'supervisor2_id' => 'nullable|string|exists:researchers,researcher_id|different:supervisor1_id',

            // Students — must exist in students table
            'intern1_id'    => 'required|string|exists:students,id',
            'intern2_id'    => 'nullable|string|exists:students,id|different:intern1_id',

            // Type & status — match your exact enum values
            'type'           => 'required|in:pfe,spe,master',
            'status'         => 'required|in:in_progress,completed,cancelled,extended',

            // Fields
            'title'          => 'required|string|max:500',
            'theme'          => 'required|string',
            'summary'        => 'nullable|string',
            'key_words'      => 'nullable|string|max:500',  

            // Dates
            'start_date'     => 'required|date',
            'planned_end_date' => 'required|date|after:start_date',
            'real_end_date'  => 'nullable|date|after:start_date',
        ];
    }




    public function messages(): array
    {
        return [
            'supervisor1_id.required' => 'The supervisor field is required.',
            'student1_id.required'    => 'The student field is required.',
            'start_date.required'    => 'The starting date field is required.',
            'planned_end_date.required'    => 'The prevented end date field is required.',
            'title.required'    => 'The title field is required.',
            'theme.required'    => 'The theme field is required.', 
            'supervisor1_id.exists'   => 'Supervisor does not exist.',
            'supervisor2_id.exists'   => 'coSupervisor does not exist.',
            'supervisor2_id.different'=> 'CoSupervisor must be different from the Supervisor .',
            'student1_id.exists'      => 'the first Student does not exist in the students list.',
            'student2_id.exists'      => 'the second Student does not exist in the students list.',
            'student2_id.different'   => 'the Students must be different',
            'prevented_date.after' => 'Prevented date must be after start date.',
            'real_end_date.after'  => 'End date must be after start date.',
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

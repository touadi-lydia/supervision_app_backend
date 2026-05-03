<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreResearchSupervisionRequest extends FormRequest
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
            'supervisor2_id' => 'nullable|string|exists:researchers,researcher_id',
            'researcher1_id' => 'required|string|exists:researchers,researcher_id',

            // Type & status — match your exact enum values
             'status'         => 'required|in:in_progress,completed,cancelled,extended',
            // Fields
            'title'          => 'required|string|max:500',
            'theme'          => 'nullable|string',
            'summary'        => 'nullable|string',
            'key_words'      => 'nullable|string|max:500',  

            // Dates
            'start_date'     => 'required|date',
            'planned_end_date' => 'required|date|after_or_equal:start_date',
            'real_end_date'  => 'nullable|date|after_or_equal:start_date',
        ];
    }

     public function messages(): array
    {
        return [
            'supervisor1_id.exists'   => 'Supervisor does not exist.',
            'supervisor2_id.exists'   => 'Supervisor does not exist.',
            'start_date.required'    => 'The starting date field is required.',
            'planned_end_date.required'    => 'The prevented end date field is required.',
            'supervisor2_id.different'=> 'Supervisor and Co supervisors ids must be different.',
            'researcher1_id.exists'   => 'researcher does not exist.',
            'planned_end_date.after_or_equal' => 'Prevented date must be after or equal to start date.',
            'real_end_date.after_or_equal'  => 'End date must be after or equal to start date.',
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

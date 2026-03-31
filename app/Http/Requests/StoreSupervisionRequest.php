<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class StoreSupervisionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Supervisors — must exist in researchers table
            'supervisor1_id' => 'required|string|exists:researchers,researcher_id',
            'supervisor2_id' => 'nullable|string|exists:researchers,researcher_id|different:supervisor1_id',

            // Students — must exist in students table
            'student1_id'    => 'required|string|exists:students,student_id',
            'student2_id'    => 'nullable|string|exists:students,student_id|different:student1_id',

            // Type & status — match your exact enum values
            'type'           => 'required|in:project,thesis,dissertation',
            'status'         => 'required|in:planned,in_progress,completed,cancelled,postponed',

            // Fields
            'title'          => 'required|string|max:500',
            'theme'          => 'nullable|string',
            'summary'        => 'nullable|string',
            'key_words'      => 'nullable|string|max:500',  

            // Dates
            'start_date'     => 'nullable|date',
            'prevented_date' => 'nullable|date|after_or_equal:start_date',
            'real_end_date'  => 'nullable|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'supervisor1_id.exists'   => 'Supervisor 1 does not exist.',
            'supervisor2_id.exists'   => 'Supervisor 2 does not exist.',
            'supervisor2_id.different'=> 'Supervisor 2 must be different from Supervisor 1.',
            'student1_id.exists'      => 'Student 1 does not exist.',
            'student2_id.exists'      => 'Student 2 does not exist.',
            'student2_id.different'   => 'Student 2 must be different from Student 1.',
            'type.in'                 => 'Type must be project, thesis or dissertation.',
            'status.in'               => 'Status must be planned, in_progress, completed, cancelled or postponed.',
            'prevented_date.after_or_equal' => 'Prevented date must be after or equal to start date.',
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



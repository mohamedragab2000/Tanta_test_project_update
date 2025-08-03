<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRelies extends FormRequest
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
            'title_replay' => 'required|string|max:255',
            'message_replay' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'created_at' => 'nullable|date',
            'updated_at' => 'nullable|date',
           
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title_replay.required' => 'A reply title is required',
            'message_replay.required' => 'A reply message is required',
            'attachment.file' => 'The attachment must be a file',
            'attachment.mimes' => 'Only JPG, PNG, PDF, DOC, and DOCX files are allowed',
            'attachment.max' => 'The attachment may not be larger than 2MB',
        ];
    }
}

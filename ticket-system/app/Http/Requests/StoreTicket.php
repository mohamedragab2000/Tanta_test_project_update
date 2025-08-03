<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicket extends FormRequest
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

            'title_ticket'=>'required|string|max:255',
            'description__ticket'=>'required|string',
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,medium,high',

        ];
    }
     public function messages()
    {
        return [
            'title_ticket.required' => 'Title is required.',
            'description__ticket.required' => 'Description is required.',
            'status.required' => 'Status is required.',
            'priority.required' => 'Priority is required.',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:2048',
        ];
    }
}

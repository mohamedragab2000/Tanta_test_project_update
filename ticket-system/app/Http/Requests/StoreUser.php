<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class StoreUser extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
         return true ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'first_name' => 'required|string|max:255' ,
            'last_name' =>'required|string|max:255' ,
            'username' => 'required|regex:/^[a-zA-Z][a-zA-Z0-9_]{3,20}$/',
            'email'=> 'required|email',
            'date_of_birth' => 'required | date | before:today | after:2000-01-01 ' ,
            'password' => 'required|regex:/^[a-zA-Z0-9]{8,}$/',
            'role' => 'required|in:client,support',
            'email_verified_at'      => 'nullable|date',
            'created_at'      => 'nullable|date',
            'updated_at'      => 'nullable|date',
        ];
    }
}

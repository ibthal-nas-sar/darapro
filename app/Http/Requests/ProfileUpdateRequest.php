<?php

   namespace App\Http\Requests;

   use Illuminate\Foundation\Http\FormRequest;
   use Illuminate\Validation\Rule;

   class ProfileUpdateRequest extends FormRequest
   {
       /**
        * Determine if the user is authorized to make this request.
        */
       public function authorize(): bool
       {
           return true; // يمكنك تغييره إلى auth()->check() إذا كنتِ تريدين تقييد الوصول
       }

       /**
        * Get the validation rules that apply to the request.
        */
       public function rules(): array
       {
           return [
               'full_name' => ['required', 'string', 'max:255'],
               'address' => ['required', 'string', 'max:255'],
               'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user()->id)],
           ];
       }
   }

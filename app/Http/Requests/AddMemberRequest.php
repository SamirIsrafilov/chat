<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class AddMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('room'));
    }

    
    public function rules(): array
    {
        return [
            'email'=>['required', 'email', 'exists:users,email'],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'email.exists'=>'Bu email ile istifadeci tapilmadi.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class MessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $message=$this->route('message');


        return $message
        ? $this->user()->can('update',$message)
        :$this->user()->can('send', $this->route('room'));
    }



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'body'=>['required', 'string', 'max:2000'],
        ];
    }

   
    public function messages():array
    {
        return [
            'body.required'=>'Mesaj bos ola bilmez.',
            'body.max'=>'Mesaj en cox 2000 simvol ola biler.',
        ];
    }
}

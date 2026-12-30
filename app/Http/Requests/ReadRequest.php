<?php 
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ReadRequest extends FormRequest{
    public function authorize():bool{
        return $this->user()->can('view', $this->route('room'));
    }


    public function rules(): array{
        return [
            'message_id'=>['required', 'integer','min:1'],
        ];
    }
}
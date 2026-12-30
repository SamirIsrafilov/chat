<?php
namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DirectRoomRequest extends FormRequest{

public ?User $recipient=null;

public function authorize():bool{
    return true;
}


public function rules(): array{
    return[
        'email'=>['nullable','required_without:user_id','email'],
        'user_id'=>['nullable','required_without:email', 'integer'],
    ];
}

public function after(): array{
    return [function (Validator $validator){
        if($validator->errors()->isNotEmpty()){
            return;
        }

        $this->recipient=$this->findRecipient();

        if(! $this->recipient){
            $validator->errors()->add('email','Istifadeci tapilmadi.');

        }elseif($this->recipient->is($this->user())){
            $validator->errors()->add('email','Ozunuze yaza bilmezsiniz.');
        }
    }];
}


private function findRecipient(): ?User{
    if($this->filled('email')){
        return User::where('email', $this->input('email'))->first();
    }

    return User::whereKey($this->integer('user_id'))
    ->whereHas('rooms', fn($q)=>$q->whereHas('users', fn ($q)=>$q->whereKey($this->user()->id)))
    ->first();
}
}
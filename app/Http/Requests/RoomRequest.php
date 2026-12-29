<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\RoomType;
use App\Models\Room;
use Illuminate\Validation\Rule;


class RoomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $room = $this->route('room');


        return $room ? $this->user()->can('manage', $room) : true;
    }


    public function rules(): array
    {
        $room = $this->route('room');
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('rooms', 'name')->ignore($room?->id)],
            'type' => [
                $room ? 'prohibited' : 'required',
                Rule::in([RoomType::Public->value, RoomType::Private->value]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Otagin adi mutleqdir',
            'name.unique' => 'Bu adlli otaq artiq var',
            'type.in' => 'Otaq novu yalniz aciq ve ya ozel ola biler.',
            'type.prohibited' => 'Otaq novu sonradan deyisdirile bilmez.',
        ];
    }
}

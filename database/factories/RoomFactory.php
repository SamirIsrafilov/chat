<?php

namespace Database\Factories;

use App\Enums\RoomType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_id'=>User::factory(),
            'name'=>fake()->unique()->words(2,true),
            'type'=>RoomType::Public,
        ];
    }


    public function private(): static{
        return $this->state(fn()=>['type'=>RoomType::Private]);
    }

    public function direct(): static{
        return $this->state(fn()=>['type'=>RoomType::Direct, 'owner_id'=>null, 'name'=>null]);
    }
}

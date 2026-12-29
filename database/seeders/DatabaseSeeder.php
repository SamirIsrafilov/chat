<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Message;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $users = collect(['Ali', 'Leyla', 'Murad', 'Nigar'])->map(
            fn(string $n) => User::factory()->create([
                'name' => $n,
                'email' => strtolower($n) . '@example.com',
            ])
        );

        $general=Room::factory()->create(['owner_id'=>$users[0]->id, 'name'=>'Umumi']);
        $general->users()->attach($users->pluck('id'));
        
        $secret=Room::factory()->private()->create(['owner_id'=>$users[0]->id, 'name'=>'Gizli']);
        $secret->users()->attach([$users[0]->id, $users[1]->id]);


        $dm=Room::factory()->direct()->create();
        $dm->users()->attach([$users[0]->id, $users[2]->id]);


        foreach([$general, $secret, $dm] as $room){
            $members=$room->users;

            foreach(range(1,8) as $i){
                $m= new Message(['body'=>fake()->sentence()]);
                $m->room_id=$room->id;
                $m->user_id=$members->random()->id;
                $m->save();
            }
        }
        
        }
}

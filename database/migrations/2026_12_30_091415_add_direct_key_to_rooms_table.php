<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('direct_key')->nullable()->unique()->after('type');
        });


        foreach(DB::table('rooms')->where('type', 'direct')->pluck('id') as $roomId){
            $ids=DB::table('room_user')->where('room_id', $roomId)->orderBy('user_id')->pluck('user_id');

            if($ids->count()===2){
                DB::table('rooms')->where('id', $roomId)->update(['direct_key'=>$ids->implode(':')]);

            }

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropUnique(['direct_key']);
            $table->dropColumn('direct_key');
        });
    }
};

<?php

namespace App\Enums;

enum RoomType: string{
    case Public='public';
    case Private='private';
    case Direct='direct';





    public function label():string{
        return match($this){
            self::Public=>'Aciq',
            self::Private=>'Ozel',
            self::Direct=>'Birbasa',
        };
    }


    public static function values(): array{
        return array_column(self::cases(), 'value');
    }
}
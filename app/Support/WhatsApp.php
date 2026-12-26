<?php

namespace App\Support;

final class WhatsApp
{
    public static function number(): ?string
    {
        $number = preg_replace('/[\s().-]+/', '', (string) config('services.whatsapp.number'));

        return preg_match('/^\+?([1-9][0-9]{7,14})$/D', $number, $matches) ? $matches[1] : null;
    }
}

<?php

namespace Tests\Unit;

use App\Models\ProfileSetting;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProfileSettingWhatsappUrlTest extends TestCase
{
    #[DataProvider('whatsappNumberProvider')]
    public function test_whatsapp_number_is_normalized_to_an_international_link(string $number, ?string $expected): void
    {
        $profile = new ProfileSetting(['whatsapp_number' => $number]);

        $this->assertSame($expected, $profile->whatsappUrl());
    }

    public static function whatsappNumberProvider(): array
    {
        return [
            'local leading zero' => ['0822 1133 4545', 'https://wa.me/6282211334545'],
            'international country code' => ['+62 822-1133-4545', 'https://wa.me/6282211334545'],
            'empty number' => ['', null],
            'all punctuation' => ['--', null],
        ];
    }
}

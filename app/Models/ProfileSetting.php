<?php

namespace App\Models;

use App\Support\AboutHtml;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'full_name', 'professional_title', 'tagline', 'about', 'email', 'phone', 'whatsapp_number',
    'location', 'cv_path', 'avatar_path',
])]
class ProfileSetting extends Model
{
    public function aboutHtml(): string
    {
        return AboutHtml::display($this->about);
    }

    public function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D/', '', (string) $this->whatsapp_number);

        if ($number === '') {
            return null;
        }

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return 'https://wa.me/'.$number;
    }
}

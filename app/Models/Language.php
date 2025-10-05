<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    // Bu bölüm, Language::create() veya Language::update() gibi komutlarla
    // hangi sütunların topluca doldurulabileceğini Laravel'e söyler.
    // 'name' sütununa izin verdiğimizi belirtiyoruz.
    protected $fillable = [
        'name',
    ];
}

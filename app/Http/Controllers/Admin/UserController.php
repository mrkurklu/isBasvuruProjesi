<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // User modelini kullanacağımızı belirtiyoruz
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Başvuran tüm kullanıcıları listeler.
     */
    public function index()
    {
        // Eager Loading (with('languages')) kullanarak N+1 problemini çözüyoruz.
        // Bu, her bir kullanıcının dillerini tek tek sormak yerine,
        // tüm kullanıcıların dillerini tek bir sorguda veritabanından çeker.
        // latest() ile en son başvuranlar en üstte görünür.
        $users = User::with('languages')->latest()->get();

        // Kullanıcı verilerini view'a gönderiyoruz.
        return view('admin.users.index', compact('users'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Language;

class UserInfoController extends Controller
{
    public function create()
    {
        $languages = Language::all();
        return view('user.info_form', compact('languages'));
    }

    public function store(Request $request)
    {
        // 1. Yeni alanlar için doğrulama kurallarını ekle
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:erkek,kadin', // Sadece 'erkek' veya 'kadin' olabilir
            'work_preference' => 'required|in:office,home_office,hybrid', // Sadece bu 3 değer olabilir
            'languages' => 'sometimes|array'
        ]);

        // 2. Yeni kullanıcıyı oluştur ve tüm verileri ata
        $user = new User();
        $user->name = $validatedData['name'];
        $user->gender = $validatedData['gender']; // Yeni veriyi ata
        $user->work_preference = $validatedData['work_preference']; // Yeni veriyi ata
        $user->password = bcrypt('password');
        $user->email = time() . '_' . $validatedData['name'] . '@example.com';
        $user->save();

        // 3. Dilleri kullanıcıya bağla
        if ($request->has('languages')) {
            $user->languages()->sync($validatedData['languages']);
        }

        return redirect()->back()->with('success', 'Bilgileriniz başarıyla kaydedildi!');
    }
}

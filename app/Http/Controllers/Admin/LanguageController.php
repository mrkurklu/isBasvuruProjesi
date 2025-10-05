<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    /**
     * Tüm dilleri listeleyen sayfayı gösterir.
     * (GET /admin/languages)
     */
    public function index()
    {
        // Dilleri en son eklenene göre sıralayıp, sayfalama yaparak getirir.
        $languages = Language::latest()->paginate(10);

        // Verileri view'e gönderir.
        return view('admin.languages.index', compact('languages'));
    }

    /**
     * Yeni bir dil eklemek için kullanılan formu gösterir.
     * (GET /admin/languages/create)
     */
   // public function create()

      //  return view('admin.languages.create');


    /**
     * Formdan gelen verilerle yeni bir dil oluşturur ve veritabanına kaydeder.
     * (POST /admin/languages)
     */
    public function store(Request $request)
    {
        // 1. Gelen veriyi doğrular (boş olamaz, daha önce eklenmiş olamaz)
        $validatedData = $request->validate([
            'name' => 'required|string|unique:languages,name|max:255',
        ]);

        // 2. Yeni dili veritabanına kaydeder
        Language::create($validatedData);

        // 3. EN ÖNEMLİ KISIM: Kullanıcıyı DİL LİSTESİNE geri yönlendirir ve başarı mesajı gösterir.
        return redirect()->route('admin.languages.index')->with('success', 'Dil başarıyla eklendi!');
    }

    /**
     * Belirli bir dili düzenlemek için kullanılan formu gösterir.
     * (GET /admin/languages/{language}/edit)
     * Laravel'in "Route Model Binding" özelliği sayesinde ID ile gelen dil otomatik olarak bulunur.
     */
    public function edit(Language $language)
    {
        return view('admin.languages.edit', compact('language'));
    }

    /**
     * Formdan gelen verilerle mevcut bir dili günceller.
     * (PUT/PATCH /admin/languages/{language})
     */
    public function update(Request $request, Language $language)
    {
        // Doğrulama yapılırken, 'name' alanının benzersizliği kontrol edilir,
        // ancak güncellenen dilin kendi adı bu kontrolden muaf tutulur.
        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('languages')->ignore($language->id),
            ],
        ]);

        // Dili yeni verilerle günceller.
        $language->update($validatedData);

        // Kullanıcıyı dil listesine yönlendirir ve bir başarı mesajı gösterir.
        return redirect()->route('admin.languages.index')->with('success', 'Dil başarıyla güncellendi.');
    }

    /**
     * Belirli bir dili veritabanından siler.
     * (DELETE /admin/languages/{language})
     */
    public function destroy(Language $language)
    {
        // Dili siler.
        $language->delete();

        // Kullanıcıyı dil listesine yönlendirir ve bir başarı mesajı gösterir.
        return redirect()->route('admin.languages.index')->with('success', 'Dil başarıyla silindi.');
    }
}

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dil Yönetimi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Sadece bu sayfaya özel ek stiller */
        .language-list { list-style: none; padding: 0; margin-top: 20px; }
        .language-list li { background-color: #f9f9f9; border: 1px solid #ddd; padding: 10px; margin-bottom: 5px; border-radius: 4px; }
        .form-inline { display: flex; gap: 10px; align-items: center; }
        .form-inline input { flex-grow: 1; } /* Inputun mevcut alanı kaplamasını sağlar */
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 10px; border-radius: 4px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Dil Yönetimi</h1>

    <!-- BAŞARI MESAJI GÖSTERME ALANI -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ======================================== -->
    <!-- YENİ DİL EKLEME FORMU BURADA BAŞLIYOR -->
    <!-- ======================================== -->
    <form action="{{ route('admin.languages.store') }}" method="POST">
        @csrf <!-- Laravel Güvenlik Kodu -->

        <div class="form-group">
            <label for="name"><strong>Yeni Dil Ekle:</strong></label>
            <div class="form-inline">
                <input type="text" id="name" name="name" placeholder="Örn: Python" required>
                <button type="submit" class="btn btn-secondary">Ekle</button>
            </div>

            <!-- HATA MESAJI GÖSTERME ALANI -->
            @error('name')
            <div class="alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </form>
    <!-- ======================================== -->
    <!-- YENİ DİL EKLEME FORMU BURADA BİTİYOR  -->
    <!-- ======================================== -->


    <hr style="margin: 30px 0;">


    <h3>Mevcut Diller</h3>
    <ul class="language-list">
        @forelse ($languages as $language)
            <li>{{ $language->name }}</li>
        @empty
            <li>Gösterilecek dil bulunamadı. Lütfen yukarıdan ekleyin.</li>
        @endforelse
    </ul>

    <br>
    <a href="/" class="link">Anasayfaya Dön</a>
</div>

</body>
</html>

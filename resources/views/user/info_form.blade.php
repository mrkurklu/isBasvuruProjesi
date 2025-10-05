<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Bilgi Formu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h1>Kullanıcı Bilgilerini Girin</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.info.store') }}" method="POST">
        @csrf

        <!-- Ad Soyad Alanı -->
        <div class="form-group">
            <label for="name">Adınız Soyadınız:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <!-- YENİ: Cinsiyet Seçim Alanı -->
        <div class="form-group">
            <label>Cinsiyet:</label>
            <div class="checkbox-group">
                <div class="checkbox-item">
                    <input type="radio" id="erkek" name="gender" value="erkek" required>
                    <label for="erkek">Erkek</label>
                </div>
                <div class="checkbox-item">
                    <input type="radio" id="kadin" name="gender" value="kadin">
                    <label for="kadin">Kadın</label>
                </div>
            </div>
        </div>

        <!-- YENİ: Çalışma Türü Seçim Alanı -->
        <div class="form-group">
            <label for="work_preference">Çalışma Şekli:</label>
            <select name="work_preference" id="work_preference" class="form-group input[type='text']" style="width: 100%; padding: 10px;" required>
                <option value="" disabled selected>Lütfen seçiniz...</option>
                <option value="office">Ofis</option>
                <option value="home_office">Home Office</option>
                <option value="hybrid">Hibrit</option>
            </select>
        </div>

        <!-- Bildiği Diller Alanı -->
        <div class="form-group">
            <label>Bildiğiniz Diller:</label>
            <div class="checkbox-group">
                @forelse($languages as $language)
                    <div class="checkbox-item">
                        <input type="checkbox" id="lang-{{ $language->id }}" name="languages[]" value="{{ $language->id }}">
                        <label for="lang-{{ $language->id }}">{{ $language->name }}</label>
                    </div>
                @empty
                    <p>Seçilebilecek dil bulunamadı. Lütfen admin panelinden dil ekleyin.</p>
                @endforelse
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Kaydet</button>
        <a href="/" class="link" style="margin-left: 15px;">Anasayfaya Dön</a>
    </form>
</div>

</body>
</html>

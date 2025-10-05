<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proje Anasayfa</title>
    <!-- Sadece anasayfanın ihtiyacı olan CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h1>Proje Yönetim Paneli</h1>
    <div>
        <a href="{{ route('user.info.create') }}" class="btn btn-primary">Kullanıcı Bilgi Formu</a>
        <a href="{{ route('admin.languages.index') }}" class="btn btn-secondary">Admin Dil Yönetimi</a>
        <a href="{{ route('admin.users.index') }}" class="btn" style="background-color: #dd6b20;">Başvuruları Görüntüle</a>
    </div>
</div>

</body>
</html>

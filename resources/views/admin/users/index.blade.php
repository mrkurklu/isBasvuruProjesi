<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Başvuran Kullanıcılar</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container" style="max-width: 900px;"> <!-- Sayfanın daha geniş olması için max-width artırıldı -->
    <h1>Başvuran Kullanıcılar</h1>

    <table class="user-table">
        <thead>
        <tr>
            <th>Ad Soyad</th>
            <th>Cinsiyet</th>
            <th>Çalışma Şekli</th>
            <th>Bildiği Diller</th>
            <th>Başvuru Tarihi</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ ucfirst($user->gender) }}</td> <!-- ucfirst ile ilk harfi büyük yaparız -->
                <td>{{ $user->work_preference }}</td>
                <td>
                    {{-- Bir kullanıcının birden çok dili olabileceği için virgülle ayırarak yazdırıyoruz --}}
                    {{ $user->languages->pluck('name')->implode(', ') }}
                </td>
                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Hiç başvuru bulunamadı.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <br>
    <a href="/" class="link">Anasayfaya Dön</a>
</div>

</body>
</html>

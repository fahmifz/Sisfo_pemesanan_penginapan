<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
</head>
<body>

<h2>Edit Profil</h2>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="/profil/update" method="POST">
    @csrf

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_user" value="{{ $user->nama_user }}"><br><br>

    <label>Username</label><br>
    <input type="text" name="username" value="{{ $user->username }}"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="{{ $user->email }}"><br><br>

    <label>Password Baru (kosongkan jika tidak diganti)</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Update Profil</button>
</form>

<br>
<a href="/Users/dashboard">Kembali</a>

</body>
</html>

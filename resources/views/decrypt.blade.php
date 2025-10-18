<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <nav class="navbar">
            <ul>
                <li><a href="/main"> DASHBOARD</a></li>
                <li><a href="/decrypt"> DECRYPT</a></li>
                <li><a href="/tabel"> TABEL</a></li>
                <li><a href="/logout"> LOGOUT</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <form action="{{route('ubah',['id'])}}" method="post">
            @csrf
            @if (session('success'))
            <div id="successPopup" class="popup">
                <div class="popup-content">
                    <h3>Berhasil!</h3>
                    <p>{{ session('success') }}</p>
                    <button id="closeSuccessPopup">Tutup</button>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div id="errorPopup" class="popup">
                <div class="popup-content">
                    <h3>Terjadi Kesalahan!</h3>
                    <p>{{ session('error') }}</p>
                    <button id="closePopup">Tutup</button>
                </div>
            </div>
            @endif
            <div class="input-group">
                <label for="Password">Password</label><br>
                <input type="password" name="password" placeholder="Masukkan Password" required>
                <select name="aksi">
                    <option value="decrypt">🔓 Dekripsi</option>
                    <option value="encrypt">🔒 Enkripsi</option>
                </select>
            </div>
            <button type="submit">Proccess</button>
        </form>

    </main>

</body>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const closePopup = document.getElementById("closePopup");
        const closeSuccessPopup = document.getElementById("closeSuccessPopup");
        if (closePopup) {
            closePopup.addEventListener("click", () => {
                document.getElementById("errorPopup").style.display = "none";
            });
        }
        if (closeSuccessPopup) {
            closeSuccessPopup.addEventListener("click", () => {
                document.getElementById("successPopup").style.display = "none";
            });
        }
    });
</script>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/register.css')}}">
</head>

<body>
    <main>
        <div class="content">
            <article>
                <div class="right">
                    <h1>Design with us</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi lobortis maximus nunc, ac rhoncus odio congue quis. Sed ac semper orci, eu porttitor lacus. </p>
                </div>
            </article>
            <aside>
                <div class="left">
                    <div class="header">
                        <span>Don’t have an acount?</span>
                        <span> <a href=""> Register </a></span>
                    </div>
                    <h2>Register</h2>



                    <form action="{{route('daftar') }}" method="post">
                        @csrf
                        @if ($errors->any())
                        <div id="errorPopup" class="popup">
                            <div class="popup-content">
                                <h3>Terjadi Kesalahan!</h3>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button id="closePopup">Tutup</button>
                            </div>
                        </div>
                        @endif
                        <div class="input-group">
                            <label for="username">Username</label><br>
                            <input type="text" name="username" placeholder="Masukkan Username" value="{{old('username')}}" required><br>

                        </div>
                        <div class="input-group">
                            <label for="password">Password</label><br>
                            <input type="password" name="password" placeholder="Masukkan Password" required><br>

                        </div>
                        <button type="submit">Daftar</button>
                    </form>
                </div>

                <footer>
                    <span>Already have an acount?</span>
                    <span><a href="/">Login </a></span>
                </footer>

            </aside>
        </div>
    </main>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const popup = document.getElementById("errorPopup");
        const closeBtn = document.getElementById("closePopup");

        if (popup) {
            closeBtn.addEventListener("click", function() {
                popup.style.display = "none";
            });
        }
    });
</script>

</html>
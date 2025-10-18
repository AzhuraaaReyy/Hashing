<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</head>

<body>

    <main>
        <div class="content">
            <article>
                <div class="right">
                    <h1>Design with us</h1>
                    <p>Lorem ipsum dolor sit amet,
                        consectetur adipiscing elit.
                        Morbi lobortis maximus nunc, ac rhoncus odio
                        congue quis. Sed ac semper orci,
                        eu porttitor lacus.
                    </p>
                </div>
            </article>
            <aside>
                <div class="header">
                    <span>Don’t have an acount?</span>
                    <span> <a href=""> Register </a></span>
                </div>
                <div class="left">

                    <h2>Login</h2>

                    <a href="">
                        <p><i class="fab fa-google"></i> Continue with Google</p>
                    </a>
                    <a href="">
                        <p><i class="fab fa-facebook-f"></i> Continue with Facebook</p>
                    </a>
                    <div class="divider">
                        <span>OR</span>
                    </div>


                    <form action="{{route('auth')}}" method="post">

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
                            <input type="text" id="username" name="username" placeholder="Masukkan Username" value="{{old('username')}}" required><br>
                        </div>
                        <div class="input-group">
                            <label for="password">Password</label><br>
                            <input type="password" id="password" name="password" placeholder="Masukkan Password" required><br>
                        </div>
                        <div class="pass">
                            <span><a href="">Forget your password?</a></span>
                        </div>
                        <button type="submit">Login</button>
                    </form>
                </div>

                <footer>
                    <span>Don’t have an acount? </span>
                    <span><a href="/register">Register</a></span>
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
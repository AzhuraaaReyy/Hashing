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
    <mai>
        <table class="table table-bordered ">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Password Enkripsi</th>
                    <th>Hash Value</th>
                    <th>Salt Value</th>
                    <th>Final Hash</th>
                    <th>Decrypt</th>

                </tr>
            </thead>
            <tbody>
                @forelse($content as $d)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$d->username}}</td>
                    <td>{{$d->password}}</td>
                    <td>{{$d->pwd_enkrip}}</td>
                    <td>{{$d->hash_value}}</td>
                    <td>{{$d->salt_value}}</td>
                    <td>{{$d->final_hash}}</td>
                    <td>{{$d->decrypt ?? 'belum didekripsi'}}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada Data</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </mai>
</body>

</html>
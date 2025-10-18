<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/content.css') }}">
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
        <div class="content">
            <article>
                <h2>BERHASIL MASUKK,Selamat Datang {{ Auth::user()->username }}</h2>
                <h1>Apa itu keamanan siber?</h1>
                <p>The rise in digital cyberattacks has made cybersecurity a priority for businesses and individuals.
                    For businesses, cybercrimes can lead to financial loss, operational disruption, data breaches,
                    and a loss of trust, while individuals face identity theft, financial fraud, and privacy invasion.
                </p>
            </article>
            <aside>
                <img src="{{ asset('images/cyber.jpeg') }}">
            </aside>
        </div>
        <hr>
        <div class="content2">
            <div class="left">
                <aside>
                    <ul>
                        <li><a href="#1"> Apa itu keamanan siber</a></li>
                        <li><a href="#2"> Mengapa keamanan siber penting?</a></li>
                        <li><a href="#3"> Jenis-jenis ancaman keamanan siber</a></li>
                    </ul>
                </aside>
            </div>
            <div class="right">
                <article id="1">
                    <h1>Apa itu keamanan siber?</h1>
                    <p>Keamanan siber adalah praktik melindungi sistem, jaringan, dan program dari serangan digital. Serangan siber ini biasanya bertujuan untuk mengakses, mengubah, atau menghancurkan informasi sensitif; memeras uang dari pengguna melalui ransomware ; atau mengganggu proses bisnis normal.

                        Menerapkan langkah-langkah keamanan siber yang efektif sangat menantang saat ini karena jumlah perangkat lebih banyak daripada jumlah manusia, dan para penyerang menjadi lebih inovatif.

                        Postur keamanan siber yang sukses memiliki beberapa lapisan perlindungan yang tersebar di seluruh komputer, jaringan, program, atau data yang ingin dijaga keamanannya. Dalam sebuah organisasi, sistem gerbang manajemen ancaman terpadu dapat mengotomatiskan integrasi lintas produk dan mempercepat fungsi operasi keamanan utama: deteksi, investigasi, dan remediasi. Manusia, proses, dan teknologi harus saling melengkapi untuk menciptakan pertahanan yang efektif terhadap serangan siber.</p>

                    <h2>Rakyat</h2>
                    <p>Pengguna harus memahami dan mematuhi prinsip-prinsip dasar perlindungan data dan keamanan privasi seperti memilih kata sandi yang kuat, berhati-hati terhadap lampiran email, dan mencadangkan data. Pelajari lebih lanjut tentang prinsip-prinsip dasar keamanan siber dari 10 Tips Siber Teratas (PDF) ini .</p>

                    <h2>Proses</h2>
                    <p>Organisasi harus memiliki kerangka kerja tentang cara menangani serangan siber, baik yang berhasil maupun yang dicoba. Salah satu model yang sangat dihormati, kerangka kerja keamanan siber NIST , dapat memandu Anda. Kerangka kerja ini menjelaskan cara mengidentifikasi serangan, melindungi sistem, mendeteksi dan merespons ancaman, serta memulihkan diri dari serangan yang berhasil.</p>

                    <h2>Teknologi</h2>
                    <p>Teknologi sangat penting untuk menyediakan perangkat keamanan komputer yang dibutuhkan organisasi dan individu guna melindungi diri dari serangan siber. Tiga entitas utama harus dilindungi: perangkat titik akhir seperti komputer, perangkat pintar, dan router; jaringan; dan cloud. Teknologi umum yang digunakan untuk melindungi entitas ini meliputi firewall generasi mendatang , penyaringan Sistem Nama Domain (DNS) , perlindungan malware , perangkat lunak antivirus, dan solusi keamanan email .</p>
                </article>

                <article id="2">
                    <h1>Mengapa keamanan siber penting?</h1>
                    <p>Di dunia yang terhubung saat ini, semua orang mendapatkan manfaat dari solusi keamanan siber yang canggih . Pada tingkat individu, serangan keamanan siber dapat mengakibatkan berbagai hal, mulai dari pencurian identitas, upaya pemerasan, hingga hilangnya data penting seperti foto keluarga. Semua orang bergantung pada infrastruktur penting seperti pembangkit listrik, rumah sakit, dan perusahaan jasa keuangan. Mengamankan organisasi-organisasi ini dan organisasi lainnya sangat penting untuk menjaga masyarakat kita tetap berfungsi.

                        Semua orang juga mendapatkan manfaat dari karya para peneliti ancaman siber, seperti tim yang terdiri dari 250 peneliti ancaman di Talos, yang menyelidiki ancaman dan strategi serangan siber baru dan yang sedang berkembang. Mereka mengungkap kerentanan baru, mengedukasi publik tentang pentingnya keamanan siber, dan memperkuat perangkat sumber terbuka. Karya mereka menjadikan internet lebih aman bagi semua orang.</p>
                </article>

                <article id="3">
                    <h1>Jenis-jenis ancaman keamanan siber</h1>

                    <h2>Keamanan cloud</h2>
                    <p>Keamanan cloud menyediakan deteksi dan remediasi ancaman yang cepat, meningkatkan visibilitas dan kecerdasan untuk mencegah dampak malware. Keamanan cloud memberikan perlindungan yang tangguh di lingkungan multicloud, menyederhanakan keamanan tanpa memengaruhi produktivitas pengguna, dan penting untuk keamanan aplikasi, data, dan pengguna, baik dalam lingkungan kerja hibrida maupun jarak jauh. Sifat keamanan cloud yang skalabel memungkinkan perlindungan bagi beragam pengguna, perangkat, dan aplikasi cloud, memastikan cakupan komprehensif di semua titik potensi serangan.</p>

                    <h2>Identitas</h2>
                    <p>Keamanan identitas dan manajemen akses melibatkan perlindungan identitas digital individu, perangkat, dan organisasi. Hal ini mencakup penerapan proses, alat, dan kebijakan keamanan yang mengontrol akses pengguna ke akun dan memungkinkan produktivitas dengan akses mudah ke informasi penting tanpa risiko.

                        Tiga tujuan utama keamanan identitas adalah:

                    <ol>
                        <li>Mengautentikasi identitas pengguna</li>
                        <li>Otorisasi akses ke sumber daya yang sesuai</li>
                        <li>Pantau aktivitas akses untuk postur tubuh yang lemah dan aktivitas yang mencurigakan</li>
                    </ol>
                    </p>

                    <h2>Perangkat lunak jahat</h2>
                    <p>Malware adalah jenis perangkat lunak yang dirancang untuk memperoleh akses tidak sah atau menyebabkan kerusakan pada komputer.</p>

                    <h2>Penipuan</h2>
                    <p>Phishing adalah praktik pengiriman email palsu yang menyerupai email dari sumber tepercaya. Tujuannya adalah mencuri data sensitif, seperti nomor kartu kredit dan informasi login, dan merupakan jenis serangan siber yang paling umum. Anda dapat membantu melindungi diri melalui edukasi atau solusi teknologi yang menyaring email berbahaya.</p>

                    <h2>Ransomware</h2>
                    <p>Ransomware adalah jenis perangkat lunak berbahaya yang dirancang untuk memeras uang dengan memblokir akses ke berkas atau sistem komputer hingga tebusan dibayarkan. Membayar tebusan tidak menjamin bahwa berkas akan dipulihkan atau sistem akan dipulihkan.</p>

                    <h2>Deteksi ancaman</h2>
                    <p>Sistem deteksi dan respons lanjutan (XDR) yang efektif mengintegrasikan solusi di seluruh tumpukan keamanan, sehingga memudahkan analis untuk berfokus pada deteksi ancaman yang komprehensif, memprioritaskan respons insiden, dan meningkatkan produktivitas. Dengan visibilitas dan konteks yang lebih luas mengenai ancaman keamanan data, peristiwa yang sebelumnya tidak tertangani akan muncul ke tingkat kesadaran yang lebih tinggi, sehingga memungkinkan tim keamanan siber untuk segera menghilangkan dampak lebih lanjut dan mengurangi tingkat keparahan serta cakupan serangan.</p>
                </article>
            </div>
        </div>
    </main>

</body>

</html>
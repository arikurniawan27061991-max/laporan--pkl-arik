<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tools Yang Saya Gunakan</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#ffffff;
}

.container{
    width:90%;
    margin:auto;
    padding:30px 0;
}

.title{
    text-align:center;
    font-size:48px;
    font-weight:bold;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    font-size:32px;
    font-weight:bold;
    margin-bottom:40px;
}

/* CARD TOOLS */

.tool-card{
    display:flex;
    align-items:center;
    gap:30px;
    margin-bottom:35px;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

.tool-image{
    width:220px;
    height:220px;
    object-fit:contain;
    background:white;
    border-radius:15px;
    padding:10px;
}

.tool-content{
    flex:1;
}

.tool-title{
    font-size:32px;
    font-weight:bold;
    margin-bottom:15px;
}

.tool-desc{
    font-size:19px;
    line-height:1.8;
    text-align:justify;
}

/* VISUAL STUDIO CODE */

.vscode{
    background:
    linear-gradient(
        135deg,
        #0078d7,
        #005fa3,
        #003b6f
    );
    color:white;
}

/* FIGMA */

.figma{
    background:
    linear-gradient(
        135deg,
        #f24e1e,
        #a259ff,
        #0acf83
    );
    color:white;
}

/* WORDPRESS */

.wordpress{
    background:
    linear-gradient(
        135deg,
        #21759b,
        #1d4f6f,
        #0f2d40
    );
    color:white;
}

/* BUTTON */

.button-group{
    margin-top:40px;
    display:flex;
    justify-content:space-between;
    width:100%;
}

.back-btn,
.next-btn{
    padding:12px 35px;
    font-size:18px;
    font-weight:bold;
    border:none;
    border-radius:8px;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.back-btn:hover,
.next-btn:hover{
    background:#0b5ed7;
}

</style>
</head>
<body>

<div class="container">

    <div class="title">
        TOOLS YANG SAYA GUNAKAN SAAT DI
    </div>

    <div class="subtitle">
        PT. STUDIO KAMI MANDIRI
    </div>

    <!-- VISUAL STUDIO CODE -->

    <div class="tool-card vscode">

        <img src="images/visual_studio_code.png"
             alt="Visual Studio Code"
             class="tool-image">

        <div class="tool-content">

            <div class="tool-title">
                Visual Studio Code
            </div>

            <div class="tool-desc">
                Visual Studio Code merupakan aplikasi yang digunakan sebagai editor kode utama selama kegiatan Praktik Kerja Lapangan. Aplikasi ini membantu dalam proses pembuatan, pengeditan, dan pengelolaan kode program untuk pengembangan website maupun aplikasi. Dengan berbagai fitur yang tersedia, pekerjaan menjadi lebih cepat, terstruktur, dan efisien.
            </div>

        </div>

    </div>

    <!-- FIGMA -->

    <div class="tool-card figma">

        <img src="images/figma.png"
             alt="Figma"
             class="tool-image">

        <div class="tool-content">

            <div class="tool-title">
                Figma
            </div>

            <div class="tool-desc">
                Figma digunakan untuk membuat desain antarmuka pengguna atau User Interface (UI). Melalui aplikasi ini, proses perancangan tampilan website dan aplikasi dapat dilakukan sebelum memasuki tahap pengembangan. Figma memudahkan proses kolaborasi dan penyusunan desain yang menarik serta mudah digunakan oleh pengguna.
            </div>

        </div>

    </div>

    <!-- WORDPRESS -->

    <div class="tool-card wordpress">

        <img src="images/wordpress.png"
             alt="WordPress"
             class="tool-image">

        <div class="tool-content">

            <div class="tool-title">
                WordPress
            </div>

            <div class="tool-desc">
                WordPress digunakan sebagai platform untuk membuat dan mengelola website. Dengan WordPress, proses pembuatan halaman, pengaturan konten, serta publikasi artikel dapat dilakukan dengan lebih mudah. Platform ini membantu dalam mengelola website secara efektif tanpa harus membuat seluruh sistem dari awal.
            </div>

        </div>

    </div>

    <div class="button-group">

        <button class="back-btn"
                onclick="window.location.href='halaman5.php'">
            ← KEMBALI
        </button>

        <button class="next-btn"
                onclick="window.location.href='halaman7.php'">
            SELANJUTNYA →
        </button>

    </div>

</div>

</body>
</html>
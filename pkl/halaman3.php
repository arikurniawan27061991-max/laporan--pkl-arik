<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Umum</title>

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
    text-align:center;
    padding-top:30px;
}

.title{
    font-size:48px;
    font-weight:bold;
    margin-bottom:10px;
}

.subtitle{
    font-size:32px;
    font-weight:bold;
    margin-bottom:25px;
}

.slider{
    width:450px;
    margin:auto;
}

.slider img{
    width:100%;
    height:280px;
    object-fit:contain;
    display:none;
}

.slider img.active{
    display:block;
}

.company-info{
    width:800px;
    margin:25px auto;
    text-align:left;
    font-size:20px;
}

.company-info table{
    margin:auto;
    border-collapse:collapse;
}

.company-info td{
    padding:8px 10px;
    vertical-align:top;
}

.label{
    font-weight:bold;
    width:130px;
}

.company-info a{
    color:#0d6efd;
    text-decoration:none;
}

.company-info a:hover{
    text-decoration:underline;
}
.company-logo{
    width:120px;
    height:auto;
    vertical-align:middle;
}

.company-description{
    width:80%;
    margin:25px auto;
    text-align:justify;
    font-size:18px;
    line-height:1.8;
}

.button-group{
    margin-top:20px;
    position:relative;
    top:-20px;
    display:flex;
    justify-content:space-between;
    width:90%;
    margin-left:auto;
    margin-right:auto;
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
        INFORMASI UMUM
    </div>

    <div class="subtitle">
        PT. STUDIO KAMI MANDIRI
    </div>

    <div class="slider">
        <img src="images/kantor_lama.png" class="active" alt="Kantor Lama">
        <img src="images/kantor_baru.png" alt="Kantor Baru">
    </div>

    <div class="company-info">

        <table>

            <tr>
                <td class="label">Pimpinan</td>
                <td>:</td>
                <td>I Gusti Ngurah Indra Satwika Mantara, S.Bns</td>
            </tr>

            <tr>
                <td class="label">Alamat Lama</td>
                <td>:</td>
                <td>Jl. MH. Thamrin No.33-35, Pemecutan, Kec. Denpasar Barat, Kota Denpasar, Bali 80119</td>
            </tr>

            <tr>
                <td class="label">Alamat Baru</td>
                <td>:</td>
                <td>Jl. Serma Made Pil No.10B, Dauh Puri Klod, Kec. Denpasar Barat, Kota Denpasar, Bali 80114</td>
            </tr>

            <tr>
                <td class="label">Website</td>
                <td>:</td>
                <td>
                    <a href="https://studiokami.co.id/" target="_blank">
                        https://studiokami.co.id/
                    </a>
                </td>
            </tr>

            <tr>
                <td class="label">Logo</td>
                <td>:</td>
                <td>
                    <img src="images/logo-studio.png"
                         alt="Logo Studio"
                         class="company-logo">
                </td>
            </tr>

        </table>

    </div>

    <div class="company-description">
        <p>
            <strong>PT. Studio Kami Mandiri</strong> merupakan perusahaan yang bergerak di bidang teknologi informasi dan pengembangan perangkat lunak. Perusahaan ini menyediakan layanan pembuatan aplikasi yang dapat diakses melalui <i>web browser</i>, pengembangan aplikasi untuk perangkat <i>Android</i>, aplikasi untuk <i>iPhone</i>, serta aplikasi <i>desktop</i> yang dapat dijalankan pada sistem operasi <i>Windows</i>. Dengan dukungan tim yang profesional, perusahaan berkomitmen untuk menghadirkan solusi digital yang inovatif, mudah digunakan, dan sesuai dengan kebutuhan pengguna maupun dunia industri.
        </p>
    </div>


    <div class="company-description">
    <p>
        <strong>Arti Logo</strong><br><br>

        Konsep daun pada logo <strong>PT. Studio Kami Mandiri</strong> melambangkan proses pertumbuhan dan perkembangan yang berkelanjutan. Filosofi ini mencerminkan harapan agar perusahaan dapat terus tumbuh, berkembang, dan beradaptasi dengan kemajuan teknologi. Selain itu, bentuk daun juga menggambarkan kreativitas, inovasi, serta semangat kebersamaan yang menjadi landasan dalam mengembangkan solusi teknologi yang bermanfaat bagi masyarakat dan dunia industri.
    </p>
</div>

    <div class="button-group">

        <button class="back-btn"
                onclick="window.location.href='halaman2.php'">
            ← KEMBALI
        </button>

        <button class="next-btn"
                onclick="window.location.href='halaman4.php'">
            SELANJUTNYA →
        </button>

    </div>

</div>

<script>

const slides = document.querySelectorAll('.slider img');
let current = 0;

setInterval(() => {

    slides[current].classList.remove('active');

    current++;

    if(current >= slides.length){
        current = 0;
    }

    slides[current].classList.add('active');

}, 3000);

</script>

</body>
</html>
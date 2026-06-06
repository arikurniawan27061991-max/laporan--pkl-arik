<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dalam PT. Studio Kami Mandiri</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#ffffff;
}

.container{
    width:95%;
    margin:auto;
    padding-top:30px;
}

.title{
    text-align:center;
    font-size:48px;
    font-weight:bold;
    margin-bottom:40px;
}

.content{
    display:flex;
    align-items:flex-start;
    gap:40px;
}

.content img{
    width:450px;
    height:auto;
    border-radius:10px;
}

.text-content{
    flex:1;
}

.subtitle{
    font-size:32px;
    font-weight:bold;
    margin-bottom:20px;
}

.description{
    font-size:20px;
    line-height:1.8;
    text-align:justify;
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
        DALAM PT. STUDIO KAMI MANDIRI
    </div>

    <div class="content">

        <img src="images/suasana.png" alt="Suasana Kantor">

        <div class="text-content">

            <div class="subtitle">
                Kondisi Ruangan PT. Studio Kami Mandiri
            </div>

            <div class="description">
                Lingkungan kerja di <strong>PT. Studio Kami Mandiri</strong> memiliki suasana yang bersih, rapi, dan nyaman sehingga mendukung produktivitas dalam bekerja. Penataan ruangan yang baik serta fasilitas yang memadai membuat aktivitas kerja dapat berjalan dengan lancar dan terorganisir.

                Selain kondisi ruangan yang nyaman, hubungan antar karyawan juga terjalin dengan sangat baik. Seluruh rekan kerja bersikap ramah, terbuka, dan selalu siap membantu ketika terdapat kesulitan dalam pekerjaan. Suasana kerja yang tercipta tidak hanya profesional, tetapi juga penuh keakraban sehingga memberikan pengalaman yang menyenangkan selama menjalani Praktik Kerja Lapangan (PKL).

                Interaksi yang hangat dan komunikasi yang baik antar anggota tim menciptakan lingkungan kerja yang positif. Di sela-sela aktivitas pekerjaan, rekan kerja juga sering berbagi cerita dan bercanda dengan sewajarnya, sehingga suasana kantor terasa lebih santai tanpa mengurangi fokus dan tanggung jawab terhadap pekerjaan yang sedang dikerjakan.
            </div>

        </div>

    </div>

    <div class="button-group">

        <button class="back-btn"
                onclick="window.location.href='halaman3.php'">
            ← KEMBALI
        </button>

        <button class="next-btn"
                onclick="window.location.href='halaman5.php'">
            SELANJUTNYA →
        </button>

    </div>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tugas Yang Saya Kerjakan</title>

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
}

.subtitle{
    text-align:center;
    font-size:32px;
    font-weight:bold;
    margin-top:10px;
}

.spacer{
    height:80px;
}

.task-title{
    font-size:32px;
    font-weight:bold;
    margin-bottom:20px;
}

.task-desc{
    font-size:20px;
    line-height:1.8;
    text-align:justify;
    margin-bottom:30px;
}

/* SLIDER */
.slider-container{
    position:relative;
    width:700px;
    margin:0 auto;
    overflow:hidden;
    border-radius:15px;
}

.slider{
    display:flex;
    transition:transform 0.5s ease;
}

.slide{
    min-width:100%;
}
.slide img{
    width:70%;
    height:350px;
    object-fit:contain;
    border-radius:15px;
    display:block;
    margin:auto;
}

/* DOTS */

.dots{
    text-align:center;
    margin-top:20px;
}

.dot{
    display:inline-block;
    width:14px;
    height:14px;
    margin:0 5px;
    border-radius:50%;
    background:#cfcfcf;
    cursor:pointer;
}

.dot.active{
    background:#0d6efd;
}

/* BUTTON */

.button-group{
    margin-top:50px;
    display:flex;
    justify-content:space-between;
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
        TUGAS YANG SAYA KERJAKAN DI
    </div>

    <div class="subtitle">
        PT. STUDIO KAMI MANDIRI
    </div>

    <div class="spacer"></div>

    <div class="task-title">
        1. Belajar Python
    </div>

    <div class="task-desc">
        Tugas ini merupakan tugas pertama yang diberikan kepada saya dan teman-teman selama melaksanakan Praktik Kerja Lapangan di PT. Studio Kami Mandiri. Pada tugas ini kami diminta untuk mempelajari bahasa pemrograman Python menggunakan aplikasi Visual Studio Code. Melalui kegiatan tersebut, kami belajar mengenai dasar-dasar pemrograman, memahami struktur penulisan kode, serta melatih kemampuan dalam menyelesaikan berbagai permasalahan menggunakan logika pemrograman. Tugas ini menjadi fondasi awal yang sangat penting sebelum mempelajari teknologi dan proyek yang lebih kompleks.
    </div>

    <div class="slider-container">

        <div class="slider" id="slider">

            <div class="slide">
                <img src="images/python.png" alt="Python 1">
            </div>

            <div class="slide">
                <img src="images/python2.png" alt="Python 2">
            </div>

            <div class="slide">
                <img src="images/python3.png" alt="Python 3">
            </div>

        </div>

    </div>

    
    <div class="dots" id="dots1">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>

    </div>

    <div class="spacer"></div>

<div class="task-title">
    2. Belajar Membuat Website Top Up
</div>

<div class="task-desc">
    Tugas ini merupakan inisiatif pribadi yang saya kerjakan selama menjalani Praktik Kerja Lapangan. Website top up dibuat sebagai sarana untuk mengembangkan kemampuan dalam bidang pengembangan website, khususnya dalam perancangan tampilan, penyusunan struktur halaman, serta penerapan fitur yang umum digunakan pada layanan digital. Melalui proyek ini, saya dapat menerapkan pengetahuan yang telah dipelajari sekaligus melatih kemampuan pemecahan masalah dalam proses pengembangan website.
</div>

<div class="slider-container">

    <div class="slider" id="slider2">

        <div class="slide">
            <img src="images/topup.png" alt="Top Up 1">
        </div>

        <div class="slide">
            <img src="images/topup2.png" alt="Top Up 2">
        </div>

        <div class="slide">
            <img src="images/topup3.png" alt="Top Up 3">
        </div>

    </div>

</div>

<div class="dots" id="dots2">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div><div class="spacer"></div>

<div class="spacer"></div>

<div class="task-title">
    3. Membuat Artikel Blog Berbasis AEO (Answer Engine Optimization)
</div>

<div class="task-desc">
    Tugas ini merupakan tugas kedua yang diberikan kepada kami selama melaksanakan Praktik Kerja Lapangan di PT. Studio Kami Mandiri. Pada tugas ini kami ditugaskan untuk membuat artikel blog berbasis AEO (<i>Answer Engine Optimization</i>). Materi artikel diperoleh dari konten yang dipublikasikan melalui media sosial perusahaan, seperti akun Instagram Balikami dan Balikami.official. Melalui kegiatan ini, kami belajar menyusun artikel yang informatif, mudah dipahami, serta mampu menjawab kebutuhan informasi pembaca secara efektif.
</div>

<div class="slider-container">
    <div class="slider" id="slider3">

        <div class="slide">
            <img src="images/blog.png" alt="Blog 1">
        </div>

        <div class="slide">
            <img src="images/blog2.png" alt="Blog 2">
        </div>

        <div class="slide">
            <img src="images/blog3.png" alt="Blog 3">
        </div>

    </div>
</div>

<div class="dots" id="dots3">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>

<div class="spacer"></div>

<div class="task-title">
    4. Membuat Desain Untuk Promosi Website
</div>

<div class="task-desc">
    Tugas ini merupakan tugas ketiga yang diberikan kepada kami selama menjalani Praktik Kerja Lapangan. Kami ditugaskan untuk membuat berbagai desain promosi yang digunakan untuk memperkenalkan dan memasarkan layanan pada website Telemedia Creator. Dalam proses pengerjaannya, kami belajar mengenai tata letak desain, pemilihan warna, penyusunan informasi visual, serta cara membuat materi promosi yang menarik dan mudah dipahami oleh calon pengguna.
</div>

<div class="slider-container">
    <div class="slider" id="slider4">

        <div class="slide">
            <img src="images/1.png" alt="Desain 1">
        </div>

        <div class="slide">
            <img src="images/2.png" alt="Desain 2">
        </div>

        <div class="slide">
            <img src="images/3.png" alt="Desain 3">
        </div>

        <div class="slide">
            <img src="images/4.png" alt="Desain 4">
        </div>

    </div>
</div>

<div class="dots" id="dots4">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>


    <div class="button-group">

        <button class="back-btn"
                onclick="window.location.href='halaman6.php'">
            ← KEMBALI
        </button>

        <button class="next-btn"
                onclick="window.location.href='halaman8.php'">
            SELANJUTNYA →
        </button>

    </div>

</div>

<script>

function createSlider(sliderId,dotsId,totalSlides){

    const slider = document.getElementById(sliderId);

    if(!slider) return;

    const dots =
        document.querySelectorAll(
            "#" + dotsId + " .dot"
        );

    let currentIndex = 0;

    function updateSlider(){

        slider.style.transform =
            `translateX(-${currentIndex * 100}%)`;

        dots.forEach(dot =>
            dot.classList.remove("active")
        );

        if(dots[currentIndex]){
            dots[currentIndex].classList.add("active");
        }
    }

    setInterval(()=>{

        currentIndex++;

        if(currentIndex >= totalSlides){
            currentIndex = 0;
        }

        updateSlider();

    },3000);

    dots.forEach((dot,index)=>{

        dot.addEventListener("click",()=>{

            currentIndex = index;
            updateSlider();

        });

    });

}

createSlider("slider","dots1",3);
createSlider("slider2","dots2",3);
createSlider("slider3","dots3",3);
createSlider("slider4","dots4",4);
</script>



</script>

</body>
</html>
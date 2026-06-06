<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chapter 1</title>

<style>
body{
    margin:0;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f5f7fa;
    color:#333;
}

/* CONTAINER */

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
    padding:40px;
    background:#ffffff;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,0.08);
    animation:fadeIn 0.6s ease;
}

/* JUDUL */

.title{
    text-align:center;
    font-size:48px;
    font-weight:bold;
    color:#0d3b66;
    margin-bottom:10px;
}

.title::after{
    content:'';
    display:block;
    width:120px;
    height:4px;
    background:#0d6efd;
    margin:15px auto;
    border-radius:10px;
}

.subtitle{
    text-align:center;
    font-size:32px;
    font-weight:bold;
    color:#555;
    margin-bottom:25px;
}

/* CHAPTER */

.chapter{
    text-align:center;
    font-size:60px;
    font-weight:bold;
    color:#0d3b66;
}

.chapter-subtitle{
    text-align:center;
    font-size:40px;
    font-weight:bold;
    color:#444;
    margin-top:15px;
}

/* SPACER */

.spacer{
    height:60px;
}

/* INFORMASI */

.company-info{
    width:80%;
    margin:25px auto;
    text-align:left;
    font-size:20px;
}

.company-info table{
    width:100%;
    border-collapse:collapse;
}

.company-info td{
    padding:10px;
    vertical-align:top;
}

.label{
    font-weight:bold;
    width:180px;
}

/* LOGO */

.logo,
.company-logo{
    display:block;
    margin:auto;
}

.logo{
    width:280px;
    height:auto;
}

.company-logo{
    width:120px;
    height:auto;
}

/* TUGAS */

.task-title{
    font-size:32px;
    font-weight:bold;
    color:#0d3b66;
    margin-bottom:20px;
}

.task-desc{
    background:#f8f9fc;
    border-left:5px solid #0d6efd;
    border-radius:10px;
    padding:20px;
    font-size:20px;
    line-height:1.8;
    text-align:justify;
    margin-bottom:30px;
}

/* SLIDER */

.slider-container{
    position:relative;
    width:750px;
    margin:0 auto;
    overflow:hidden;
    border-radius:15px;
    background:#fff;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    padding:15px;
}

.slider{
    display:flex;
    width:100%;
    transition:transform 0.5s ease;
}

.slide{
    min-width:100%;
    flex-shrink:0;
}

.slide img{
    width:80%;
    height:350px;
    object-fit:contain;
    display:block;
    margin:auto;
}

/* DOTS */

.dots{
    text-align:center;
    margin-top:15px;
    margin-bottom:25px;
}

.dot{
    display:inline-block;
    width:14px;
    height:14px;
    margin:0 5px;
    border-radius:50%;
    background:#d0d0d0;
    cursor:pointer;
    transition:0.3s;
}

.dot.active{
    background:#0d6efd;
    transform:scale(1.2);
}

/* TOMBOL */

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
    border-radius:10px;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 3px 10px rgba(13,110,253,0.25);
}

.back-btn:hover,
.next-btn:hover{
    background:#0b5ed7;
    transform:translateY(-2px);
}

/* LINK */

a{
    color:#0d6efd;
    text-decoration:none;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}

/* ANIMASI */

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(15px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVE */

@media(max-width:768px){

    .container{
        width:95%;
        padding:20px;
    }

    .title{
        font-size:36px;
    }

    .subtitle{
        font-size:24px;
    }

    .task-title{
        font-size:26px;
    }

    .task-desc{
        font-size:18px;
    }

    .slider-container{
        width:100%;
    }

    .slide img{
        width:100%;
        height:250px;
    }

    .button-group{
        flex-direction:column;
        gap:15px;
    }
}

.back-btn,
.next-btn{
    padding:14px 40px;
    font-size:20px;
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

```
<div class="chapter">
    CHAPTER 1
</div>

<div class="subtitle">
    TENTANG INDUSTRI
</div>

<div class="button-group">

    <button class="back-btn"
            onclick="window.location.href='presentasi_Arik.php'">
        ← KEMBALI
    </button>

    <button class="next-btn"
            onclick="window.location.href='halaman3.php'">
        SELANJUTNYA →
    </button>

</div>
```

</div>

</body>
</html>

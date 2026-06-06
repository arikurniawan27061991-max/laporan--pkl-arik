<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chapter 2</title>

<style>

body{
    margin:0;
    padding:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
    background:#ffffff;
}

.container{
    text-align:center;
}

.chapter{
    font-size:60px;
    font-weight:bold;
    margin-bottom:20px;
}

.subtitle{
    font-size:36px;
    font-weight:bold;
}

.button-group{
    position:absolute;
    bottom:40px;
    left:0;
    right:0;
    width:90%;
    margin:auto;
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

    <div class="chapter">
        CHAPTER 2
    </div>

    <div class="subtitle">
        PENGALAMAN PRAKTIK KERJA LAPANGAN
    </div>

</div>

<div class="button-group">

    <button class="back-btn"
            onclick="window.location.href='halaman4.php'">
        ← KEMBALI
    </button>

    <button class="next-btn"
            onclick="window.location.href='halaman6.php'">
        SELANJUTNYA →
    </button>

</div>

</body>
</html>
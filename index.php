<?php
// Database холболт
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "shagai_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedback (name, message) VALUES ('$name', '$message')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Санал хүсэлт амжилттай илгээгдлээ!');</script>";
    } else {
        echo "<script>alert('Алдаа гарлаа!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Шагайн харваа танилцуулга</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
        }
        header {
            background: url("https://cdn.ikon.mn/news/2019/7/11/fcc84a_67342988_10210737347701003_8391289196211767296_n_x974.jpg") no-repeat center/cover;
            color: black;
            text-align: center;
            padding: 6rem 1rem;
        }
        header h1, header p {
            text-shadow: none;
        }
        .card img {
            object-fit: cover;
            height: 250px;
        }
        footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 1rem;
        }
    </style>
</head>
<body>

<header style="display:flex; align-items:center; padding:20px; background-color:#f8f9fa;">
    <img src="logo.jpg" alt="Шагайн харваа логo" style="height:80px; width:auto; margin-right:20px;">
    <div>
        <h1 style="margin:0;">Шагайн харваа</h1>
        <p style="margin:0;">Монголын уламжлалт наадгай</p>
    </div>
</header>




<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">Шагайн харваа</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" >
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#about">Танилцуулга</a></li>
        <li class="nav-item"><a class="nav-link" href="#tool">Хэрэгсэл</a></li>
        <li class="nav-item"><a class="nav-link" href="#rules">Дүрэм</a></li>
        <li class="nav-item"><a class="nav-link" href="#goal">Зорилго</a></li>
        <li class="nav-item"><a class="nav-link" href="#feedback">Санал хүсэлт</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">

  <!-- About -->
  <section id="about" class="mb-5">
    <h2 class="mb-3 text-success">Танилцуулга</h2>
    <div class="row g-3">
      <div class="col-md-3">
        <img src="Zurag.jpg" class="img-fluid rounded" alt="Шагайн харваа">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <p>
          Малыг гаршуулж эхэлсэн цагаас шагайн наадгайн үүсэл эхэлсэн гэж үздэг. Түүхийн хуудсыг сөхөн үзвэл Мөнх хаан дайны бус цагт цэргүүдийнхээ сум тавих эрхий хурууны эрчийг хариулахгүй байлгах, нарийн мэдрэмж, тэсвэр хатуужил олгох, эр зориг, цэгцтэй ур чадварыг бий болгох үүднээс шагайн харваагаар наадуулж байсан гэдэг. Монголчууд шагайгаар бөгцөг харвах, морь уралдуулах, алаг мэлхий өрөх, дөрвөн бэрх, цагаан тэмээ цохих зэрэг олон төрлийн тоглоом тоглодог бөгөөд эдгээр нь уламжлагдан өнөөг хүрэхдээ “Шагайн харваа” хэмээх спорт болтлоо хөгжөөд байна.
        </p>
      </div>
    </div>
  </section>

  <!-- Tools -->
  <section id="tool" class="mb-5">
    <h2 class="mb-3 text-success">Хэрэгсэл</h2>
    <div class="row g-3">
      <div class="col-md-3">
        <img src="heregsel.jpg" class="img-fluid rounded" alt="Хэрэгсэл">
      </div>
      <div class="col-md-6">
        <ul>
          <li>Хашлага...</li>
          <li>Сум...</li>
          <li>Хурууны боолт...</li>
          <li>Зурхай...</li>
          <li>Хасаа /шагай/... </li>
          <li>Тохой...</li>
          <li>Сандал /тулгуур/... </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Rules -->
  <section id="rules" class="mb-5">
    <h2 class="mb-3 text-success">Дүрэм</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <img src="durem.jpg" class="img-fluid rounded" alt="Дүрэм">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <ul>
          <li>Хоёр багийн аль түрүүлж 15 хасаагаа барсан нь давуу талтай</li>
          <li>Монгол үндэсний дээл хувцастайгаа оролцох</li>
          <li>Пүүз, ботинк, жмнсэн өмд өмсөхийг хориглоно</li>
          <li>Согтууруулах ундаа хэрэглэсэн харваачийг багаар нь хасах</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Goal -->
  <section id="goal" class="mb-5">
    <h2 class="mb-3 text-success">Зорилго</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <img src="zorilgo.jpg" class="img-fluid rounded" alt="Зорилго">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <p>
          Шагайн харваа нь Монголын ард түмний үндэсний уламжлалт спортын нэгэн төрөл бөгөөд харваачдад болон залуу үеийнхэнд бие бялдар, гоо сайхны хүмүүжил олгох, эрүүл мэнд, сэтгэл зүйн хатуужлыг бэхжүүлэх, хамт олонч байх, ахмад үеэ хүндэтгэх уламжлалт ёс, жаягийг өвлүүлэх үндсэн зорилготой. Юнескогийн соёлын биет бус өв хүн төрөлхтний төлөөллийн жагсаалтад бүртгэгдсэн. 
        </p>
      </div>
    </div>
  </section>

  <!-- Feedback Form -->
  <section id="feedback" class="mb-5">
    <h2 class="mb-3 text-success">Санал хүсэлт</h2>
    <div class="card p-4">
      <form method="POST" action="">
        <div class="mb-3">
          <input type="text" name="name" class="form-control" placeholder="Таны нэр, цол" required>
        </div>
        <div class="mb-3">
          <textarea name="message" class="form-control" placeholder="Санал хүсэлт" rows="4" required></textarea>
        </div>
        <button type="submit" name="send" class="btn btn-success">Илгээх</button>
      </form>
    </div>
  </section>

</div>

<footer>
    <p>© 2025 Хийсэн-С.Дэлгэрмөрөн МТ-2


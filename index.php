<?php
require 'ayarlar.php';
require 'fonksiyonlar.php';
adminLogin();
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>| wattpad |</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<link rel="shortcut icon" href="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjswtvxR0liZvu8HlOQm83jeqAPZCBLxMnsrW18oz413OKWdEUhVqo_M509WiImgZ3rJvaIRvbXVGgaLUw_n3PIXNHJa6QYKayGCSM5QAhmRIXRmCxYzmK4X4D6DED_8V9yxyDJdjvuQFyH1PZM_07Y3KYCUS0Z3NGlzySxKU577J3KNwXFXAabuYqg/s1600/favicon.ico" />
<style>

</style>
</head>
<body>
<div class="container" style="max-width:500px;padding:10px;">
<div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingBir">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseBir" aria-expanded="false" aria-controls="flush-collapseBir">
        # HESAP OLUŞTURMA #
      </button>
    </h2>
    <div id="flush-collapseBir" class="accordion-collapse collapse" aria-labelledby="flush-headingBir" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <!-- hesap oluşturma -->
        <div class="row">
          <div class="col-6"><div class="p-3 mb-2 bg-success text-white" id="hesapOlusturSuccess">0</div></div>
          <div class="col-6"><div class="p-3 mb-2 bg-danger text-white" id="hesapOlusturError">0</div></div>
        </div>
        <div class="d-grid gap-2"><button class="btn btn-primary" type="button" id="hesapOlusturTamOtomatik">BAŞLAT</button></div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingIki">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseIki" aria-expanded="false" aria-controls="flush-collapseIki">
        # TAKİP ETME #
      </button>
    </h2>
    <div id="flush-collapseIki" class="accordion-collapse collapse" aria-labelledby="flush-headingIki" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <!-- takip etme -->
        <div class="row">
          <div class="col-6"><div class="p-3 mb-2 bg-success text-white" id="takipEtmeSuccess">0</div></div>
          <div class="col-6"><div class="p-3 mb-2 bg-danger text-white" id="takipEtmeError">0</div></div>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="takipEtmeFrienUserName" min="1" placeholder="Takip edilecek kullanıcı adı">
          <label for="takipEtmeFrienUserName">Takip edilecek kullanıcı adı</label>
        </div>
        <div class="form-floating mb-3">
          <input type="number" class="form-control" id="takipEtmeLimit" min="0" value="0" placeholder="Takip etme limiti">
          <label for="takipEtmeLimit">Takip etme limiti</label>
        </div>
        <div class="d-grid gap-2">
          <button class="btn btn-primary" type="button" id="takipEtmeTamOtomatik">BAŞLAT</button>
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingUc">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseUc" aria-expanded="false" aria-controls="flush-collapseUc">
        # OY VERME #
      </button>
    </h2>
    <div id="flush-collapseUc" class="accordion-collapse collapse" aria-labelledby="flush-headingUc" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <!-- oy verme -->
        <div class="row">
          <div class="col-6"><div class="p-3 mb-2 bg-success text-white" id="oyVermeSuccess">0</div></div>
          <div class="col-6"><div class="p-3 mb-2 bg-danger text-white" id="oyVermeError">0</div></div>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="oyVerilecekId" min="1" placeholder="Oy verilecek id numarası">
          <label for="oyVerilecekId">Oy verilecek id numarası</label>
        </div>
        <div class="form-floating mb-3">
          <input type="number" class="form-control" id="oyVermeLimit" min="0" value="0" placeholder="Oy verme limiti">
          <label for="oyVermeLimit">Oy verme limiti</label>
        </div>
        <div class="d-grid gap-2">
          <button class="btn btn-primary" type="button" id="oyVermeTamOtomatik">BAŞLAT</button>
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingDort">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseDort" aria-expanded="false" aria-controls="flush-collapseDort">
        # GÖRÜNTÜLEME #
      </button>
    </h2>
    <div id="flush-collapseDort" class="accordion-collapse collapse" aria-labelledby="flush-headingDort" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <!-- görüntüleme -->
        <div class="row">
          <div class="col-6"><div class="p-3 mb-2 bg-success text-white" id="goruntulemeSuccess">0</div></div>
          <div class="col-6"><div class="p-3 mb-2 bg-danger text-white" id="goruntulemeError">0</div></div>
        </div>
        <div class="form-floating mb-3">
          <input type="number" class="form-control" id="goruntulemeId" min="1" placeholder="Görüntülenecek id numarası">
          <label for="goruntulemeId">Görüntülenecek id numarası</label>
        </div>
        <div class="form-floating mb-3">
          <input type="number" class="form-control" id="goruntulemeLimit" min="0" value="0" placeholder="Görüntüleme limiti">
          <label for="goruntulemeLimit">Görüntüleme limiti</label>
        </div>
        <label for="goruntulemeHiz" class="form-label">Görüntüleme hızı: ( <span class="text-success" id="goruntulemeHizGoster">3</span> ) milisaniye</label>
        <input type="range" class="form-range mb-3" min="1" max="3000" step="1" id="goruntulemeHiz" value="3">
        <div class="d-grid gap-2">
          <button class="btn btn-primary" type="button" id="goruntulemeTamOtomatik">BAŞLAT</button>
        </div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingBes">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseBes" aria-expanded="false" aria-controls="flush-collapseBes">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-heart-fill" viewBox="0 0 16 16">
          <path d="M4 1c2.21 0 4 1.755 4 3.92C8 2.755 9.79 1 12 1s4 1.755 4 3.92c0 3.263-3.234 4.414-7.608 9.608a.513.513 0 0 1-.784 0C3.234 9.334 0 8.183 0 4.92 0 2.755 1.79 1 4 1z"/>
        </svg>
        &nbsp; SEN GÜL DİYE &nbsp;
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-heart-fill" viewBox="0 0 16 16">
          <path d="M4 1c2.21 0 4 1.755 4 3.92C8 2.755 9.79 1 12 1s4 1.755 4 3.92c0 3.263-3.234 4.414-7.608 9.608a.513.513 0 0 1-.784 0C3.234 9.334 0 8.183 0 4.92 0 2.755 1.79 1 4 1z"/>
        </svg>
      </button>
    </h2>
    <div id="flush-collapseBes" class="accordion-collapse collapse" aria-labelledby="flush-headingBes" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <div class="shadow-lg p-3 mb-5 bg-body-tertiary rounded"><img src="http://ilmelistan.com/wattyss/biz.jpg" class="img-fluid" alt="SEN GÜL DİYE"></div>
      </div>
    </div>
  </div>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="js/momentum.js"></script>
<script src="js/app.js"></script>
</body>
</html>
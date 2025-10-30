<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
// use app\assets\CustomAsset;

// CustomAsset::register($this);
AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="<?= Yii::getAlias('@web') ?>/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

    <header id="header" class="header d-flex align-items-center fixed-top">
  <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

    <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
      <!-- <img src="assets/img/logo.webp" alt=""> -->
      <h1 class="sitename">Strategy</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active">Bosh sahifa</a></li>
        <li><a href="#about">Biz haqimizda</a></li>
        <li><a href="#services">Xizmatlar</a></li>
        <li><a href="#portfolio">Loyihalar</a></li>
        <li><a href="#team">Jamoa</a></li>
        <li class="dropdown"><a href="#"><span>Bo‘limlar</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="#">Bo‘lim 1</a></li>
            <li class="dropdown"><a href="#"><span>Ichki bo‘lim</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="#">Ichki bo‘lim 1</a></li>
                <li><a href="#">Ichki bo‘lim 2</a></li>
                <li><a href="#">Ichki bo‘lim 3</a></li>
                <li><a href="#">Ichki bo‘lim 4</a></li>
                <li><a href="#">Ichki bo‘lim 5</a></li>
              </ul>
            </li>
            <li><a href="#">Bo‘lim 2</a></li>
            <li><a href="#">Bo‘lim 3</a></li>
            <li><a href="#">Bo‘lim 4</a></li>
          </ul>
        </li>
        <li><a href="#contact">Aloqa</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <a class="btn-getstarted" href="#about">Boshlash</a>

  </div>
</header>

<main id="main" class="flex-shrink-0" role="main">
  <?= $content ?>
</main>

<footer id="footer" class="footer mt-auto py-3 bg-light">
  <div class="container footer-top">
    <div class="row gy-4">
      <div class="col-lg-5 col-md-12 footer-about">
        <a href="index.html" class="logo d-flex align-items-center">
          <span class="sitename">Strategy</span>
        </a>
        <p>Biz mijozlarimizga zamonaviy va ishonchli yechimlarni taqdim etamiz. Sifatli xizmat – bizning ustuvor maqsadimiz.</p>
        <div class="social-links d-flex mt-4">
          <a href=""><i class="bi bi-twitter-x"></i></a>
          <a href=""><i class="bi bi-facebook"></i></a>
          <a href=""><i class="bi bi-instagram"></i></a>
          <a href=""><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-6 footer-links">
        <h4>Foydali havolalar</h4>
        <ul>
          <li><a href="#">Bosh sahifa</a></li>
          <li><a href="#">Biz haqimizda</a></li>
          <li><a href="#">Xizmatlar</a></li>
          <li><a href="#">Xizmat shartlari</a></li>
          <li><a href="#">Maxfiylik siyosati</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-6 footer-links">
        <h4>Xizmatlarimiz</h4>
        <ul>
          <li><a href="#">Veb dizayn</a></li>
          <li><a href="#">Veb dasturlash</a></li>
          <li><a href="#">Mahsulot boshqaruvi</a></li>
          <li><a href="#">Marketing</a></li>
          <li><a href="#">Grafik dizayn</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
        <h4>Biz bilan bog‘laning</h4>
        <p>Andijon viloyati</p>
        <p>O'zbekiston Respublikasi</p>
        <p class="mt-4"><strong>Telefon:</strong> <span>+998 95 858 54 24</span></p>
        <p><strong>Email:</strong> <span>imxumoyun@gmail.com</span></p>
      </div>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p>© <span>Mualliflik huquqi</span> <strong class="px-1 sitename">Strategy</strong> <span>Barcha huquqlar himoyalangan</span></p>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </div>
</footer>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>

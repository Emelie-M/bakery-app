<?php

use App\Helpers\ViewHelper;
//TODO: set the page title dynamically based on the view being rendered in the controller.
$page_title = trans('home.title');
ViewHelper::loadHeader($page_title);
?>
<!--nav class="navbar md:navbar-expand bg-1 filter">
    <div class="container-fluid">

        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDarkDrawer" aria-labelledby="navbarDarkDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDarkDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav nav-underline">
                    <li class="nav-item">
                        <button class="btn-solid theme-secondary" data-bs-toggle="menu" aria-expanded="false">
                            Events
                        </button>
                        <div class="menu">
                            <a class="menu-item" href="#">Action</a>
                            <a class="menu-item" href="#">Another action</a>
                            <a class="menu-item" href="#">Something else here</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <button class="btn-solid theme-secondary" data-bs-toggle="menu" aria-expanded="false">
                            Boutique
                        </button>
                        <div class="menu">
                            <a class="menu-item" href="#">Action</a>
                            <a class="menu-item" href="#">Another action</a>
                            <a class="menu-item" href="#">Something else here</a>
                        </div>
                    </li>
                </ul>
                <form class="d-flex ms-auto" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn-outline theme-success" type="submit">Search</button>
                </form>
            </div>
        </dialog>
    </div>
</nav-->
<!--div class="card" style="width: 18rem;">
    <div class="card-body">
        <img src="..." class="card-img" alt="...">
        <h5 class="mt-2 mb-0">Image within the body</h5>
        <p class="card-text fg-2">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
        <small class="fg-3">Last updated 3 mins ago</small>
    </div>
</div-->

<div id="carouselExampleContent" class="carousel slide">
    <div class="carousel-inner rounded-5">
        <div class="carousel-item active">
            <div class="d-flex flex-column justify-content-center bg-subtle-primary p-9 bg-1 rounded-5 slides" style="min-height: 320px;">
                <h1><?= hs(trans('home.welcome')) ?></h1>
                <p><?= hs(trans('home.description')) ?></p>
            </div>
        </div>
        <div class="carousel-item">
            <div class="d-flex flex-column justify-content-center text-center bg-subtle-success p-9 bg-2 rounded-5 slides" style="min-height: 320px;">
                <h3><?= hs(trans('home.browseTitle')) ?></h3>
                <p class="fg-emphasis-secondary mb-3"><?= hs(trans('home.browseDesc')) ?></p>
                <div><a class="btn-solid theme-success" href="<?= APP_BASE_URL ?>/products"><?= hs(trans('home.browseButton')) ?></a></div>
            </div>
        </div>
        <div class="carousel-item">
            <div class="d-flex flex-column justify-content-center text-end bg-subtle-warning p-9 bg-3 rounded-5 slides" style="min-height: 320px;">
                <h3><?= hs(trans('home.about')) ?></h3>
                <p class="fg-emphasis-secondary mb-3"><?= hs(trans('home.aboutDesc')) ?></p>
                <div><a class="btn-solid theme-inverse" href="#about"><?= hs(trans('home.aboutBtn')) ?></a></div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-center gap-2 slideBTN">
        <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselExampleContent" data-bs-slide="prev" style="--bs-carousel-control-icon-width: 1rem;">
            <span class="carousel-icon-prev" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselExampleContent" data-bs-slide="next" style="--bs-carousel-control-icon-width: 1rem;">
            <span class="carousel-icon-next" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!--Thinking about a review section ?-->
<div id="carouselMultiple" class="carousel slide" data-bs-ends="stop" style="--bs-carousel-items: 3; --bs-carousel-items-gap: 1rem;">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="mb-0"><?= hs(trans('home.review')) ?></h2>
    </div>
    <div class="carousel-inner reviewBase">
        <div class="carousel-item review active">
            <h4><?= hs(trans('home.review1')) ?></h4>
            <p><?= hs(trans('home.review1Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review2')) ?></h4>
            <p><?= hs(trans('home.review2Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review3')) ?></h4>
            <p><?= hs(trans('home.review3Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review4')) ?></h4>
            <p><?= hs(trans('home.review4Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review5')) ?></h4>
            <p><?= hs(trans('home.review5Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review6')) ?></h4>
            <p><?= hs(trans('home.review6Desc')) ?></p>
        </div>
        <div class="carousel-item review">
            <h4><?= hs(trans('home.review7')) ?></h4>
            <p><?= hs(trans('home.review7Desc')) ?></p>
        </div>
    </div>
    <div>
        <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselMultiple" data-bs-slide="prev" style="--bs-carousel-control-icon-width: 1rem;">
            <span class="carousel-icon-prev" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselMultiple" data-bs-slide="next" style="--bs-carousel-control-icon-width: 1rem;">
            <span class="carousel-icon-next" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!--About us section-->
<h2 id="about"><?= hs(trans('home.about')) ?></h2>
<p><?= hs(trans('home.aboutDesc2')) ?></p>
<?php

ViewHelper::loadJsScripts();
ViewHelper::loadFooter();
?>
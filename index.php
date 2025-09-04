<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>DKIN PICTURE vous dit bienvenu</title>
</head>

<body>
    <?php
    include('header.php');
    ?>
    <main>
        <div class="container p-0">
            <div class="row">
                <div class="col-12">
                    <div id="carouselId" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true"
                                aria-label="First slide"></li>
                            <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                            <li data-bs-target="#carouselId" data-bs-slide-to="2" aria-label="Third slide"></li>
                        </ol>
                        <div class="carousel-inner" role="listbox" data-aos="zoom-out-down"
                            data-aos-duration="1500">
                            <div class="carousel-item active">
                                <div
                                    class="slide1 d-flex justify-content-center align-items-center text-center text-light p-4">
                                    <div>
                                        <h1 class="display-7" data-aos="fade-left" data-aos-duration="1500"><span
                                                class="fw-bold"><i>Dkin Picture243</i></span>
                                            <br>vous dit bienvenue
                                        </h1>
                                        <p>"Assurez vos événement d'une façon originale tel est notre devoir"</p>
                                        <a href="reservation.php" class="btn btn-outline-light" data-aos="fade-up"
                                            data-aos-anchor-placement="bottom-bottom" data-aos-duration="1000">Réservation</a>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div
                                    class="slide2 d-flex justify-content-center align-items-center text-center text-dark">
                                    <div>
                                        <h3 class="display-7" data-aos="fade-left" data-aos-duration="1500"><span
                                                class="fw-bold"><i>"La vie devient parfaite quand elle est
                                                    <br>accompagné avec des souvenirs inoubliable, <br>des moments qui
                                                    seront à jamais immortaliser"</i></span></h3>
                                        <a href="info.php" class="btn btn-outline-dark fw-bold" data-aos="fade-up"
                                            data-aos-anchor-placement="bottom-bottom" data-aos-duration="1000">Nos
                                            services</a>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div
                                    class="slide3 d-flex justify-content-center align-items-center text-center text-light">
                                    <div>
                                        <h3 class="display-7" data-aos="fade-left" data-aos-duration="1500"><span
                                                class="fw-bold">Dkin Picture243</span>, reservez dès maintenant</h3>
                                        <p>mariage, séance, tourisme et autres</p>
                                        <a href="contact.php" class="btn btn-outline-light" data-aos="fade-up"
                                            data-aos-anchor-placement="bottom-bottom" data-aos-duration="1000">contact</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container p-4">
            <div class="row justify-content-center align-items-center d-flex">
                <div class="col-lg-5 col-md-12 col-sm-12 m-4" data-aos="zoom-out-down" data-aos-duration="1000">
                    <img src="images/5 portrait.png" alt="portrait" height="600px" width="400px">
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 m-4 text-center" data-aos="zoom-out-left"
                    data-aos-duration="1000">
                    <img src="images/logo2 (1).jpg" alt="logo" height="150px" width="150px"><br>
                    <h5 class="fw-bold">
                        <I>
                            <b>Dkin Picture est une agence photographique <br>et vidéographique, Avec plusieurs clients
                                    déjà satisfaits.</b>
                        </I><br><br>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                    </h5>
                </div>
            </div>
        </div>

        <div class="container text-center">
            <hr>
            <h3 class="text text-dark" data-aos="fade-up-right" data-aos-duration="1000">Evénements</h3>
        </div>

        <div class="container">
            <div id="carouselExampleControls" class="carousel carousel-dark slide" data-bs-ride="carousel">
                <div class="carousel-inner p-2" data-aos="flip-left" data-aos-easing="ease-out-cubic"
                    data-aos-duration="1000">
                    <div class="carousel-item active">
                        <div class="card-wrapper container-sm d-flex justify-content-around">
                            <div class="card" style="width: 20rem;">
                                <img src="images/frida (6).jpg" class="card-img-top" style="height: 400px;"
                                    alt="babyshower">
                                <div class="card-body">
                                    <h5 class="card-title">Mariage</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card-wrapper container-sm d-flex justify-content-around">
                            <div class="card" style="width: 20rem;">
                                <img src="images/LIZAok.jpg" style="height: 400px;" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">Studio</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card-wrapper container-sm d-flex justify-content-around">
                            <div class="card" style="width: 20rem;">
                                <img src="images/zongobus.jpg" style="height: 400px;" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title">Tourisme et autres</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <div class="text-center p-4">
                <a href="galerie.php" class="btn btn-outline-dark fw-bold" data-aos="fade-up-right"
                    data-aos-duration="1000">En savoir plus +</a>
            </div>
        </div>

        <div class="container p-2 text-center">
            <hr>
            <h3 class="text text-dark">Membres</h3>
        </div>
        <div class="container">
            <div class="row justify-content-center align-items-center d-flex text-center g-2">
                <div class="col-lg-5 col-md-12 col-sm-12 card m-4" data-aos="flip-down" data-aos-duration="1000">
                    <div><img src="images/jeremie.JPG" alt="image" class="rounded-circle"
                            style="width: 190px; height:200px; padding:5px;"></div>
                    <p><b>JEREMIE SHABANI</b><br>webmasters <br><a href="https://instagram.com"><i
                                class="fab fa-instagram m-2" style="color: orangered;"></i>
                        </a><a href="https://linksharing.samsungcloud.com/imI5wY5RgjDU"><i class="fab fa-whatsapp"
                                style="color: green;"></i></a></p>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 card m-4" data-aos="flip-down" data-aos-duration="1000">
                    <div><img src="images/lenoir (2).jpg" alt="image" class="rounded-circle"
                            style="width: 190px; height:200px; padding:5px;"></div>
                    <p><b>DAN LENOIR</b><br>Photographe et vidéographe <br><a href="https://instagram.com">
                            <i class="fab fa-instagram m-2" style="color: orangered;"></i></a><a
                            href="https://linksharing.samsungcloud.com/imI5wY5RgjDU">
                            <i class="fab fa-whatsapp" style="color: green;"></i></a></p>
                </div>
            </div>
            <div class="row justify-content-center align-items-center d-flex text-center g-2">
                <div class="col-lg-5 col-md-12 col-sm-12 card m-4" data-aos="flip-down" data-aos-duration="1000">
                    <div><img src="images/mika.jpg" alt="image" class="rounded-circle"
                            style="width: 190px; height:200px; padding:5px;"></div>
                    <p><b>TONTON MIKA</b><br>Photographe et vidéographe <br><a href="https://instagram.com">
                            <i class="fab fa-instagram m-2" style="color: orangered;"></i></a><a
                            href="https://linksharing.samsungcloud.com/imI5wY5RgjDU">
                            <i class="fab fa-whatsapp" style="color: green;"></i></a></p>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 card m-4" data-aos="flip-down" data-aos-duration="1000">
                    <div><img src="images/logo2 (1).jpg" alt="image" class="rounded-circle"
                            style="width: 190px; height:200px; padding:5px;"></div>
                    <p><b>Recrutement</b><br>Photographie et vidéographie <br><a href="https://instagram.com">
                            <i class="fab fa-instagram m-2" style="color: orangered;"></i></a><a
                            href="https://linksharing.samsungcloud.com/imI5wY5RgjDU">
                            <i class="fab fa-whatsapp" style="color: green;"></i></a></p>
                </div>
            </div>
        </div>

        <div data-aos="zoom-out-up" data-aos-duration="1000"
            class="container justify-content-center align-items-center d-flex text-center text-light"
            style="background-image: url(./images/studioooo.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        height: 400px;">
            <div class="row">
                <div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1000">
                    <h4 class="fw-bold display-6">Dkin Picture assure tout vos événements
                        d'une maniére originale à un prix abordable, alors n'attendez pas reserver dés
                        maintenant pour profité de nos offres et services.</h4>
                </div>
                <div class="p-4" data-aos="fade-up" data-aos-anchor-placement="center-bottom "
                    data-aos-duration="1000">
                    <a href="reservation.php" class="btn btn-outline-light">Réservation</a>
                </div>
            </div>
        </div>
        <div class="container-fluid p-0" data-aos="fade-right" data-aos-duration="1000">
            <img src="images/Présentation1.jpg" alt="" height="100px" width="400px">
        </div>

        <div class="container-fluid">
            <div class="row justify-content-center align-items-center d-flex g-2">
                <div class="col-lg-5 col-md-12 col-sm-12 m-4">
                    <div class="justify-content-center align-items-center d-flex" data-aos="zoom-in-right"
                        data-aos-duration="1500">
                        <a href="galerie.php"> <img src="images/GIRLRZG.jpg" alt="image" class="rounded-circle"
                                style="width: 190px; height:200px; padding:5px;"></a>
                        <h3><u><b>Séance</b></u></h3>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 m-4">
                    <div class="justify-content-center align-items-center d-flex" data-aos="zoom-in-left"
                        data-aos-duration="1000">
                        <h3><u><b>Tourisme</b></u></h3>
                        <a href="galerie.php"><img src="images/zongo (5).jpg" alt="image" class="rounded-circle"
                                style="width: 190px; height:200px; padding:5px;">
                        </a>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center align-items-center d-flex g-2">
                <div class="col-lg-5 col-md-12 col-sm-12 m-4">
                    <div class="justify-content-center align-items-center d-flex" data-aos="zoom-in-right"
                        data-aos-duration="1500">
                        <a href="galerie.php"><img src="images/baby shower.jpg" alt="image" class="rounded-circle"
                                style="width: 190px; height:200px; padding:5px;"></a>
                        <h3><u><b>Baby shower</b></u></h3>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12 m-4">
                    <div class="justify-content-center align-items-center d-flex" data-aos="zoom-in-left"
                        data-aos-duration="2000">
                        <h3><u><b>Other Events</b></u></h3>
                        <a href="galerie.php"><img src="images/bague.JPG" alt="image" class="rounded-circle"
                                style="width: 190px; height:200px; padding:5px;"></a>
                    </div>
                </div>
            </div>
        </div>

        <div data-aos="zoom-out-up" data-aos-duration="1500"
            class="container justify-content-center align-items-center d-flex text-center text-light"
            style="background-image: url(./images/famille.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        height: 400px;">
            <div class="row">
                <div>
                    <hr>
                    <h4 class="fw-bold display-6" data-aos="fade-down" data-aos-easing="linear"
                        data-aos-duration="1500">
                        La photographie est l'art d'immortalisé un moment
                        qu'ont croyez perdue et de le laissé en suspend au fil des siécles.</h4>
                    <hr>
                </div>
            </div>
        </div>
        <div class="container p-4">
            <section class="">
                <div class="row">
                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="100"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/card (1).jpg" class="w-100" alt="card1" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/love (1).JPG" class="w-100" alt="love1" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/card (3).jpg" class="w-100" alt="card3" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="2000"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/zongosss.jpg" class="w-100" alt="zongosss" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="3000"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/card2.jpg" class="w-100" alt="card2" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-4 mb-4 mb-md-0">
                        <div data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="3000"
                            class="bg-image hover-overlay ripple shadow-1-strong rounded" data-ripple-color="light">
                            <img src="images/card3.jpg" class="w-100" alt="card3" />
                            <a href="#!">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2);"></div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <?php include('footer.php');  ?>
    <script src="js/bootstrap.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init();
    </script>
</body>

</html>
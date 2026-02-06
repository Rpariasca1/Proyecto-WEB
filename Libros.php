<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Institucion Privada Ciencias
    </title>
  
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;700;900&display=swap" rel="stylesheet">
 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" />
 
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
   
    <link rel="stylesheet" href="grid.css">
    <link rel="stylesheet" href="app.css">
</head>

<body>

    <!-- NAV -->
    <div class="nav-wrapper">
        <div class="container">
            <div class="nav">
                <a href="#" class="logo">
                    <i class='bx bx-movie-play bx-tada main-color'></i>Privad<span class="main-color">a</span>Ciencias
                </a>
                <ul class="nav-menu" id="nav-menu">
                    <li><a href="Libros.php">Inicio</a></li>
                    <li><a href="#terror">Categoria</a></li>
                    <li><a href="#terror">Tendencias</a></li>
                    <li><a href="Insertlibro.php">Subir Libro</a></li>
                    <li><a href="informacion.html">Información</a></li>
                    <li>
                        <a href="login.php" class="btn btn-hover">
                            <span>Ingresar</span>
                        </a>
                    </li>
                </ul>
                <!-- MOBILE MENU  -->
                <div class="hamburger-menu" id="hamburger-menu">
                    <div class="hamburger"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- END NAV -->

    <!-- HERO SECTION -->
    <div class="hero-section">
        <!-- HERO SLIDE -->
        <div class="hero-slide">
            <div class="owl-carousel carousel-nav-center" id="hero-carousel">
                <!-- SLIDE ITEM -->
                <div class="hero-slide-item">
                    <img src="https://images.ecestaticos.com/6_MLJvNK9DXAPZPYLB72pqYI4Dg=/0x0:1009x757/1200x900/filters:fill(white):format(jpg)/f.elconfidencial.com%2Foriginal%2F6e6%2Ff1f%2F263%2F6e6f1f263b1a0876977ad670daa09956.jpg" alt="">
                    <div class="overlay"></div>
                    <div class="hero-slide-item-content">
                        <div class="item-content-wraper">
                            <div class="item-content-title top-down">
                                Autobiografía
                            </div>
                            <div class="movie-infos top-down delay-2">
                            </div>
                            <div class="item-content-description top-down delay-4">
                             En este tipo de obra, el autor comparte sus experiencias, recuerdos, emociones y reflexiones, ofreciendo una mirada íntima y personal de su trayectoria desde su infancia hasta el momento presente.                            </div>
                            <div class="item-action top-down delay-6">
                                <a href="#" class="btn btn-hover">
                                    <i class="bx bxs-right-arrow"></i>
                                    <span>Leer Ahora</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END SLIDE ITEM -->
                <!-- SLIDE ITEM -->
                <div class="hero-slide-item">
                    <img src="https://i.blogs.es/de2653/it-1-/1366_521.jpg" alt="">
                    <div class="overlay"></div>
                    <div class="hero-slide-item-content">
                        <div class="item-content-wraper">
                            <div class="item-content-title top-down">
                                Terror
                            </div>
                            <div class="movie-infos top-down delay-2">
                            </div>
                            <div class="item-content-description top-down delay-4">
                            Se basa en elementos como lo desconocido, lo sobrenatural, lo macabro y lo grotesco para crear una atmósfera de tensión y suspense. 
                                                     </div>
                            <div class="item-action top-down delay-6">
                                <a href="#" class="btn btn-hover">
                                    <i class="bx bxs-right-arrow"></i>
                                    <span>Leer Ahora</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END SLIDE ITEM -->
                <!-- SLIDE ITEM -->
                <div class="hero-slide-item">
                    <img src="https://enterateonline.files.wordpress.com/2014/08/el-lado-alicia-banner.jpg" alt="">
                    <div class="overlay"></div>
                    <div class="hero-slide-item-content">
                        <div class="item-content-wraper">
                            <div class="item-content-title top-down">
                                Fantasia
                            </div>
                            <div class="movie-infos top-down delay-2">
                               
                            </div>
                            <div class="item-content-description top-down delay-4">
                            En estas historias, los límites de la realidad se desdibujan, permitiendo que la imaginación vuele libremente y que los personajes se enfrenten a desafíos extraordinarios mientras exploran mundos fantásticos llenos de misterio y maravilla.                            <div class="item-action top-down delay-6">
                                <a href="#" class="btn btn-hover">
                                    <i class="bx bxs-right-arrow"></i>
                                    <span>Leer Ahora</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END SLIDE ITEM -->
            </div>
        </div>
        <!-- END HERO SLIDE -->
        <!-- TOP MOVIES SLIDE -->
        <div class="top-movies-slide">
            <div class="owl-carousel" id="top-movies-slide">
           <!-- MOVIE ITEM -->
<div class="movie-item">
    <a href="mostrar_historia.php?titulo=La+gran+nevada&autor=AGUILAR" class="movie-item-link">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_i2539vhXOhuHydPzW06H0P8yJHTqIvi5QQ&s" alt="">
        <div class="movie-item-content">
            <div class="movie-item-title">
                La gran nevada
            </div>
            <div class="movie-infos">
                <div class="movie-info">
                    <i class="bx bxs-star"></i>
                    <span>8.7</span>
                </div>
                <div class=""></div>
                <div class="movie-info">
                    <i class="bx">A</i>
                    <span>AGUILAR</span>
                </div>
                <div class="movie-info">
                    <i class="bx">G</i>
                    <span>Suspenso</span>
                </div>
                <div class="movie-info">
                    <span>16+</span>
                </div>
            </div>
        </div>
    </a>
</div>
<!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <div class="movie-item">
                <a href="mostrar_historia.php?titulo=PARÍS+PUEDE+ESPERAR&autor=HARPERCOLLINS" class="movie-item-link">    
                    <img src="https://m.media-amazon.com/images/I/51Y8i1sSiBL.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            PARÍS PUEDE ESPERAR
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.7</span>
                            </div>
                            <div class=""></div>
                            <div class="movie-info">
                                <i class="bx">A</i>
                                <span>HARPERCOLLINS</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx">G</i>
                                <span>Romance</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <div class="movie-item">
                <a href="mostrar_historia.php?titulo=Cementerio+de+Animales&autor=Stephen King" class="movie-item-link">    
                    <img src="https://images.cdn2.buscalibre.com/fit-in/360x360/8e/22/8e22ea3b9600fff4386c108d438d2f2c.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Cementerio de Animales
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.7</span>
                            </div>
                            <div class=""></div>
                            <div class="movie-info">
                                <i class="bx">A</i>
                                <span>Stephen King</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx">G</i>
                                <span>Terror</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                    </a> 
                </div>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <div class="movie-item">
                <a href="mostrar_historia.php?titulo=Lexicografía&autor=Marco Aurelio" class="movie-item-link">
                    <img src="https://www.elvirrey.com/imagenes/9786123/978612302421.GIF" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Lexicografía
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.7</span>
                            </div>
                            <div class=""></div>
                            <div class="movie-info">
                                <i class="bx">A</i>
                                <span>Marco Aurelio</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx">G</i>
                                <span>Reflexión</span>
                            </div>
                            <div class="movie-info">
                                <span>18+</span>
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <div class="movie-item">
                <a href="mostrar_historia.php?titulo=La+ciudad+y+los+perros&autor=Mario Vargas Llosa" class="movie-item-link">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAdr9bdiDXKzJkRz943OQlHwIs6oT4Ii6bKQ&s" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            La ciudad y los perros
                        </div>
                        <div class="movie-info">
                            <i class="bx bxs-star"></i>
                            <span>9.3</span>
                        </div>
                        <div class="movie-info">
                            <i class="bx">A</i>
                            <span>Mario Vargas Llosa</span>
                        </div>
                        <div class="movie-info">
                            <i class="bx">G</i>
                            <span>Novela</span>
                        </div>
                        <div class="movie-info">
                            <span>14+</span>
                        </div>
                    </div>
                    </a>
                </div>

                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <div class="movie-item">
                    <a href="mostrar_historia.php?titulo=Bajo+la+misma+estrella&autor=John Green" class="movie-item-link">
                    <img src="https://www.penguinlibros.com/pe/1680624/bajo-la-misma-estrella.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Bajo la misma estrella
                        </div>
                        <div class="movie-info">
                            <i class="bx bxs-star"></i>
                            <span>8.9</span>
                        </div>
                        <div class="movie-info">
                            <i class="bx">A</i>
                            <span>John Green</span>
                        </div>
                        <div class="movie-info">
                            <i class="bx">G</i>
                            <span>Romance</span>
                        </div>
                        <div class="movie-info">
                            <span>12+</span>
                        </div>
                    </div>
                    </a>
                </div>
                <!-- END MOVIE ITEM -->
            </div>
        </div>
        <!-- END TOP MOVIES SLIDE -->
    </div>
    <!-- END HERO SECTION -->

    <!-- LATEST MOVIES SECTION -->
    <div class="section">
        <div class="container">
            <div class="section-header" id="terror">
                Terror
            </div>
            <div class="movies-slide carousel-nav-center owl-carousel">
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn3.buscalibre.com/fit-in/360x360/76/dc/76dc4380329a0f6f3d38ae712e5407ac.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Dracula
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>Bram Stoker </span>
                             </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn1.buscalibre.com/fit-in/360x360/d3/b6/d3b63d03adc6b07a6ad05e32aa5a1411.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Frankenstein 
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>6.7</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Mary Shelley </span>
                             </div>
                            <div class="movie-info">
                                <span>APT</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXg4awu5VLT6Wu6P8snAvAhk3y70q1n8BSDA&s" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            El Exorcista
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.7</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>  William Peter Blatty </span>
                             </div>
                            <div class="movie-info">
                                <span>18+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn3.buscalibre.com/fit-in/360x360/49/66/49661480fa1f78034b80bae7ed020841.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                             El Resplandor
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.3</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>Stephen King</span>
                             </div>
                            <div class="movie-info">
                                <span>18+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn2.buscalibre.com/fit-in/360x360/6a/40/6a40f100132512c3e4194d121b721bd6.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                             Bird Box
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>7.8</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>Josh Malerman</span>
                             </div>
                            <div class="movie-info">
                                <span>14+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn1.buscalibre.com/fit-in/360x360/0b/a9/0ba9cadc466f5329d6abf5a68d76cd1a.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Coraline
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.1</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Neil Gaiman</span>
                             </div>
                            <div class="movie-info">
                                <span>  APT </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn3.buscalibre.com/fit-in/360x360/f5/f7/f5f76824ad6de2142b65ac8c45a6bbe9.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                         El retrato de Dorian Gray
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>6.2</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Oscar Wilde </span>
                             </div>
                            <div class="movie-info">
                                <span>  16+ </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
            </div>
        </div>
    </div>
    <!-- END LATEST MOVIES SECTION -->

    <!-- LATEST SERIES SECTION -->
    <div class="section">
        <div class="container">
            <div class="section-header"id="Romance">
                Romance
            </div>
            <div class="movies-slide carousel-nav-center owl-carousel">
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn3.buscalibre.com/fit-in/360x360/58/48/5848c893515da373ab40898b29f2c344.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                        Orgullo y prejuicio 
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.2</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Jane Austen</span>
                             </div>
                            <div class="movie-info">
                                <span>  +14 </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn2.buscalibre.com/fit-in/360x360/82/25/822547e547961fe8fdc28f0064e5d549.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Cumbres Borrascosas
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.5</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Emily Brontë </span>
                             </div>
                            <div class="movie-info">
                                <span>  16+ </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn1.buscalibre.com/fit-in/360x360/ea/1d/ea1d5fa8be72cc0827fa7a826b25140c.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                              Me Before You
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.9</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> Jojo Moyes </span>
                             </div>
                            <div class="movie-info">
                                <span>  14+ </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://images.cdn3.buscalibre.com/fit-in/360x360/aa/d8/aad8db0b27a7bfcefafc4e13a66ddac6.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                              La sombra del viento
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>8.5</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>  Carlos Ruiz Zafón</span>
                             </div>
                            <div class="movie-info">
                                <span> APT </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="https://st.booknet.com/uploads/covers/220/1715148997_94.png" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                          Bajo el cielo de París
                            </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>6.7</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span>Arlette Geneve </span>
                             </div>
                            <div class="movie-info">
                                <span> +14 </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="mostrar_historia.php?titulo=Bajo+la+misma+estrella&autor=John Green" class="movie-item-link">
                    <img src="https://images.cdn1.buscalibre.com/fit-in/360x360/85/71/8571a0be08f051d5befeb4676fcf15f9.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                                50 sombras de grey
                                </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>6.7</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> E. L. James</span>
                             </div>
                            <div class="movie-info">
                                <span> +16 </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="mostrar_historia.php?titulo=Bajo+la+misma+estrella&autor=John Green" class="movie-item-link">
                    
                    <img src="https://www.penguinlibros.com/pe/1680624/bajo-la-misma-estrella.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                        Bajo la misma estrella
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.6</span>
                            </div>
                            <div class="movie-info">
                            <i class="bx">A</i>
                            <span> John Green </span>
                             </div>
                            <div class="movie-info">
                                <span> +16 </span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
            </div>
        </div>
    </div>
    <!-- END LATEST SERIES SECTION -->

    <!-- LATEST CARTOONS SECTION -->
    <div class="section">
        <div class="container">
            <div class="section-header">
                Seccion Alumnos
            </div>
            <div class="movies-slide carousel-nav-center owl-carousel">
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/demon-slayer.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Demon Slayer
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/croods.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Croods
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/dragon.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Dragonball
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/over-the-moon.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Over The Moon
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/weathering.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Weathering With You
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/your-name.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Your Name
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
                <!-- MOVIE ITEM -->
                <a href="#" class="movie-item">
                    <img src="./images/cartoons/coco.jpg" alt="">
                    <div class="movie-item-content">
                        <div class="movie-item-title">
                            Coco
                        </div>
                        <div class="movie-infos">
                            <div class="movie-info">
                                <i class="bx bxs-star"></i>
                                <span>9.5</span>
                            </div>
                            <div class="movie-info">
                                <i class="bx bxs-time"></i>
                                <span>120 mins</span>
                            </div>
                            <div class="movie-info">
                                <span>HD</span>
                            </div>
                            <div class="movie-info">
                                <span>16+</span>
                            </div>
                        </div>
                    </div>
                </a>
                <!-- END MOVIE ITEM -->
            </div>
        </div>
    </div>
    <!-- END LATEST CARTOONS SECTION -->

    <!-- SPECIAL MOVIE SECTION -->
    <div class="section">
        <div class="hero-slide-item">
            <img src="https://laestanteriadenuria.files.wordpress.com/2014/08/ciudades-de-papel-banner.jpg" alt="">
            <div class="overlay"></div>
            <div class="hero-slide-item-content">
                <div class="item-content-wraper">
                    <div class="item-content-title">
                      Ciudades de papel
                    </div>
                    <div class="movie-infos">
                        <div class="movie-info">
                    </div>
                    <div class="item-content-description">
                    Ciudades de papel es una novela que tiene que ver con el amor en todas sus formas, la amistad, el romance… y lo que significa aprender a amar a otra persona.                     </div>
                    <div class="item-action">
                        <a href="#" class="btn btn-hover">
                            <i class="bx bxs-right-arrow"></i>
                            <span>Leer Ahora</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END SPECIAL MOVIE SECTION -->



    <!-- FOOTER SECTION -->
    <footer class="section">
        <div class="container">
            <div class="row">
                <div class="col-4 col-md-6 col-sm-12">
                    <div class="content">
                        <a href="#" class="logo">
                            <i class='bx bx-movie-play bx-tada main-color'></i>Institucion<span class="main-color">Privada </span> Ciencias
                        </a>
                        <p>
                        Encontrará una gran variedad de géneros literarios en español, desde ficción hasta no ficción, pasando por clásicos, poesía, ensayos y mucho más. También tenemos una sección especial para niños y jóvenes, con libros y cuentos apropiados para su edad.
                    </p>
                        <div class="social-list">
                            <a href="#" class="social-item">
                                <i class="bx bxl-facebook"></i>
                            </a>
                            <a href="#" class="social-item">
                                <i class="bx bxl-twitter"></i>
                            </a>
                            <a href="#" class="social-item">
                                <i class="bx bxl-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-8 col-md-6 col-sm-12">
                    <div class="row">
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Institucion Privada Ciencias</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">My profile</a></li>
                                    <li><a href="#">Pricing plans</a></li>
                                    <li><a href="#">Contacts</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Browse</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">My profile</a></li>
                                    <li><a href="#">Pricing plans</a></li>
                                    <li><a href="#">Contacts</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Help</b></p>
                                <ul class="footer-menu">
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">My profile</a></li>
                                    <li><a href="#">Pricing plans</a></li>
                                    <li><a href="#">Contacts</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-3 col-md-6 col-sm-6">
                            <div class="content">
                                <p><b>Download app</b></p>
                                <ul class="footer-menu">
                                    <li>
                                        <a href="#">
                                            <img src="./images/google-play.png" alt="">
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <img src="./images/app-store.png" alt="">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- END FOOTER SECTION -->

    <!-- COPYRIGHT SECTION -->
    <div class="copyright">
        2024 <a href="https://www.youtube.com/channel/UCnNgtK4tGlWcceXVzoyTg8Q" target="_blank">
            Instituto Educativo Privado Ciencias</a>
    </div>
    <!-- COPYRIGHT  -->

   
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <!-- CAROUSEL -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous"></script>
    <!-- APP SCRIPT -->
    <script src="app.js"></script>

</body>

</html>
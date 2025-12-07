<?php
require_once 'admin/config.php';



$sql = "SELECT * FROM articles ORDER BY created_date DESC";
$result = $conn->query($sql);

$articles = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

$conn->close();

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Document</title>
    <script defer="defer" src="./js/main41eafc2a2f450832e0aa.js"></script>
    <link href="./css/main41eafc2a2f450832e0aa.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        <main class="content">
            <header class="header" data-aos="fade" data-aos-delay="1200" data-aos-duration="1000">
                <div class="container header__inner">
                    <div class="header__content"><a href="/" class="header__logo"><img src="assets/images/logo.svg"
                                alt=""></a>
                        <nav class="header__menu">
                            <ul class="nav-list">
                                <li><a class="nav-item" href="#about">О нас</a></li>
                                <li><a class="nav-item" href="#directions">Направления</a></li>
                                <li><a class="nav-item" href="#services">Услуги</a></li>
                                <li><a class="nav-item" href="#cases">Кейсы</a></li>
                                <li><a class="nav-item" href="#news">Новости</a></li>
                                <li><a class="nav-item" href="#contacts">Контакты</a></li>
                            </ul>
                        </nav><button type="button" class="toggle-menu header__toggle" data-bs-toggle="offcanvas"
                            data-bs-target="#menu" aria-controls="menu">Меню</button>
                    </div>
                    <div class="header__contacts">
                        <ul class="social">
                            <li><a class="social-item" href="#"><i class="icon-whatsapp"></i></a></li>
                            <li><a class="social-item" href="#"><i class="icon-telegram"></i></a></li>
                            <li><a class="social-item d-md-none" href="#"><i class="icon-phone"></i></a></li>
                        </ul><a href="#" class="header__phone">+7 (999) 999-99-99</a> <button type="button"
                            class="btn btn-primary-dark btn_rounded header__btn">Оставить заявку</button>
                    </div>
                </div>
            </header>
        </main>
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-4 mb-4">
                        <div class="contact">
                            <div class="footer__title">Телефон:</div><a href="#" class="f-contact">+7 (999)
                                999-99-99</a>
                        </div>
                        <div class="contact">
                            <div class="footer__title">Email:</div><a href="#" class="f-contact">support@gmail.com</a>
                        </div>
                        <div class="contact">
                            <div class="footer__title">Мессенджеры:</div>
                            <div class="contact__social">
                                <ul class="social f-social">
                                    <li><a class="social-item f-social-item" href="#"><i class="icon-telegram"></i></a>
                                    </li>
                                    <li><a class="social-item f-social-item" href="#"><i
                                                class="icon-whatsapp-filled"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2 d-none d-sm-block">
                        <h4 class="footer__title">Навигация</h4>
                        <ul class="f-menu">
                            <li><a class="f-menu-item" href="#about">О нас</a></li>
                            <li><a class="f-menu-item" href="#directions">Направления</a></li>
                            <li><a class="f-menu-item" href="#services">Услуги</a></li>
                            <li><a class="f-menu-item" href="#cases">Кейсы</a></li>
                            <li><a class="f-menu-item" href="#news">Новости</a></li>
                            <li><a class="f-menu-item" href="#contacts">Контакты</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="footer__location">
                            <div class="mb-4">
                                <h4 class="footer__title">Адрес:</h4>
                                <p>г. Москва, ул. Название д.3, офис 15</p>
                            </div><button type="button" class="btn btn-primary mb-4 f-callback">Заказать звонок</button>
                        </div>
                        <div class="f-map"><img class="img-contain" src="assets/images/map.webp" alt=""></div>
                    </div>
                </div>
                <div class="footer__bottom">
                    <p>© 2004-2025 Все права защищены.</p><a href="#">Политика конфиденциальности</a>
                </div>
            </div>
        </footer>
    </div>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="menu"><button type="button"
            class="btn-close offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close"><i
                class="icon-close"></i></button>
        <div class="offcanvas-body menu-inner">
            <div class="menu-content">
                <ul class="menu-list">
                    <li><a href="#about" class="menu-link">О нас</a></li>
                    <li><a href="#directions" class="menu-link">Направления</a></li>
                    <li><a href="#services" class="menu-link">Услуги</a></li>
                    <li><a href="#cases" class="menu-link">Кейсы</a></li>
                    <li><a href="#news" class="menu-link">Новости</a></li>
                    <li><a href="#contacts" class="menu-link">Контакты</a></li>
                </ul>
                <ul class="social menu__social">
                    <li><a class="social-item" href="#"><i class="icon-whatsapp"></i></a></li>
                    <li><a class="social-item" href="#"><i class="icon-telegram"></i></a></li>
                </ul><a href="#" class="menu__phone">+7 (999) 999-99-99</a>
            </div><button type="button" class="btn btn-primary-dark">Оставить заявку</button>
        </div>
    </div>

    <script>
        const header = document.querySelector('.header');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 0) {
                header.classList.add('fixed');
            } else {
                header.classList.remove('fixed');
            }
        });
    </script>
</body>

</html>
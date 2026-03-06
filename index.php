<?php
session_start();

if (!isset($_SESSION['role'])) {
    $_SESSION['is_admin'] = false;
} else {
    $_SESSION['is_admin'] = ($_SESSION['role'] === 'admin');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <script>
        const isAdmin = <?php echo json_encode($_SESSION['is_admin']); ?>;
    </script>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENPaper</title>
</head>

<body>

    <header>
        <div class="container">
            <div class="header-inner">

                <img class="logo" src="images/logo.png" alt="">
                <a class="site-name" href=""><span>PEN</span>Paper</a>

                <div class="catalog">
                    Каталог
                </div>

                <div class="item-list">
                    <ul>
                        <li><a href="#" data-category="paperAndPaperProducts">Папір та вироби з паперу</a></li>
                        <li><a href="#" data-category="mapsAtlasesGuides">Карти, атласи, путівники</a></li>
                        <li><a href="#" data-category="deskAccessories">Настільні приладдя</a></li>
                        <li><a href="#" data-category="pcAccessories">Аксесуари для ПК</a></li>
                        <li><a href="#" data-category="writingSupplies">Письмове приладдя</a></li>
                        <li><a href="#" data-category="lighting">Освітлення</a></li>
                        <li><a href="#" data-category="deskOrganizers">Підставки на стіл</a></li>
                        <li><a href="#" data-category="all">Всі товари</a></li>
                    </ul>
                </div>

                <div class="search">
                    <input type="text" class="search-input" placeholder="Знайти потрібний товар">
                    <button class="search-button">
                        <img src="images/search.png" alt="">
                    </button>
                </div>

                <nav>
                    <a href="login/login.php" class="nav-item">
                        <img src="images/user.png" alt="Вхід">
                        <span>Вхід</span>
                    </a>
                    <a href="#" class="nav-item">
                        <img src="images/favorite.png" alt="Обране">
                        <span>Обране</span>
                    </a>
                    <a href="#" class="nav-item">
                        <img src="images/phone.png" alt="Контакти">
                        <span>Контакти</span>
                    </a>
                    <a href="#basket" class="nav-item">
                        <img src="images/cart.png" alt="Кошик">
                        <span>Кошик</span>
                    </a>
                </nav>

            </div>
        </div>
    </header>

    <section class="main">

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <div class="admin-title" style="text-align: center; color: green;">
                <p class="main-new-title first">Ви адміністратор</p>
                <a href="logout.php" class="logout-button">Вийти з акаунту</a>
            </div>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
            <div class="user-title" style="text-align: center; color: blue;">
                <p class="main-new-title first">Ви користувач</p>
                <a href="logout.php" class="logout-button">Вийти з акаунту</a>
            </div>
        <?php endif; ?>

        <div class="slider">
            <img class="slider-img" src="images/slider-1.jpg" alt="">
            <img class="slider-img" src="images/slider-2.jpg" alt="">
            <img class="slider-img" src="images/slider-3.jpg" alt="">
            <img class="slider-img" src="images/slider-4.jpg" alt="">

            <div>
                <img style="opacity: 1; height: 20px;" class="prev controlls" src="images/slider-left.png" alt="">
            </div>
            <div>
                <img style="opacity: 1; height: 20px;" class="next controlls" src="images/slider-right.png" alt="">
            </div>
        </div>

        <div class="main-new">
            <?php if (isset($_SESSION['role'])): ?>
                <p class="main-new-title">Категорії</p>
                <div id="categories"></div>

                <div class="main-new-items"></div>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <div class="button-last">
                        <a href="add_product/add_product.php" class="second-item-button last">Додати товар</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; font-size: 20px; color: red; margin-top: 40px;">
                    <p>Увійдіть в акаунт або зареєструйтесь, щоб бачити товари</p>
                </div>
            <?php endif; ?>
        </div>


        <div id="basket">
            <div class="basket-container"></div>
        </div>

    </section>

    <footer class="footer">

        <div class="first-column">
            <p class="site-name"><span>PEN</span>Paper</p>
            <div class="footer-icons">
                <img src="images/inst-icon.png" alt="">
                <img src="images/tt-icon.png" alt="">
                <img src="images/tg-icon.png" alt="">
                <img src="images/pin-icon.png" alt="">
            </div>
        </div>

        <div class="footer-inner">
            <div class="columns">

                <div class="column">
                    <p class="topic">Покупцям</p>
                    <p>Замовлення, оплата та доставка</p>
                    <p>Повернення товару</p>
                    <p>Запитання та відповіді</p>
                </div>

                <div class="column">
                    <p class="topic">Про маркетплейс</p>
                    <p>Про PENPaper</p>
                    <p>Новини</p>
                    <p>Вакансії</p>
                </div>

                <div class="column">
                    <p class="topic">Інформація</p>
                    <p>Акції та знижки</p>
                    <p>Бонусна програма</p>
                    <p>Зворотній зв'язок</p>
                </div>

            </div>
        </div>

    </footer>

    <script src="script.js"></script>
    <script src="store.js"></script>

</body>

</html>
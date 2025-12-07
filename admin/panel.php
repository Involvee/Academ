<?php
require_once 'config.php';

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



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="panel-container">

        <aside class="sidebar">
            <h1>Admin</h1>

            <ul class="sidebar-panel-categories">
                <li class="sidebar-panel-category active">
                    <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="1"
                            d="M2.4 4.8C3.2825 4.8 4 4.0825 4 3.2C4 2.3175 3.2825 1.6 2.4 1.6C1.5175 1.6 0.8 2.3175 0.8 3.2C0.8 4.0825 1.5175 4.8 2.4 4.8ZM13.6 4.8C14.4825 4.8 15.2 4.0825 15.2 3.2C15.2 2.3175 14.4825 1.6 13.6 1.6C12.7175 1.6 12 2.3175 12 3.2C12 4.0825 12.7175 4.8 13.6 4.8ZM14.4 5.6H12.8C12.36 5.6 11.9625 5.7775 11.6725 6.065C12.68 6.6175 13.395 7.615 13.55 8.8H15.2C15.6425 8.8 16 8.4425 16 8V7.2C16 6.3175 15.2825 5.6 14.4 5.6ZM8 5.6C9.5475 5.6 10.8 4.3475 10.8 2.8C10.8 1.2525 9.5475 0 8 0C6.4525 0 5.2 1.2525 5.2 2.8C5.2 4.3475 6.4525 5.6 8 5.6ZM9.92 6.4H9.7125C9.1925 6.65 8.615 6.8 8 6.8C7.385 6.8 6.81 6.65 6.2875 6.4H6.08C4.49 6.4 3.2 7.69 3.2 9.28V10C3.2 10.6625 3.7375 11.2 4.4 11.2H11.6C12.2625 11.2 12.8 10.6625 12.8 10V9.28C12.8 7.69 11.51 6.4 9.92 6.4ZM4.3275 6.065C4.0375 5.7775 3.64 5.6 3.2 5.6H1.6C0.7175 5.6 0 6.3175 0 7.2V8C0 8.4425 0.3575 8.8 0.8 8.8H2.4475C2.605 7.615 3.32 6.6175 4.3275 6.065Z"
                            fill="#fff" />
                    </svg>
                    <span>Статьи</span>
                </li>
                <li class="sidebar-panel-category ">
                    <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="1"
                            d="M2.4 4.8C3.2825 4.8 4 4.0825 4 3.2C4 2.3175 3.2825 1.6 2.4 1.6C1.5175 1.6 0.8 2.3175 0.8 3.2C0.8 4.0825 1.5175 4.8 2.4 4.8ZM13.6 4.8C14.4825 4.8 15.2 4.0825 15.2 3.2C15.2 2.3175 14.4825 1.6 13.6 1.6C12.7175 1.6 12 2.3175 12 3.2C12 4.0825 12.7175 4.8 13.6 4.8ZM14.4 5.6H12.8C12.36 5.6 11.9625 5.7775 11.6725 6.065C12.68 6.6175 13.395 7.615 13.55 8.8H15.2C15.6425 8.8 16 8.4425 16 8V7.2C16 6.3175 15.2825 5.6 14.4 5.6ZM8 5.6C9.5475 5.6 10.8 4.3475 10.8 2.8C10.8 1.2525 9.5475 0 8 0C6.4525 0 5.2 1.2525 5.2 2.8C5.2 4.3475 6.4525 5.6 8 5.6ZM9.92 6.4H9.7125C9.1925 6.65 8.615 6.8 8 6.8C7.385 6.8 6.81 6.65 6.2875 6.4H6.08C4.49 6.4 3.2 7.69 3.2 9.28V10C3.2 10.6625 3.7375 11.2 4.4 11.2H11.6C12.2625 11.2 12.8 10.6625 12.8 10V9.28C12.8 7.69 11.51 6.4 9.92 6.4ZM4.3275 6.065C4.0375 5.7775 3.64 5.6 3.2 5.6H1.6C0.7175 5.6 0 6.3175 0 7.2V8C0 8.4425 0.3575 8.8 0.8 8.8H2.4475C2.605 7.615 3.32 6.6175 4.3275 6.065Z"
                            fill="#fff" />
                    </svg>
                    <span>что то</span>
                </li>
                <li class="sidebar-panel-category ">
                    <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="1"
                            d="M2.4 4.8C3.2825 4.8 4 4.0825 4 3.2C4 2.3175 3.2825 1.6 2.4 1.6C1.5175 1.6 0.8 2.3175 0.8 3.2C0.8 4.0825 1.5175 4.8 2.4 4.8ZM13.6 4.8C14.4825 4.8 15.2 4.0825 15.2 3.2C15.2 2.3175 14.4825 1.6 13.6 1.6C12.7175 1.6 12 2.3175 12 3.2C12 4.0825 12.7175 4.8 13.6 4.8ZM14.4 5.6H12.8C12.36 5.6 11.9625 5.7775 11.6725 6.065C12.68 6.6175 13.395 7.615 13.55 8.8H15.2C15.6425 8.8 16 8.4425 16 8V7.2C16 6.3175 15.2825 5.6 14.4 5.6ZM8 5.6C9.5475 5.6 10.8 4.3475 10.8 2.8C10.8 1.2525 9.5475 0 8 0C6.4525 0 5.2 1.2525 5.2 2.8C5.2 4.3475 6.4525 5.6 8 5.6ZM9.92 6.4H9.7125C9.1925 6.65 8.615 6.8 8 6.8C7.385 6.8 6.81 6.65 6.2875 6.4H6.08C4.49 6.4 3.2 7.69 3.2 9.28V10C3.2 10.6625 3.7375 11.2 4.4 11.2H11.6C12.2625 11.2 12.8 10.6625 12.8 10V9.28C12.8 7.69 11.51 6.4 9.92 6.4ZM4.3275 6.065C4.0375 5.7775 3.64 5.6 3.2 5.6H1.6C0.7175 5.6 0 6.3175 0 7.2V8C0 8.4425 0.3575 8.8 0.8 8.8H2.4475C2.605 7.615 3.32 6.6175 4.3275 6.065Z"
                            fill="#fff" />
                    </svg>
                    <span>то что</span>
                </li>
            </ul>
        </aside>

        <div class="panel-content">

            <header class="panel-header">
                <div class="content-container">
                    <strong class="panel-admin-name">
                        Hello, Admin 👋
                    </strong>
                </div>
            </header>

            <main>
                <div class="content-container">
                    <nav class="articles-navigation">
                        <div class="navigation-actions">
                            <!-- <div class="primary-btn filter-btn">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 10H15M2.5 5H17.5M7.5 15H12.5" stroke="#344054" stroke-width="1.67"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Фильтры</span>
                            </div> -->
                            <div class="primary-btn primary-btn--blue add-article" id="add-article-btn">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.66829 0.834961V12.5016M0.834961 6.66829H12.5016" stroke="white"
                                        stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                                <span>Добавить</span>
                            </div>
                        </div>
                        <div class="navigation-search">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M15.8334 15.8334L12.2084 12.2084M14.1667 7.50004C14.1667 11.1819 11.1819 14.1667 7.50004 14.1667C3.81814 14.1667 0.833374 11.1819 0.833374 7.50004C0.833374 3.81814 3.81814 0.833374 7.50004 0.833374C11.1819 0.833374 14.1667 3.81814 14.1667 7.50004Z"
                                    stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <input oninput="searchArticles(event)" placeholder="Поиск" type="text" id="searchArticles">
                        </div>
                    </nav>
                    <div class="articles-wrapper">
                        <div class="articles-header">
                            <span>Название</span>
                            <span onclick="sortByLanguage()">Язык
                                <svg width="11" height="11" viewBox="0 0 11 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.33329 0.666748V10.0001M5.33329 10.0001L9.99996 5.33341M5.33329 10.0001L0.666626 5.33341"
                                        stroke="#667085" stroke-width="1.33333" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span onclick="sortByCreatedDate()">Дата создания
                                <svg width="11" height="11" viewBox="0 0 11 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.33329 0.666748V10.0001M5.33329 10.0001L9.99996 5.33341M5.33329 10.0001L0.666626 5.33341"
                                        stroke="#667085" stroke-width="1.33333" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span onclick="sortByEditedDate()">Дата изменения
                                <svg width="11" height="11" viewBox="0 0 11 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5.33329 0.666748V10.0001M5.33329 10.0001L9.99996 5.33341M5.33329 10.0001L0.666626 5.33341"
                                        stroke="#667085" stroke-width="1.33333" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Редактировал</span>
                        </div>

                        <div class="articles-container">
                            <?php foreach ($articles as $article): ?>
                                <div data-name="<?= htmlspecialchars($article['art_name']); ?>"
                                    data-lang="<?= htmlspecialchars($article['art_lang']); ?>"
                                    data-created="<?= $article['created_date']; ?>"
                                    data-edited="<?= $article['edited_date']; ?>" class="article-item">
                                    <span class="article-name"><?= htmlspecialchars($article['art_name']); ?></span>
                                    <span class="article-language"><?= htmlspecialchars($article['art_lang']); ?></span>
                                    <span class="article-created"><?= $article['created_date']; ?></span>
                                    <span class="article-edited"><?= $article['edited_date']; ?></span>
                                    <span>Admin</span>

                                    <button class="delete-btn" data-id="<?= $article['id']; ?>">
                                        <svg width="17" height="19" viewBox="0 0 17 19" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M0.833252 4.16659H2.49992M2.49992 4.16659H15.8333M2.49992 4.16659V15.8333C2.49992 16.2753 2.67551 16.6992 2.98807 17.0118C3.30063 17.3243 3.72456 17.4999 4.16659 17.4999H12.4999C12.9419 17.4999 13.3659 17.3243 13.6784 17.0118C13.991 16.6992 14.1666 16.2753 14.1666 15.8333V4.16659H2.49992ZM4.99992 4.16659V2.49992C4.99992 2.05789 5.17551 1.63397 5.48807 1.32141C5.80063 1.00885 6.22456 0.833252 6.66659 0.833252H9.99992C10.4419 0.833252 10.8659 1.00885 11.1784 1.32141C11.491 1.63397 11.6666 2.05789 11.6666 2.49992V4.16659M6.66659 8.33325V13.3333M9.99992 8.33325V13.3333"
                                                stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                    <button class="edit-btn" data-id="<?= $article['id']; ?>"
                                        data-name="<?= htmlspecialchars($article['art_name']); ?>"
                                        data-lang="<?= htmlspecialchars($article['art_lang']); ?>"
                                        data-content="<?= htmlspecialchars($article['art_content']); ?>">
                                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M13.3333 1.52361C13.5521 1.30474 13.812 1.13112 14.0979 1.01267C14.3839 0.894218 14.6904 0.833252 14.9999 0.833252C15.3094 0.833252 15.6159 0.894218 15.9019 1.01267C16.1879 1.13112 16.4477 1.30474 16.6666 1.52361C16.8855 1.74248 17.0591 2.00231 17.1775 2.28828C17.296 2.57425 17.3569 2.88075 17.3569 3.19027C17.3569 3.4998 17.296 3.8063 17.1775 4.09227C17.0591 4.37824 16.8855 4.63807 16.6666 4.85694L5.41659 16.1069L0.833252 17.3569L2.08325 12.7736L13.3333 1.52361Z"
                                                stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- 
    <div class="add-article-overlay">
        <div class="add-article-container">
            <p>Добавить статью</p>
            <form action="" class="add-article-form" id="addArticle">
                <div class="form-group">
                    <label for="title">Название:</label>
                    <input type="text" id="title" name="title" placeholder="Введите название">
                </div>

                <div class="form-group">
                    <label for="language">Язык:</label>
                    <input type="text" id="language" name="language" placeholder="Введите язык">
                </div>

                <div class="form-group">
                    <label for="content">Содержимое:</label>
                    <textarea id="content" name="content" placeholder="Введите контент"></textarea>
                </div>

                <button type="submit" class="primary-btn primary-btn--blue">Добавить статью</button>
            </form>


        </div>
    </div> -->

    <div class="modal-overlay" id="modal-overlay">
        <div class="article-modal add-article-modal" data-type="add">
            <h2 class="modal-title">Добавить статью</h2>
            <form class="article-form" id="add-article">
                <div class="form-group">
                    <label for="title">Название:</label>
                    <input type="text" name="title" id="title" placeholder="Введите название">
                </div>
                <div class="form-group">
                    <label>Выберите язык:</label>

                    <div class="dropdown-menu" id="dropdown">
                        <!-- Выбранная категория. Отправляется на бэкенд -->
                        <input type="hidden" name="language" id="language" required="">

                        <!-- Визуал для выпадающего списка -->
                        <div class="dropdown" id="dropdownBtn">
                            Выберите язык
                            <span>
                                <svg width="16" height="9" viewBox="0 0 16 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.9243 1.17429L8.04929 8.04929C7.98544 8.11321 7.90961 8.16392 7.82615 8.19852C7.74269 8.23312 7.65323 8.25092 7.56288 8.25092C7.47253 8.25092 7.38307 8.23312 7.29961 8.19852C7.21615 8.16392 7.14033 8.11321 7.07648 8.04929L0.201476 1.17429C0.072473 1.04529 0 0.87032 0 0.687882C0 0.505445 0.072473 0.330479 0.201476 0.201476C0.330479 0.0724727 0.505445 0 0.687882 0C0.87032 0 1.04529 0.0724727 1.17429 0.201476L7.56288 6.59093L13.9515 0.201476C14.0154 0.1376 14.0912 0.0869309 14.1746 0.0523616C14.2581 0.0177923 14.3475 0 14.4379 0C14.5282 0 14.6177 0.0177923 14.7011 0.0523616C14.7846 0.0869309 14.8604 0.1376 14.9243 0.201476C14.9882 0.265351 15.0388 0.341183 15.0734 0.424641C15.108 0.508099 15.1258 0.597548 15.1258 0.687882C15.1258 0.778216 15.108 0.867666 15.0734 0.951124C15.0388 1.03458 14.9882 1.11041 14.9243 1.17429Z"
                                        fill="#1C1C1C"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="dropdown-list" id="dropdownContent">
                            <div>Русский</div>
                            <div>English</div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="content">Содержимое:</label>
                    <textarea id="content" name="content" placeholder="Введите контент" id="content"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-button">Добавить статью</button>
                </div>
            </form>
        </div>


        <div class="article-modal edit-article-modal" data-type="edit">
            <h2 class="modal-title">Редактировать статью</h2>
            <form class="article-form" id="edit-article">
                <div class="form-group">
                    <label for="title">Название:</label>
                    <input type="text" name="edit-title" id="edit-title" placeholder="Введите новое название">
                </div>

                <div class="form-group">
                    <label>Выберите язык:</label>

                    <div class="dropdown-menu" id="dropdown-edit">
                        <!-- Выбранная категория. Отправляется на бэкенд -->
                        <input type="hidden" name="edit-language" id="edit-language" required="">

                        <!-- Визуал для выпадающего списка -->
                        <div class="dropdown" id="dropdownBtn-edit">
                            <span class="dropdown-selected"></span>
                            Выберите язык
                            <span>
                                <svg width="16" height="9" viewBox="0 0 16 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.9243 1.17429L8.04929 8.04929C7.98544 8.11321 7.90961 8.16392 7.82615 8.19852C7.74269 8.23312 7.65323 8.25092 7.56288 8.25092C7.47253 8.25092 7.38307 8.23312 7.29961 8.19852C7.21615 8.16392 7.14033 8.11321 7.07648 8.04929L0.201476 1.17429C0.072473 1.04529 0 0.87032 0 0.687882C0 0.505445 0.072473 0.330479 0.201476 0.201476C0.330479 0.0724727 0.505445 0 0.687882 0C0.87032 0 1.04529 0.0724727 1.17429 0.201476L7.56288 6.59093L13.9515 0.201476C14.0154 0.1376 14.0912 0.0869309 14.1746 0.0523616C14.2581 0.0177923 14.3475 0 14.4379 0C14.5282 0 14.6177 0.0177923 14.7011 0.0523616C14.7846 0.0869309 14.8604 0.1376 14.9243 0.201476C14.9882 0.265351 15.0388 0.341183 15.0734 0.424641C15.108 0.508099 15.1258 0.597548 15.1258 0.687882C15.1258 0.778216 15.108 0.867666 15.0734 0.951124C15.0388 1.03458 14.9882 1.11041 14.9243 1.17429Z"
                                        fill="#1C1C1C"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="dropdown-list" id="dropdownContent-edit">
                            <div>Русский</div>
                            <div>English</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="content">Содержимое:</label>
                    <textarea name="edit-content" id="edit-content" placeholder="Введите контент"></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-button">Редактировать статью</button>
                </div>
            </form>
        </div>

        <div class="article-modal delete-article-modal" data-type="delete">
            <h2 class="modal-title">Подтвердите действие</h2>
            <div class="form-actions">
                <button class="submit-button submit-delete" id="delete-article">Удалить</button>
            </div>
        </div>
    </div>

    <script src="../js/tinymce/tinymce.min.js"></script>

    <script>
        tinymce.init({
            selector: '#content',
            plugins: 'link image media table code lists',
            menubar: true,
            branding: false,
            image_title: true,
            automatic_uploads: true,
            file_picker_types: 'image',
            images_upload_url: 'postAcceptor.php'
        });
        tinymce.init({
            selector: '#edit-content',
            plugins: 'link image media table code lists',
            menubar: true,
            branding: false,
            image_title: true,
            automatic_uploads: true,
            file_picker_types: 'image',
            images_upload_url: 'postAcceptor.php'
        });
    </script>

    <script src="script.js"></script>

</body>

</html>
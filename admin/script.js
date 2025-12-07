function initDropdown(dropdownId, btnId, hiddenInputId) {
    const dropdown = document.getElementById(dropdownId);
    const btn = document.getElementById(btnId);
    const hiddenInput = document.getElementById(hiddenInputId);
    const content = dropdown.querySelector('.dropdown-list');

    btn.addEventListener('click', () => dropdown.classList.toggle('active'));

    content.querySelectorAll('div').forEach(option => {
        option.addEventListener('click', () => {
            btn.textContent = option.textContent;
            hiddenInput.value = option.textContent;
            dropdown.classList.remove('active');
        });
    });

    document.addEventListener('click', e => {
        if (!dropdown.contains(e.target)) dropdown.classList.remove('active');
    });
}

initDropdown('dropdown', 'dropdownBtn', 'language');                // add
initDropdown('dropdown-edit', 'dropdownBtn-edit', 'edit-language'); // edit


const overlay = document.getElementById('modal-overlay');

function openModal(type) {
    overlay.classList.add('active');

    overlay.querySelectorAll('.article-modal').forEach(m => m.classList.remove('active'));

    const modal = overlay.querySelector(`.article-modal[data-type="${type}"]`);
    modal.classList.add('active');
}

function closeModal() {
    overlay.classList.remove('active');
    overlay.querySelectorAll('.article-modal').forEach(m => m.classList.remove('active'));
}

document.getElementById('add-article-btn').addEventListener('click', () => {
    openModal('add');
});

overlay.addEventListener('click', e => {
    if (e.target === overlay) closeModal();
});

document.addEventListener('keydown', e => {
    if (e.key === "Escape") closeModal();
});



async function post(url, data) {
    const response = await fetch(url, {
        method: "POST",
        body: data instanceof FormData ? data : JSON.stringify(data)
    });
    return response.json();
}


document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {

        const form = document.getElementById('edit-article');

        form.dataset.id = btn.dataset.id;
        form.querySelector('#edit-title').value = btn.dataset.name;
        form.querySelector('#edit-language').value = btn.dataset.lang;
        form.querySelector('#edit-content').value = btn.dataset.content;

        document.getElementById('dropdownBtn-edit').textContent = btn.dataset.lang;

        if (tinymce.get('edit-content')) {
            tinymce.get('edit-content').setContent(btn.dataset.content);
        }

        openModal('edit');
    });
});

// Добавбление статьи
document.getElementById('add-article').addEventListener('submit', async e => {
    e.preventDefault();

    const editor = tinymce.get('content');
    if (editor) editor.save();

    const formData = new FormData(e.target);

    const result = await post("add-article.php", formData);
    console.log(result);

    alert(result.success ? "Статья добавлена" : "Ошибка");
    closeModal();
    window.location.reload()
});

// Редактирование статьи
document.getElementById('edit-article').addEventListener('submit', async e => {
    e.preventDefault();

    const form = e.target;
    const id = form.dataset.id;

    const editor = tinymce.get('edit-content');
    if (editor) editor.save();

    const formData = new FormData(form);
    formData.append('art_id', id);

    const result = await post("edit-article.php", formData);
    console.log(result);

    alert(result.success ? "Статья обновлена" : "Ошибка");
    closeModal();
    window.location.reload()
});


// Открыть форму удаления статьи
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('.submit-delete').dataset.id = btn.dataset.id;
        openModal('delete');
    });
});

// Удаление статьи
document.querySelector('.submit-delete').addEventListener('click', async () => {
    const id = document.querySelector('.submit-delete').dataset.id;

    const result = await post("delete-article.php", { art_id: id });
    console.log(result);

    if (result.success) alert("Удалено");
    else alert("Ошибка");

    closeModal();
    window.location.reload()
});


function getFirstArticlePositions(articles) {
    const firstPositions = new Map();
    articles.forEach(article => {
        firstPositions.set(article, article.getBoundingClientRect());
    })
    return firstPositions
}
function replaceArticlesPositions(articles, firstPositions) {
    articles.forEach(article => {
        const last = article.getBoundingClientRect()
        const first = firstPositions.get(article)

        // const dx = first.left - last.left;
        const dy = first.top - last.top

        article.style.transform = `translateY(${dy}px)`
        article.style.transition = 'none'

        // article.offsetHeight
    });

    requestAnimationFrame(() => {
        articles.forEach(article => {
            article.style.transition = "transform .35s ease"
            article.style.transform = "translate(0,0)"
        });
    })
}


let langReverse = false;
function sortByLanguage() {
    const articleList = document.querySelectorAll('.article-item')
    const container = document.querySelector('.articles-container')
    const articles = Array.from(articleList)

    const firstPositions = getFirstArticlePositions(articles);

    articles.sort((a, b) => {
        if (langReverse) return b.dataset.lang.localeCompare(a.dataset.lang)
        else return a.dataset.lang.localeCompare(b.dataset.lang)
    })
    container.innerHTML = ''
    articles.forEach(article => {
        container.appendChild(article)
    })

    replaceArticlesPositions(articles, firstPositions)

    langReverse = !langReverse

}

let createdDateReverse = false;
function sortByCreatedDate() {
    const articleList = document.querySelectorAll('.article-item')
    const container = document.querySelector('.articles-container')
    const articles = Array.from(articleList)

    const firstPositions = getFirstArticlePositions(articles)

    articles.sort((a, b) => {
        if (createdDateReverse) return new Date(b.dataset.created) - new Date(a.dataset.created)
        else return new Date(a.dataset.created) - new Date(b.dataset.created)
    })

    container.innerHTML = ''
    articles.forEach(article => container.appendChild(article))

    replaceArticlesPositions(articles, firstPositions)

    createdDateReverse = !createdDateReverse;
}

let editedDateReverse = false;
function sortByEditedDate() {
    const articleList = document.querySelectorAll('.article-item')
    const container = document.querySelector('.articles-container')
    const articles = Array.from(articleList)

    const firstPositions = getFirstArticlePositions(articles)

    articles.sort((a, b) => {
        if (editedDateReverse) return new Date(b.dataset.edited) - new Date(a.dataset.edited)
        else return new Date(a.dataset.edited) - new Date(b.dataset.edited)
    })

    container.innerHTML = ''
    articles.forEach(article => container.appendChild(article))

    replaceArticlesPositions(articles, firstPositions)

    editedDateReverse = !editedDateReverse;
}


const articleList = document.querySelectorAll('.article-item')
const container = document.querySelector('.articles-container')
const originalContainerCopy = Array.from(container.children)

function searchArticles(event) {
    console.log(originalContainerCopy)
    const articles = Array.from(articleList)
    const query = event.target.value.toLowerCase()

    if (query == '') {
        container.classList.remove("empty")
        container.innerHTML = ''
        originalContainerCopy.forEach(article => container.appendChild(article))
        return
    }

    const searchedArticles = articles.filter(
        article => article.dataset.name.toLowerCase().includes(query)
    )
    if (searchedArticles.length > 0) {
        container.classList.remove("empty")
        container.innerHTML = ''
        searchedArticles.forEach(article => container.appendChild(article))
        console.log(searchedArticles)
    }
    else {
        container.classList.add("empty")
        container.innerHTML = "<strong>Ничего не найдено ;(</strong>"
    }
}

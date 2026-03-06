function productFactory(product) {
    return {
        ...product,
        price: parseFloat(product.price),
        category: product.category_code
    };
}

class Basket {
    constructor() {
        this.products = [];
    }

    add(product) {
        const timeAdded = new Date().toLocaleTimeString();
        this.products.push({ product, timeAdded });
        this.render();
    }

    render() {
        const basketContainer = document.querySelector('.basket-container');
        if (!basketContainer) return;
        basketContainer.innerHTML = '<h2>Кошик:</h2>';
        this.products.forEach(item => {
            const div = document.createElement('div');
            div.innerHTML = `${item.product.name} (Додано о ${item.timeAdded})`;
            basketContainer.appendChild(div);
        });
    }
}

class Store {
    constructor() {
        this.products = [];
        this.categories = [];
        this.basket = new Basket();
        this.isAdmin = isAdmin;
    }

    setData(data) {
        this.categories = data.categories;
        this.products = data.products.map(productFactory);
        this.renderCategories();
        this.renderProducts(this.products);
    }

    async deleteProduct(productId) {
        const confirmed = confirm('Ви дійсно хочете видалити цей товар?');
        if (!confirmed) return;

        try {
            const response = await fetch('src/delete_product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: Number(productId) }),
            });

            const result = await response.json();

            if (result.success) {
                this.products = this.products.filter(product => product.id !== Number(productId));
                this.renderProducts(this.products);
                alert('Товар видалено');
            } else {
                alert('Помилка при видаленні товару');
            }
        } catch (err) {
            console.error('Помилка мережі:', err);
            alert('Не вдалося зв\'язатися з сервером');
        }
    }

    renderProducts(productList) {
        const container = document.querySelector('.main-new-items');
        container.innerHTML = '';

        productList.forEach((product, index) => {
            const div = document.createElement('div');
            div.classList.add('main-new-item');
            div.innerHTML = `
                <img src="${product.image}" alt="${product.name}">
                <p class="second-item-title">${product.name}</p>
                <p class="second-item-amount">Залишилось: ${product.amount}</p>
                <p class="second-item-price">${product.price} грн</p>
                <button class="second-item-button" data-index="${index}">В кошик</button>
            `;
            if (this.isAdmin) {
                div.innerHTML += `
                    <button class="edit-item-button" data-id="${product.id}">Редагувати</button>
                    <button class="delete-item-button" data-id="${product.id}">Видалити</button>
                `;
            }
            container.appendChild(div);
        });

        container.querySelectorAll('.second-item-button').forEach(button => {
            button.addEventListener('click', e => {
                const index = e.target.dataset.index;
                this.addToBasket(index);
            });
        });

        if (this.isAdmin) {
            container.querySelectorAll('.edit-item-button').forEach(button => {
                button.addEventListener('click', e => {
                    const productId = e.target.dataset.id;
                    window.location.href = `edit_product/edit_product.php?id=${productId}`;
                });
            });

            container.querySelectorAll('.delete-item-button').forEach(button => {
                button.addEventListener('click', e => {
                    const productId = e.target.dataset.id;
                    this.deleteProduct(productId);
                });
            });
        }
    }

    renderCategories() {
        const categoriesContainer = document.getElementById('categories');
        if (!categoriesContainer) return;

        categoriesContainer.innerHTML = '';

        this.categories.forEach(cat => {
            const span = document.createElement('span');
            span.className = 'category';
            span.innerText = cat.category_name_ua;
            span.onclick = () => this.filterByCategory(cat.category_code);
            categoriesContainer.appendChild(span);
        });

        const all = document.createElement('span');
        all.className = 'category';
        all.innerText = 'Всі товари';
        all.onclick = () => this.renderProducts(this.products);
        categoriesContainer.appendChild(all);
    }

    filterByCategory(category) {
        const filtered = this.products.filter(p => p.category === category);
        this.renderProducts(filtered);
    }

    addToBasket(index) {
        const product = this.products[index];
        if (product.amount > 0) {
            this.basket.add(product);
            product.amount -= 1;
            this.renderProducts(this.products);
        } else {
            alert('Товару більше нема в наявності');
        }
    }

    search(query) {
        if (query.trim().length === 0) return;

        fetch('src/search.php?q=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Помилка: ' + data.error);
                    return;
                }

                const foundProducts = data.products.map(productFactory);
                this.renderProducts(foundProducts);
            })
            .catch(error => {
                console.error('Помилка пошуку:', error);
            });
    }

}

const store = new Store(isAdmin);

async function loadProducts() {
    try {
        const res = await fetch('src/get_products.php');
        const data = await res.json();
        console.log('Отримані дані:', data);
        store.setData(data);
    } catch (err) {
        console.error('Помилка завантаження товару:', err);
    }
}

loadProducts();

document.querySelector('.search-button').addEventListener('click', () => {
    const query = document.querySelector('.search-input').value;
    store.search(query);
});
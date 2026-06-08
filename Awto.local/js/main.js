/* ==================== БАЗА ДАННЫХ ТОВАРОВ ==================== */
const products = [
    {
        id: 1,
        name: "Масляный фильтр Mann W 712/75",
        article: "W712/75",
        category: "Двигатель",
        price: 450,
        image: "img/oil-filter.jpg",
        inStock: true
    },
    {
        id: 2,
        name: "Тормозные колодки Brembo P 85 045",
        article: "P85045",
        category: "Тормоза",
        price: 3200,
        image: "img/brake-pads.jpg",
        inStock: true
    },
    {
        id: 3,
        name: "Свеча зажигания NGK BKR6E",
        article: "BKR6E",
        category: "Зажигание",
        price: 280,
        image: "img/spark-plug.jpg",
        inStock: true
    },
    {
        id: 4,
        name: "Амортизатор Sachs 313 267",
        article: "313267",
        category: "Подвеска",
        price: 4500,
        image: "img/shock-absorber.jpg",
        inStock: false
    },
    {
        id: 5,
        name: "Воздушный фильтр Bosch F026400001",
        article: "F026400001",
        category: "Двигатель",
        price: 650,
        image: "img/air-filter.jpg",
        inStock: true
    },
    {
        id: 6,
        name: "Ремень ГРМ Gates 5419XS",
        article: "5419XS",
        category: "Двигатель",
        price: 2800,
        image: "img/timing-belt.jpg",
        inStock: true
    }
];

/* ==================== КОРЗИНА ПОКУПОК ==================== */

function getCart() {
    const cart = localStorage.getItem('cart');
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCounter();
}

function addToCart(productId, quantity = 1) {
    const cart = getCart();
    const product = products.find(p => p.id === productId);
    
    if (!product) {
        showNotification('Товар не найден!', 'danger');
        return;
    }
    
    if (!product.inStock) {
        showNotification('Товара нет в наличии!', 'warning');
        return;
    }
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: quantity
        });
    }
    
    saveCart(cart);
    showNotification('Товар добавлен в корзину!', 'success');
}

function removeFromCart(productId) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== productId);
    saveCart(cart);
    renderCart();
    showNotification('Товар удален из корзины', 'info');
}

function updateQuantity(productId, newQuantity) {
    const cart = getCart();
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        if (newQuantity < 1) {
            removeFromCart(productId);
        } else {
            item.quantity = parseInt(newQuantity);
            saveCart(cart);
            renderCart();
        }
    }
}

function clearCart() {
    if (confirm('Вы уверены, что хотите очистить корзину?')) {
        localStorage.removeItem('cart');
        updateCartCounter();
        renderCart();
        showNotification('Корзина очищена', 'info');
    }
}

function getCartTotal() {
    const cart = getCart();
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

function getCartItemsCount() {
    const cart = getCart();
    return cart.reduce((count, item) => count + item.quantity, 0);
}

function updateCartCounter() {
    const counter = document.querySelector('.cart-counter');
    if (counter) {
        const count = getCartItemsCount();
        counter.textContent = count;
        counter.style.display = count > 0 ? 'flex' : 'none';
    }
}

/* ==================== ДИНАМИЧЕСКИЙ ПОИСК ==================== */

function searchProducts(query) {
    const searchTerm = query.toLowerCase().trim();
    
    if (!searchTerm) {
        return products;
    }
    
    return products.filter(product => {
        return product.name.toLowerCase().includes(searchTerm) ||
               product.article.toLowerCase().includes(searchTerm) ||
               product.category.toLowerCase().includes(searchTerm);
    });
}

function renderSearchResults(results) {
    const container = document.querySelector('.search-results');
    if (!container) return;
    
    if (results.length === 0) {
        container.innerHTML = `
            <div class="alert alert-warning mt-3">
                <i class="fas fa-exclamation-triangle mr-2"></i> Товары не найдены.
            </div>
        `;
        return;
    }
    
    const html = results.map(product => `
        <div class="card mb-3 shadow-sm">
            <div class="row no-gutters">
                <div class="col-md-3">
                    <img src="${product.image}" class="card-img h-100" alt="${product.name}" 
                         style="object-fit: cover; min-height: 150px;"
                         onerror="this.src='https://via.placeholder.com/300x200?text=Нет+фото'">
                </div>
                <div class="col-md-9">
                    <div class="card-body">
                        <h5 class="card-title">${product.name}</h5>
                        <p class="card-text">
                            <small class="text-muted">Артикул: ${product.article} | Категория: ${product.category}</small><br>
                            <strong class="text-primary">${product.price} ₽</strong>
                            <span class="badge ${product.inStock ? 'badge-success' : 'badge-warning'} ml-2">
                                ${product.inStock ? 'В наличии' : 'Под заказ'}
                            </span>
                        </p>
                        <button class="btn btn-primary btn-sm" onclick="addToCart(${product.id})" 
                                ${!product.inStock ? 'disabled' : ''}>
                            <i class="fas fa-shopping-cart"></i> В корзину
                        </button>
                        <a href="product.html?id=${product.id}" class="btn btn-outline-primary btn-sm ml-2">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = html;
}

function handleSearch(event) {
    const query = event.target.value;
    const results = searchProducts(query);
    renderSearchResults(results);
}

/* ==================== ОТОБРАЖЕНИЕ КОРЗИНЫ ==================== */

function renderCart() {
    const container = document.querySelector('.cart-items');
    if (!container) return;
    
    const cart = getCart();
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h4>Корзина пуста</h4>
                <p class="text-muted">Добавьте товары из каталога</p>
                <a href="catalog.php" class="btn btn-primary">Перейти в каталог</a>
            </div>
        `;
        const cartTotal = document.querySelector('.cart-total');
        if (cartTotal) cartTotal.style.display = 'none';
        return;
    }
    
    const html = cart.map(item => `
        <div class="cart-item row align-items-center mb-3 p-3 border rounded bg-white shadow-sm">
            <div class="col-md-2">
                <img src="${item.image}" class="img-fluid rounded" alt="${item.name}"
                     style="width: 80px; height: 80px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/80x80?text=Нет+фото'">
            </div>
            <div class="col-md-4">
                <h6 class="mb-1">${item.name}</h6>
                <small class="text-muted">${item.price} ₽/шт</small>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" value="${item.quantity}" 
                       min="1" onchange="updateQuantity(${item.id}, this.value)">
            </div>
            <div class="col-md-2">
                <strong>${item.price * item.quantity} ₽</strong>
            </div>
            <div class="col-md-2 text-right">
                <button class="btn btn-danger btn-sm" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = html;
    const cartTotal = document.querySelector('.cart-total');
    if (cartTotal) cartTotal.style.display = 'block';
    
    const totalElement = document.querySelector('.cart-total-amount');
    if (totalElement) totalElement.textContent = getCartTotal();
}

/* ==================== УВЕДОМЛЕНИЯ ==================== */

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const alertClass = type === 'success' ? 'alert-success' : 
                       (type === 'danger' ? 'alert-danger' : 
                       (type === 'warning' ? 'alert-warning' : 'alert-info'));
    
    notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed shadow`;
    notification.style.cssText = 'top: 80px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

/* ==================== ЗАГРУЗКА СТРАНИЦЫ ТОВАРА ==================== */

function loadProductPage(id) {
    const product = products.find(p => p.id === id);
    if (!product) return;
    
    const title = document.querySelector('.product-title');
    const price = document.querySelector('.product-price');
    const image = document.querySelector('.product-image');
    const article = document.querySelector('.product-article');
    const stock = document.querySelector('.product-stock');
    const breadcrumb = document.querySelector('.product-breadcrumb');
    
    if (title) title.textContent = product.name;
    if (price) price.textContent = product.price + ' ₽';
    if (image) {
        image.src = product.image;
        image.alt = product.name;
        image.onerror = function() {
            this.src = 'https://via.placeholder.com/600x400?text=Нет+фото';
        };
    }
    if (article) article.textContent = product.article;
    if (stock) {
        stock.innerHTML = product.inStock 
            ? '<i class="fas fa-check-circle mr-1"></i> В наличии (15 шт.)' 
            : '<i class="fas fa-clock mr-1"></i> Под заказ';
        stock.className = `badge p-2 ${product.inStock ? 'badge-success' : 'badge-warning'}`;
    }
    if (breadcrumb) breadcrumb.textContent = product.name;
    
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.dataset.productId = product.id;
        if (!product.inStock) {
            addToCartBtn.disabled = true;
            addToCartBtn.innerHTML = '<i class="fas fa-ban mr-2"></i> Нет в наличии';
            addToCartBtn.classList.remove('btn-success');
            addToCartBtn.classList.add('btn-secondary');
        }
    }
    
    document.title = product.name + ' - AutoParts';
}

/* ==================== ИНИЦИАЛИЗАЦИЯ ==================== */

document.addEventListener('DOMContentLoaded', function() {
    updateCartCounter();
    
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', handleSearch);
    }
    
    renderCart();
    
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = parseInt(this.dataset.productId);
            addToCart(productId);
        });
    });
    
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('id');
    if (productId) {
        loadProductPage(parseInt(productId));
    }
});
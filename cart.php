<style>
  :root {
    --purple: #6a4eff;
    --purple-dark: #4b32b8;
    --gray-light: #f5f5f5;
    --gray-medium: #888888;
    --white: #ffffff;
  }

  .cart-container {
    max-width: 100%;
    margin: 140px auto;
    padding: 0 20px;
  }
  h1 {
    color: var(--purple);
    text-align: center;
    margin-bottom: 30px;
  }
  .cart-list {
    background: var(--gray-light);
    border-radius: 8px;
    padding: 20px;
  }
  .cart-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #ddd;
  }
  .cart-item:last-child {
    border-bottom: none;
  }
  .item-image {
    width: 80px;
    height: 80px;
    background: var(--purple-dark);
    border-radius: 8px;
    margin-right: 20px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    color: var(--white);
    font-weight: bold;
    font-size: 24px;
  }
  .item-details {
    flex-grow: 1;
  }
  .item-title {
    font-weight: 600;
    font-size: 18px;
    margin: 0 0 6px;
  }
  .item-price {
    color: var(--purple-dark);
    font-weight: 600;
  }
  .item-quantity {
    margin-left: 20px;
    font-weight: 600;
    color: var(--gray-medium);
  }
  .cart-summary {
    margin-top: 30px;
    text-align: right;
    font-size: 20px;
    font-weight: 700;
    color: var(--purple-dark);
  }
  .btn-checkout {
    margin-top: 20px;
    display: block;
    width: 100%;
    background-color: var(--purple);
    color: var(--white);
    border: none;
    padding: 15px 0;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn-checkout:hover {
    background-color: var(--purple-dark);
  }
  /* Мобильная адаптивность */
  @media (max-width: 500px) {
    .cart-item {
      flex-direction: column;
      align-items: flex-start;
    }
    .item-image {
      margin-bottom: 12px;
      margin-right: 0;
      width: 100%;
      height: 150px;
      font-size: 36px;
    }
    .item-quantity {
      margin-left: 0;
      margin-top: 8px;
    }
  }
</style>

<?php include 'header.php'; ?>



<body>
  <div class="cart-container">
    <h1>Ваша корзина</h1>
    <div class="cart-list">
      <div id="cart-items"></div>
    </div>

    <div class="cart-summary">
      Итого: 9 750 ₽
    </div>

    <button class="btn-checkout">Оформить заказ</button>
  </div>


<script>
// document.addEventListener('DOMContentLoaded', function() {
//     const params = new URLSearchParams(window.location.search);
//     const session_id = params.get('session_id');
//     const product_id = params.get('product_id');
//     const lang = params.get('lang');

//     if (session_id == null || product_id == null || lang == null) {
//         alert('Параметры не переданы');
//         return;
//     }

//     fetch('api/get_cart_products_and_add_products.php?session_id=' + session_id + '&product_id=' + product_id + '&lang=' + lang)
//     .then(response => response.json())
//     .then(data => {
//         if (data.error) {
//             console.error(data.error);
//             alert('Ошибка сервера: ' + data.error);
//             return;
//         }
        
//         if (data.success && data.data) {
//             const cartItems = document.getElementById('cart-items');
//             let total = 0;
//             let discount = 0;


//             data.data.forEach(product => {
//                 const itemHTML = `
//                     <div class="cart-item">
//                         <div class="item-image">
//                             <img src="${product.image || 'images/no-image.jpg'}" alt="${product.name}">
//                         </div>
//                         <div class="item-details">
//                             <h3>${product.name}</h3>
//                             <p>${product.description}</p>
//                             <div class="item-price">
//                                 <span class="price">${product.price} сум</span>
//                                 ${product.discount ? `<span class="discount">-${product.discount}%</span>` : ''}
//                             </div>
//                             <div class="quantity-controls">
//                                 <button class="quantity-btn" data-action="decrease">-</button>
//                                 <span class="quantity">1</span>
//                                 <button class="quantity-btn" data-action="increase">+</button>
//                             </div>
//                         </div>
//                         <button class="remove-item">Удалить</button>
//                     </div>
//                 `;
//                 cartItems.innerHTML += itemHTML;

//                 total += parseFloat(product.price);
//                 if (product.discount) {
//                     discount += (product.price * product.discount / 100);
//                 }
//             });

//             updateSummary(total, discount);
//         } else {
//             console.error(data.logging);
//             alert('Ошибка сервера: ' + data.error);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         alert('Ошибка при получении данных: ' + error.message);
//     });

//     // Add event listeners for quantity controls
//     document.addEventListener('click', function(e) {
//         if (e.target.classList.contains('quantity-btn')) {
//             const action = e.target.dataset.action;
//             const quantityElement = e.target.parentElement.querySelector('.quantity');
//             const currentQuantity = parseInt(quantityElement.textContent);
            
//             if (action === 'increase') {
//                 quantityElement.textContent = currentQuantity + 1;
//             } else if (action === 'decrease' && currentQuantity > 1) {
//                 quantityElement.textContent = currentQuantity - 1;
//             }

//             // Recalculate totals
//             updateCartTotals();
//         }

//         if (e.target.classList.contains('remove-item')) {
//             e.target.parentElement.remove();
//             updateCartTotals();
//         }
//     });

//     function updateSummary(total, discount) {
//         document.getElementById('total-amount').textContent = `${total} сум`;
//         document.getElementById('discount').textContent = `${discount} сум`;
//         document.getElementById('final-total').textContent = `${total - discount} сум`;
//     }

//     function updateCartTotals() {
//         const cartItems = document.querySelectorAll('.cart-item');
//         let total = 0;
//         let discount = 0;

//         cartItems.forEach(item => {
//             const price = parseFloat(item.querySelector('.price').textContent.replace(' сум', ''));
//             const quantity = parseInt(item.querySelector('.quantity').textContent);
//             const itemDiscount = item.querySelector('.discount');
            
//             total += price * quantity;
//             if (itemDiscount) {
//                 const discountPercent = parseInt(itemDiscount.textContent.replace('-', '').replace('%', ''));
//                 discount += (price * quantity * discountPercent / 100);
//             }
//         });

//         updateSummary(total, discount);
//     }
// });
</script>
<body>
<?php include 'footer.php'; ?>
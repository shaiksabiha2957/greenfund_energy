// js/cart.js - shopping cart & product data
let cart = JSON.parse(localStorage.getItem('solarCart')) || [];
const products = [
    { id: 1, name: '5kW Home Solar Kit', price: 12500, image: 'images/solar1.jpg' },
    { id: 2, name: '10kW Premium + Battery', price: 23900, image: 'images/solar2.jpg' },
    { id: 3, name: 'SolarEdge Inverter', price: 1950, image: 'images/icons/inverter.jpg' },
    { id: 4, name: 'EV Charger Level 2', price: 890, image: 'images/icons/ev.jpg' }
];
function saveCart() { localStorage.setItem('solarCart', JSON.stringify(cart)); updateCartBadges(); }
function updateCartBadges(){
    const totalItems = cart.reduce((sum,i)=>sum+i.qty,0);
    document.querySelectorAll('#cartCountBadge, #cartCountBadge2, #cartCountBadge3, #cartCountBadge4, #cartCountBadge5, #cartCountBadge6, #cartCountBadge7, #cartFloatingCount').forEach(el => { if(el) el.innerText = totalItems; });
}
function renderProducts(){
    const container = document.getElementById('productsContainer');
    if(!container) return;
    container.innerHTML = products.map(p => `<div class="product-card"><img src="${p.image}" onerror="this.src='https://placehold.co/200x150?text=Solar'" style="width:100%; border-radius:16px;"><h3>${p.name}</h3><p>$${p.price.toLocaleString()}</p><button class="btn-small add-to-cart" data-id="${p.id}">Add to Cart</button></div>`).join('');
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const id = parseInt(btn.dataset.id);
            const exist = cart.find(item => item.id === id);
            if(exist) exist.qty++;
            else cart.push({ ...products.find(p=>p.id===id), qty:1 });
            saveCart();
            alert('Added to cart!');
        });
    });
}
function renderCartSidebar(){
    const cartDiv = document.getElementById('cartItemsList');
    if(!cartDiv) return;
    if(cart.length===0) { cartDiv.innerHTML='<p>Cart empty</p>'; document.getElementById('cartTotal').innerText='0'; return; }
    cartDiv.innerHTML = cart.map(item => `<div style="display:flex; justify-content:space-between; margin-bottom:8px;"><span>${item.name} x${item.qty}</span><span>$${(item.price*item.qty).toLocaleString()}</span> <button class="remove-item" data-id="${item.id}"><i class="fas fa-trash"></i></button></div>`).join('');
    const total = cart.reduce((sum,i)=>sum+(i.price*i.qty),0);
    document.getElementById('cartTotal').innerText = total.toLocaleString();
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const id = parseInt(btn.dataset.id);
            cart = cart.filter(i => i.id !== id);
            saveCart();
            renderCartSidebar();
        });
    });
}
document.addEventListener('DOMContentLoaded', () => {
    renderProducts();
    updateCartBadges();
    const viewBtn = document.getElementById('viewCartBtn');
    const cartSidebar = document.getElementById('cartSidebar');
    const closeCart = document.getElementById('closeCart');
    if(viewBtn && cartSidebar){
        viewBtn.addEventListener('click', () => { renderCartSidebar(); cartSidebar.style.display='block'; });
        if(closeCart) closeCart.addEventListener('click', () => cartSidebar.style.display='none');
    }
    const checkout = document.getElementById('checkoutBtn');
    if(checkout) checkout.addEventListener('click',()=>{ alert('Demo checkout: Thank you! Your order would be processed.'); cart=[]; saveCart(); renderCartSidebar(); cartSidebar.style.display='none'; });
    window.loadShopProducts = renderProducts;
});
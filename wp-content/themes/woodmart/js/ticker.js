/**
 * SkinForge — ticker.js
 * Real products from WooCommerce
 */

'use strict';

(function initSkinTicker() {
    const track = document.getElementById('skinTickerTrack');
    if (!track) return;

    // Загружаем реальные товары через AJAX
    fetch('/wp-json/wc/v3/products?per_page=20&_fields=id,name,images,categories', {
        headers: {
            'X-WC-Store-API-Nonce': window.wcStoreApiNonce || ''
        }
    })
    .then(response => response.json())
    .then(products => {
        products.forEach(product => {
            const imgUrl = product.images?.[0]?.src || '/img/weapon.png';
            const rarity = getRarityFromCategories(product.categories);
            
            const card = createCard({
                name: product.name,
                rarity: rarity,
                img: imgUrl
            });
            track.appendChild(card);
        });
    })
    .catch(error => console.error('Failed to load products:', error));
    
    function getRarityFromCategories(categories) {
        // Логика определения редкости из категорий товара
        const rarityMap = {
            'knives': 'immortal',
            'gloves': 'legendary',
            'sniper': 'exceedingly',
            'rifles': 'rare'
        };
        // ... ваша логика
        return 'common';
    }
})();
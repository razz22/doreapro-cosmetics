'use strict';
window.dataLayer = window.dataLayer || [];

function ga4Reset() {
    window.dataLayer.push({ ecommerce: null });
}

function ga4Push(event, ecommerce) {
    ga4Reset();
    window.dataLayer.push(Object.assign({ event: event }, ecommerce ? { ecommerce: ecommerce } : {}));
}

function ga4PushViewItemList(listName, items) {
    if (!items || !items.length) return;
    ga4Push('view_item_list', { item_list_name: listName, items: items });
}

function ga4PushViewItem(currency, value, items) {
    ga4Push('view_item', { currency: currency, value: value, items: items });
}

function ga4PushAddToCart(currency, value, items) {
    ga4Push('add_to_cart', { currency: currency, value: value, items: items });
}

function ga4PushRemoveFromCart(currency, value, items) {
    ga4Push('remove_from_cart', { currency: currency, value: value, items: items });
}

function ga4PushBeginCheckout(currency, value, items) {
    ga4Push('begin_checkout', { currency: currency, value: value, items: items });
}

function ga4PushPurchase(transactionId, currency, value, items) {
    ga4Push('purchase', { transaction_id: transactionId, currency: currency, value: value, items: items });
}

$(document).ready(function () {
    let listItems = [];
    $('[data-ga4-item]').each(function () {
        try {
            listItems.push(JSON.parse($(this).attr('data-ga4-item')));
        } catch (e) {}
    });
    if (listItems.length) {
        ga4PushViewItemList(document.title, listItems);
    }
});

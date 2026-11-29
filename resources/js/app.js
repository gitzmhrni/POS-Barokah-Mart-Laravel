import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

Alpine.data('cart', (initial, payment, key, usePrevious) => ({
    items: initial,
    pay: payment,
    init() {
        if (!usePrevious) {
            try {
                const saved = JSON.parse(sessionStorage.getItem(key));
                if (Array.isArray(saved?.items)) {
                    this.items = saved.items;
                    this.pay = saved.pay;
                }
            } catch {
                sessionStorage.removeItem(key);
            }
        }
        const save = () => sessionStorage.setItem(key, JSON.stringify({ items: this.items, pay: this.pay }));
        this.$watch('items', save);
        this.$watch('pay', save);
        save();
    },
    add(product) {
        const item = this.items.find(row => Number(row.product_id) === product.product_id);
        if (item) {
            item.qty = Math.min(Number(item.qty) + 1, product.stock);
        } else {
            this.items.push({ ...product, qty: 1 });
        }
    },
    get total() {
        return this.items.reduce((sum, item) => sum + Number(item.qty) * Number(item.price), 0);
    },
    rupiah(value) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
    },
}));
Alpine.data('purchase', (initial) => ({
    items: initial.length ? initial : [{ product_id: '', qty: 1, cost: '' }],
    add() {
        this.items.push({ product_id: '', qty: 1, cost: '' });
    },
}));
const completed = document.querySelector('[data-clear-cart]');
if (completed) sessionStorage.removeItem(completed.dataset.clearCart);
Alpine.start();

const canvas = document.querySelector('[data-sales-chart]');
if (canvas) {
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: JSON.parse(canvas.dataset.labels),
            datasets: [{
                label: 'Omzet',
                data: JSON.parse(canvas.dataset.values),
                borderColor: '#12694f',
                backgroundColor: '#d4ede4',
                fill: true,
                tension: 0.28,
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { callback: value => 'Rp' + new Intl.NumberFormat('id-ID').format(value) } } },
        },
    });
}

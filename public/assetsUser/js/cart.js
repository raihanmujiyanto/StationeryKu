// Konversi angka ke format Rupiah (seperti di video WPU)
window.rupiah = (number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(number);
};

document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        items: [],
        total: 0,
        quantity: 0,

        // Muat data keranjang dari localStorage saat halaman dibuka
        init() {
            const saved = localStorage.getItem('stationeryku_cart');
            if (saved) {
                const data = JSON.parse(saved);
                this.items = data.items || [];
                this.total = data.total || 0;
                this.quantity = data.quantity || 0;
            }
        },

        // Simpan ke localStorage agar tidak hilang saat pindah ke /keranjang
        save() {
            localStorage.setItem('stationeryku_cart', JSON.stringify({
                items: this.items,
                total: this.total,
                quantity: this.quantity,
            }));
        },

        add(newItem) {
            const cartItem = this.items.find((item) => item.id === newItem.id);

            if (!cartItem) {
                this.items.push({ ...newItem, quantity: 1, total: newItem.harga });
                this.quantity++;
                this.total += newItem.harga;
            } else {
                this.items = this.items.map((item) => {
                    if (item.id !== newItem.id) {
                        return item;
                    }
                    item.quantity++;
                    item.total = item.harga * item.quantity;
                    this.quantity++;
                    this.total += item.harga;
                    return item;
                });
            }
            this.save();
        },

        remove(id) {
            const cartItem = this.items.find((item) => item.id === id);
            if (!cartItem) return;

            if (cartItem.quantity > 1) {
                this.items = this.items.map((item) => {
                    if (item.id !== id) {
                        return item;
                    }
                    item.quantity--;
                    item.total = item.harga * item.quantity;
                    this.quantity--;
                    this.total -= item.harga;
                    return item;
                });
            } else if (cartItem.quantity === 1) {
                this.items = this.items.filter((item) => item.id !== id);
                this.quantity--;
                this.total -= cartItem.harga;
            }
            this.save();
        },
    });
});
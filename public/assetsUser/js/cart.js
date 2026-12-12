// Fungsi untuk format angka menjadi mata uang Rupiah
window.rupiah = (number) => {
    // Gunakan Intl.NumberFormat untuk format mata uang
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(number);
};

// Fungsi untuk format angka menjadi mata uang Rupiah tanpa simbol
document.addEventListener('alpine:init', () => {
    // Membuat store untuk keranjang belanja
    Alpine.store('cart', {
        items: [],
        total: 0,
        quantity: 0,

        // Inisialisasi store dengan data dari localStorage jika ada
        init() {
            // Ambil data dari localStorage jika ada
            const saved = localStorage.getItem('stationeryku_cart');
            if (saved) {
                // Parse data dari localStorage dan set ke state store
                const data = JSON.parse(saved);
                this.items = data.items || [];
                this.total = data.total || 0;
                this.quantity = data.quantity || 0;
            }
        },

        // Fungsi untuk menyimpan data ke localStorage
        save() {
            // Simpan data ke localStorage dalam format JSON
            localStorage.setItem('stationeryku_cart', JSON.stringify({
                items: this.items,
                total: this.total,
                quantity: this.quantity,
            }));
        },

        // Fungsi untuk menambahkan item ke keranjang
        add(newItem) {
            // Cari item di keranjang berdasarkan ID
            const cartItem = this.items.find((item) => item.id === newItem.id);

            // Jika item belum ada di keranjang, tambahkan item baru dengan quantity 1 dan total harga
            if (!cartItem) {
                this.items.push({ ...newItem, quantity: 1, total: newItem.harga });
                this.quantity++;
                this.total += newItem.harga;
            // Jika item sudah ada di keranjang, tingkatkan quantity dan total harga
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
            // Simpan perubahan ke localStorage
            this.save();
        },

        // Fungsi untuk menghapus item dari keranjang
        remove(id) {
            // Cari item di keranjang berdasarkan ID
            const cartItem = this.items.find((item) => item.id === id);
            if (!cartItem) return;

            // Jika quantity item lebih dari 1, kurangi quantity dan total harga
            if (cartItem.quantity > 1) {
                // Gunakan map untuk mengupdate item yang sesuai dengan ID, kurangi quantity dan total harga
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
            // Jika quantity item sama dengan 1, hapus item dari keranjang
            } else if (cartItem.quantity === 1) {
                this.items = this.items.filter((item) => item.id !== id);
                this.quantity--;
                this.total -= cartItem.harga;
            }
            // Simpan perubahan ke localStorage
            this.save();
        },
    });
});
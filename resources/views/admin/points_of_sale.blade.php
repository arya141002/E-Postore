@extends('layouts.layout')
@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">{{ $title }}</h4>
                        <span class="badge badge-info px-3 py-2" id="todayDate"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-8 mb-2 mb-md-0">
                                    <label for="searchProduct" class="mb-1">Cari Produk / Barcode</label>
                                    <input type="text" id="searchProduct" class="form-control" placeholder="Ketik nama produk atau kode...">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="button" class="btn btn-secondary btn-block" id="btnClearSearch">Bersihkan Pencarian</button>
                                </div>
                            </div>

                            <div class="pos-product-grid" id="productGrid"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="mb-3">Keranjang Belanja</h5>
                            <div class="table-responsive flex-grow-1 pos-cart-scroll">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th width="120">Qty</th>
                                            <th width="120">Subtotal</th>
                                            <th width="40"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartTableBody">
                                        <tr id="emptyCartRow">
                                            <td colspan="4" class="text-center text-muted">Belum ada produk</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="border-top pt-3">
                                <div class="form-group mb-2">
                                    <label for="memberIdInput" class="mb-1">ID Member (No HP)</label>
                                    <div class="input-group">
                                        <input type="text" id="memberIdInput" class="form-control" placeholder="Contoh: 08123456789">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" type="button" id="btnCheckMember">Cek</button>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1" id="memberInfoText">Tanpa member</small>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="redeemPointsInput" class="mb-1">Tukar Poin</label>
                                    <input type="number" min="0" step="10" id="redeemPointsInput" class="form-control" value="0">
                                    <small class="text-muted">Setiap 10 poin = diskon Rp1.000</small>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Subtotal</span>
                                    <strong id="subtotalText">Rp 0</strong>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="discountInput" class="mb-1">Diskon (Rp)</label>
                                    <input type="number" min="0" id="discountInput" class="form-control" value="0">
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Diskon Poin</span>
                                    <strong id="pointDiscountText">Rp 0</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Bayar</span>
                                    <strong class="text-primary" id="totalText">Rp 0</strong>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="paidInput" class="mb-1">Uang Dibayar</label>
                                    <input type="number" min="0" id="paidInput" class="form-control" value="0">
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Kembalian</span>
                                    <strong id="changeText">Rp 0</strong>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="paymentMethod" class="mb-1">Metode Pembayaran</label>
                                    <select id="paymentMethod" class="form-control">
                                        <option value="cash">Cash</option>
                                        <option value="transfer">Transfer</option>
                                        <option value="qris">QRIS</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-success btn-block" id="checkoutBtn">Proses Transaksi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .pos-product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 12px;
            max-height: 560px;
            overflow: auto;
            padding-right: 4px;
        }
        .pos-product-item {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            background: #fff;
        }
        .pos-product-item:hover {
            border-color: #80bdff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-1px);
        }
        .pos-product-item.out-of-stock {
            opacity: 0.55;
            cursor: not-allowed;
            pointer-events: none;
        }
        .pos-product-name {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 6px;
            min-height: 36px;
        }
        .pos-product-price {
            color: #2563eb;
            font-weight: 700;
        }
        .qty-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .qty-btn {
            border: none;
            background: #edf2f7;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            line-height: 24px;
            text-align: center;
            cursor: pointer;
        }
        .pos-cart-scroll {
            max-height: 420px;
            overflow-y: auto;
        }
    </style>

    <script>
        const productCatalog = @json($products);

        const cart = new Map();
        const formatter = new Intl.NumberFormat('id-ID');
        let currentMember = null;

        function toRupiah(value) {
            return `Rp ${formatter.format(Math.max(0, value))}`;
        }

        function setTodayDate() {
            const now = new Date();
            const formatted = now.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
            $('#todayDate').text(formatted);
        }

        function renderProducts(keyword = '') {
            const key = keyword.trim().toLowerCase();
            const filtered = productCatalog.filter((item) => {
                return item.name.toLowerCase().includes(key)
                    || item.sku.toLowerCase().includes(key)
                    || ((item.barcode || '').toLowerCase().includes(key));
            });

            if (!filtered.length) {
                $('#productGrid').html('<div class="text-muted">Produk tidak ditemukan.</div>');
                return;
            }

            const html = filtered.map((item) => `
                <div class="pos-product-item ${Number(item.stock) < 1 ? 'out-of-stock' : ''}" data-id="${item.id}">
                    <div class="text-muted small">${item.sku}</div>
                    <div class="pos-product-name">${item.name}</div>
                    <div class="small ${Number(item.stock) < 1 ? 'text-danger' : 'text-muted'}">Stok: ${item.stock}</div>
                    <div class="pos-product-price">${toRupiah(item.price)}</div>
                </div>
            `).join('');

            $('#productGrid').html(html);
        }

        function addToCart(id) {
            const product = productCatalog.find((item) => item.id === id);
            if (!product) return;
            if (Number(product.stock) <= 0) {
                $.notify('Stok produk habis.', 'warn');
                return;
            }

            const existing = cart.get(id);
            if (existing) {
                if (existing.qty >= Number(product.stock)) {
                    $.notify('Jumlah melebihi stok tersedia.', 'warn');
                    return;
                }
                existing.qty += 1;
            } else {
                cart.set(id, { ...product, qty: 1 });
            }
            renderCart();
        }

        function changeQty(id, diff) {
            const item = cart.get(id);
            if (!item) return;
            const maxStock = Number(item.stock);
            if (diff > 0 && item.qty >= maxStock) {
                $.notify('Jumlah melebihi stok tersedia.', 'warn');
                return;
            }
            item.qty += diff;
            if (item.qty <= 0) {
                cart.delete(id);
            }
            renderCart();
        }

        function removeItem(id) {
            cart.delete(id);
            renderCart();
        }

        function calcTotal() {
            let subtotal = 0;
            cart.forEach((item) => {
                subtotal += item.price * item.qty;
            });

            const manualDiscount = Number($('#discountInput').val() || 0);
            let redeemPoints = Number($('#redeemPointsInput').val() || 0);

            if (!currentMember) {
                redeemPoints = 0;
            }

            if (redeemPoints < 0) {
                redeemPoints = 0;
            }

            redeemPoints = Math.floor(redeemPoints / 10) * 10;
            const maxByBalance = currentMember ? Number(currentMember.points || 0) : 0;
            redeemPoints = Math.min(redeemPoints, maxByBalance);

            const pointDiscount = (redeemPoints / 10) * 1000;
            const total = Math.max(0, subtotal - manualDiscount - pointDiscount);
            const paid = Number($('#paidInput').val() || 0);
            const change = Math.max(0, paid - total);

            return { subtotal, manualDiscount, redeemPoints, pointDiscount, total, paid, change };
        }

        function renderCart() {
            if (cart.size === 0) {
                $('#cartTableBody').html(`
                    <tr id="emptyCartRow">
                        <td colspan="4" class="text-center text-muted">Belum ada produk</td>
                    </tr>
                `);
                updateSummary();
                return;
            }

            const rows = [];
            cart.forEach((item) => {
                rows.push(`
                    <tr>
                        <td>
                            <div class="font-weight-bold">${item.name}</div>
                            <div class="small text-muted">${toRupiah(item.price)}</div>
                        </td>
                        <td>
                            <div class="qty-group">
                                <button class="qty-btn" onclick="changeQty(${item.id}, -1)">-</button>
                                <span>${item.qty}</span>
                                <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
                            </div>
                        </td>
                        <td>${toRupiah(item.qty * item.price)}</td>
                        <td>
                            <button class="btn btn-sm btn-danger" onclick="removeItem(${item.id})">&times;</button>
                        </td>
                    </tr>
                `);
            });

            $('#cartTableBody').html(rows.join(''));
            updateSummary();
        }

        function updateSummary() {
            const { subtotal, pointDiscount, total, change } = calcTotal();
            $('#subtotalText').text(toRupiah(subtotal));
            $('#pointDiscountText').text(toRupiah(pointDiscount));
            $('#totalText').text(toRupiah(total));
            $('#changeText').text(toRupiah(change));
        }

        function setMember(member) {
            currentMember = member;
            if (!member) {
                $('#memberInfoText').text('Tanpa member');
                $('#redeemPointsInput').val(0);
                updateSummary();
                return;
            }

            $('#memberInfoText').text(`${member.name} | Poin: ${member.points} | Level: ${member.level}`);
            updateSummary();
        }

        function lookupMember() {
            const memberId = $('#memberIdInput').val().trim();
            if (!memberId) {
                setMember(null);
                return;
            }

            $.ajax({
                url: '{{ route('member.lookup') }}',
                method: 'GET',
                data: { member_id: memberId },
                success: function(response) {
                    setMember(response);
                    $.notify('Member ditemukan.', 'success');
                },
                error: function() {
                    setMember(null);
                    $.notify('Member tidak ditemukan.', 'warn');
                }
            });
        }

        function syncCatalogStock() {
            cart.forEach((item) => {
                const catalogItem = productCatalog.find((product) => product.id === item.id);
                if (catalogItem) {
                    catalogItem.stock = Math.max(0, Number(catalogItem.stock) - Number(item.qty));
                }
            });
        }

        function handleCheckout() {
            const { total, paid, redeemPoints } = calcTotal();
            if (cart.size === 0) {
                $.notify('Keranjang masih kosong.', 'warn');
                return;
            }
            if (paid < total) {
                $.notify('Uang dibayar belum mencukupi.', 'warn');
                return;
            }

            const items = Array.from(cart.values()).map((item) => ({
                product_id: item.id,
                quantity: item.qty
            }));

            const payload = {
                items: items,
                discount: Number($('#discountInput').val() || 0),
                redeem_points: redeemPoints,
                paid_amount: paid,
                payment_method: $('#paymentMethod').val(),
                member_id: currentMember ? currentMember.id : null
            };

            const printWindow = window.open('', '_blank');
            $('#checkoutBtn').prop('disabled', true).text('Memproses...');

            $.ajax({
                url: '{{ route('sales.store') }}',
                method: 'POST',
                data: {
                    ...payload,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    syncCatalogStock();
                    cart.clear();
                    $('#discountInput').val(0);
                    $('#redeemPointsInput').val(0);
                    $('#memberIdInput').val('');
                    setMember(null);
                    $('#paidInput').val(0);
                    $('#paymentMethod').val('cash');
                    renderProducts($('#searchProduct').val());
                    renderCart();
                    $.notify(`Transaksi berhasil. Invoice: ${response.invoice_number}. Poin +${response.points_earned || 0}`, 'success');
                    if (response.receipt_url && printWindow) {
                        printWindow.location.href = response.receipt_url;
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Gagal menyimpan transaksi.';
                    $.notify(message, 'error');
                    if (printWindow) {
                        printWindow.close();
                    }
                },
                complete: function() {
                    $('#checkoutBtn').prop('disabled', false).text('Proses Transaksi');
                }
            });
        }

        $(function() {
            setTodayDate();
            renderProducts();
            renderCart();

            $('#searchProduct').on('input', function() {
                renderProducts($(this).val());
            });

            $('#btnClearSearch').on('click', function() {
                $('#searchProduct').val('');
                renderProducts();
                $('#searchProduct').focus();
            });

            $('#productGrid').on('click', '.pos-product-item', function() {
                const id = Number($(this).data('id'));
                addToCart(id);
            });

            $('#discountInput, #paidInput').on('input', updateSummary);
            $('#redeemPointsInput').on('input', updateSummary);
            $('#btnCheckMember').on('click', lookupMember);
            $('#memberIdInput').on('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    lookupMember();
                }
            });
            $('#checkoutBtn').on('click', handleCheckout);
        });
    </script>
@endsection

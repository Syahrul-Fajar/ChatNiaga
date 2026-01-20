@extends($theme . 'layouts.app')

@section('title', 'Langganan ChatNiaga AI Pro')

@section('content')
    <div class="subscription-page pt-50 pb-50">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-md-8">
                    <span class="badge-custom mb-2">Upgrade Sekarang</span>
                    <h2 class="section-title">Pilih Paket ChatNiaga AI</h2>
                    <p class="section-subtitle">Tingkatkan kemampuan asisten tokomu dengan fitur premium. Respon lebih
                        cepat, analisis lebih dalam.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <!-- Basic Plan -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card">
                        <div class="card-header-custom">
                            <h3 class="plan-name">Basic</h3>
                            <div class="plan-price flex-column">
                                <div class="text-muted text-decoration-line-through fs-6">Rp 75.000</div>
                                <div class="d-flex justify-content-center align-items-baseline">
                                    <span class="currency">Rp</span>
                                    <span class="amount">25.125</span>
                                    <span class="period">/bulan</span>
                                </div>
                                <div class="mt-2">
                                    <span class="badge bg-danger rounded-pill">DISKON 50+33%</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body-custom">
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> 500 Chat per bulan</li>
                                <li><i class="fas fa-check-circle"></i> Respon Standar</li>
                                <li><i class="fas fa-check-circle"></i> Akses Produk Dasar</li>
                                <li><i class="fas fa-check-circle"></i> Integrasi Toko</li>
                                <li class="disabled"><i class="fas fa-times-circle"></i> Prioritas Support</li>
                                <li class="disabled"><i class="fas fa-times-circle"></i> Custom Training</li>
                            </ul>
                            <button class="btn-subscribe" onclick="openPaymentModal('basic', 'Basic Plan', 25125)">
                                Pilih Basic
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Normal Plan -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card popular">
                        <div class="popular-tag">Paling Laris</div>
                        <div class="card-header-custom">
                            <h3 class="plan-name">Pro</h3>
                            <div class="plan-price flex-column">
                                <div class="text-muted text-decoration-line-through fs-6">Rp 150.000</div>
                                <div class="d-flex justify-content-center align-items-baseline">
                                    <span class="currency">Rp</span>
                                    <span class="amount">25.500</span>
                                    <span class="period">/bulan</span>
                                </div>
                                <div class="mt-2">
                                    <span class="badge bg-danger rounded-pill">DISKON 83%</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body-custom">
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> <strong>Unlimited </strong> Chat</li>
                                <li><i class="fas fa-check-circle"></i> <strong>Fast Response</strong></li>
                                <li><i class="fas fa-check-circle"></i> Analisis Tren Produk</li>
                                <li><i class="fas fa-check-circle"></i> Integrasi Toko Full</li>
                                <li><i class="fas fa-check-circle"></i> Email Support</li>
                                <li><i class="fas fa-check-circle"></i> Semua Fitur Basic</li>
                            </ul>
                            <button class="btn-subscribe btn-popular"
                                onclick="openPaymentModal('normal', 'Pro Plan', 25500)">
                                Pilih Pro
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Enterprise Plan -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card">
                        <div class="card-header-custom">
                            <h3 class="plan-name">Enterprise</h3>
                            <div class="plan-price">
                                <span class="currency">Rp</span>
                                <span class="amount">300.000</span>
                                <span class="period">/bulan</span>
                            </div>
                        </div>
                        <div class="card-body-custom">
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Unlimited Chat & Bandwidth</li>
                                <li><i class="fas fa-check-circle"></i> <strong>Ultra Fast Response</strong></li>
                                <li><i class="fas fa-check-circle"></i> Deep Market Analysis</li>
                                <li><i class="fas fa-check-circle"></i> Priority 24/7 Support</li>
                                <li><i class="fas fa-check-circle"></i> Custom AI Training</li>
                                <li><i class="fas fa-check-circle"></i> API Access</li>
                                <li><i class="fas fa-check-circle"></i> Semua Fitur Pro</li>
                            </ul>
                            <button class="btn-subscribe"
                                onclick="openPaymentModal('enterprise', 'Enterprise Plan', 300000)">
                                Pilih Enterprise
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Konfirmasi Langganan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="subscriptionForm">
                        <input type="hidden" id="packageId" name="package_id">
                        <input type="hidden" id="packagePrice" name="price">

                        <div class="mb-3 text-center">
                            <div class="selected-plan-icon mb-2">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h4 id="packageNameDisplay" class="mb-1 fw-bold text-primary-custom">Pro Plan</h4>
                            <div class="h3 fw-bold mb-0">Rp <span id="priceDisplay">150.000</span></div>
                            <span class="text-muted small">per bulan</span>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Bisnis / Toko</label>
                            <input type="text" class="form-control" placeholder="Contoh: Toko Sepatu Jaya" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <div class="payment-method-card selected">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-wallet text-primary-custom"></i>
                                        <div>
                                            <div class="fw-bold">Saldo Akun</div>
                                            <div class="small text-muted">Saldo saat ini: Rp
                                                {{ number_format($user->balance ?? 5000000, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Pembayaran akan dipotong otomatis dari saldo akun Anda setiap bulannya.
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary-custom w-100" id="btnConfirmPay">
                        <span id="btnText">Bayar & Langganan</span>
                        <div id="btnLoader" class="spinner-border spinner-border-sm text-light d-none" role="status"></div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <div class="modal-body">
                    <div class="success-animation mb-3">
                        <div class="checkmark-circle">
                            <div class="background"></div>
                            <div class="checkmark draw"></div>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">Langganan Berhasil!</h3>
                    <p class="text-muted mb-4">Selamat! Paket ChatNiaga AI Anda telah aktif. Nikmati fitur-fitur canggih
                        untuk meningkatkan penjualanmu.</p>
                    <a href="{{ route('ai-chat') }}" class="btn btn-primary-custom px-4 py-2">Mulai Chat Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ed8600 100%);
            --primary-solid: #ed8600;
            --secondary-solid: #ff6b35;
            --text-dark: #1e293b;
        }

        .badge-custom {
            background: rgba(237, 134, 0, 0.1);
            color: var(--primary-solid);
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
        }

        .section-title {
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .section-subtitle {
            color: #64748b;
            font-size: 16px;
        }

        .pricing-card {
            background: white;
            border-radius: 24px;
            padding: 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(237, 134, 0, 0.15);
            border-color: var(--primary-solid);
        }

        .pricing-card.popular {
            border: 2px solid var(--primary-solid);
            transform: scale(1.05);
            z-index: 10;
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .popular-tag {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-gradient);
            color: white;
            padding: 5px 15px;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-header-custom {
            padding: 40px 30px 20px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
        }

        .plan-name {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            font-size: 24px;
        }

        .plan-price {
            display: flex;
            justify-content: center;
            align-items: baseline;
            color: var(--primary-solid);
        }

        .currency {
            font-size: 20px;
            font-weight: 600;
            margin-right: 5px;
        }

        .amount {
            font-size: 42px;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .period {
            color: #94a3b8;
            font-size: 14px;
            margin-left: 5px;
        }

        .card-body-custom {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0 0 30px;
            flex: 1;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: #475569;
            font-size: 15px;
        }

        .feature-list li i {
            margin-right: 10px;
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-list li .fa-check-circle {
            color: #22c55e;
        }

        .feature-list li.disabled {
            color: #cbd5e1;
        }

        .feature-list li.disabled i {
            color: #cbd5e1;
        }

        .btn-subscribe {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: white;
            color: var(--text-dark);
            font-weight: 700;
            transition: all 0.3s;
            margin-top: auto;
        }

        .btn-subscribe:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-popular {
            background: var(--primary-gradient);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(237, 134, 0, 0.3);
        }

        .btn-popular:hover {
            background: linear-gradient(135deg, #ed8600 0%, #ff6b35 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(237, 134, 0, 0.4);
            color: white;
        }

        /* Modal Styles */
        .selected-plan-icon {
            font-size: 40px;
            color: var(--primary-solid);
        }

        .text-primary-custom {
            color: var(--primary-solid);
        }

        .payment-method-card {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s;
        }

        .payment-method-card.selected {
            border-color: var(--primary-solid);
            background: rgba(237, 134, 0, 0.05);
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 700;
            padding: 12px;
            border-radius: 10px;
        }

        .btn-primary-custom:hover {
            opacity: 0.9;
            color: white;
        }

        /* Success Animation */
        .checkmark-circle {
            width: 80px;
            height: 80px;
            position: relative;
            display: inline-block;
            vertical-align: top;
            margin: 0 auto;
        }

        .checkmark-circle .background {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #22c55e;
            position: absolute;
        }

        .checkmark-circle .checkmark {
            border-radius: 5px;
        }

        .checkmark-circle .checkmark.draw:after {
            animation-delay: 100ms;
            animation-duration: 1s;
            animation-timing-function: ease;
            animation-name: checkmark;
            transform: scaleX(-1) rotate(135deg);
            animation-fill-mode: forwards;
        }

        .checkmark-circle .checkmark:after {
            opacity: 1;
            height: 40px;
            width: 20px;
            transform-origin: left top;
            border-right: 5px solid white;
            border-top: 5px solid white;
            content: '';
            left: 20px;
            top: 40px;
            position: absolute;
        }

        @keyframes checkmark {
            0% {
                height: 0;
                width: 0;
                opacity: 1;
            }

            20% {
                height: 0;
                width: 20px;
                opacity: 1;
            }

            40% {
                height: 40px;
                width: 20px;
                opacity: 1;
            }

            100% {
                height: 40px;
                width: 20px;
                opacity: 1;
            }
        }
    </style>

    <script>
        let paymentModal;
        let successModal;

        document.addEventListener('DOMContentLoaded', function () {
            // FIX: Pindahkan modal ke body agar tidak tertutup backdrop
            // Masalah umum Bootstrap saat modal berada di dalam container dengan z-index/position
            const paymentModalEl = document.getElementById('paymentModal');
            const successModalEl = document.getElementById('successModal');

            if (paymentModalEl) document.body.appendChild(paymentModalEl);
            if (successModalEl) document.body.appendChild(successModalEl);

            paymentModal = new bootstrap.Modal(paymentModalEl);
            successModal = new bootstrap.Modal(successModalEl);

            document.getElementById('btnConfirmPay').addEventListener('click', processPayment);
        });

        function openPaymentModal(id, name, price) {
            document.getElementById('packageId').value = id;
            document.getElementById('packageNameDisplay').innerText = name;
            document.getElementById('packagePrice').value = price;
            document.getElementById('priceDisplay').innerText = new Intl.NumberFormat('id-ID').format(price);

            paymentModal.show();
        }

        function processPayment() {
            const btn = document.getElementById('btnConfirmPay');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');
            const packageId = document.getElementById('packageId').value;
            const packageName = document.getElementById('packageNameDisplay').innerText;
            const price = document.getElementById('packagePrice').value;

            // UI Loading State
            btn.disabled = true;
            btnText.classList.add('d-none');
            btnLoader.classList.remove('d-none');

            // AJAX Request
            fetch("{{ route('user.chatbot.subscribe.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    package_id: packageId,
                    package_name: packageName,
                    price: price
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        paymentModal.hide();
                        successModal.show();

                        // Reset button state
                        setTimeout(() => {
                            btn.disabled = false;
                            btnText.classList.remove('d-none');
                            btnLoader.classList.add('d-none');
                        }, 500);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    btn.disabled = false;
                    btnText.classList.remove('d-none');
                    btnLoader.classList.add('d-none');
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                });
        }
    </script>
@endsection
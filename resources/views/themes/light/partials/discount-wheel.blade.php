
<div class="discount-wheel">
    <button type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions"
            aria-controls="offcanvasWithBothOptions"><img src="{{ asset($themeTrue . 'img/whell.png') }}" alt="" /></button>
</div>

@php
    $baseCurrency = basicControl()->currency_symbol;
@endphp
<!-- discount-wheel-canvas-start -->
<div class="discount-wheel-canvas">
    <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions"
         aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="row d-flex flex-lg-row-reverse">
                <div class="col-lg-6">
                    <div class="spin-button">
                        <div class="spinSuccess">
                            <h2>@lang($discount_wheel['single']->title)</h2>
                            <p>@lang($discount_wheel['single']->sub_title)</p>
                        </div>
                        <button class="spin" id="spin-btn">@lang($discount_wheel['single']->button)<span></span></button>
                        <p class="spinError text-danger"></p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="spin-box">
                        <div class="mainbox" id="mainbox">
                            <div class="box" id="box">
                                <div class="box1">
                                    @foreach($discount_wheel['discount_set_one'] as $key => $value)
                                        <span class="font span{{ ++$key }}" data-index="{{ $key }}" data-coupon-id="{{ $value->id }}">
                                            <b>{{ $value->discount_type == 1 ? $value->discount.'% OFF' : $value->discount . $baseCurrency . ' OFF' }}</b></span>
                                    @endforeach
                                </div>
                                <div class="box2">
                                    @foreach($discount_wheel['discount_set_two'] as $key => $value)
                                        <span class="font span{{ ++$key }}" data-index="{{ $key + count($discount_wheel['discount_set_one']) }}" data-coupon-id="{{ $value->id }}">
                                            <b>{{ $value->discount_type == 1 ? $value->discount.'% OFF' : $value->discount . $baseCurrency . ' OFF' }}</b></span>
                                    @endforeach
                                </div>
                            </div>
                            <button type="button">@lang('spin')</button>
                        </div>
                        <audio controls="controls" id="applause" src="{{ asset($themeTrue . 'img/applause.mp3') }}" type="audio/mp3"></audio>
                        <audio controls="controls" id="wheel" src="{{ asset($themeTrue . 'img/wheel.mp3') }}" type="audio/mp3"></audio>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- discount-wheel-canvas-end -->


<script>
    var spinLimit = @json(basicControl()->discount_wheel_time);

    document.getElementById("spin-btn").addEventListener("click", function() {
        let spinBtn = this;
        let box = document.getElementById("box");
        let numberOfSegments = document.querySelectorAll('#box .font').length;
        let segmentDegree = 360 / numberOfSegments;
        let spinCount = parseInt(localStorage.getItem('spinCount') || '0');
        if (spinCount >= spinLimit) {
            document.querySelector('.spinError').textContent = 'Oh no. Your spin limit has been reached.';
            return;
        }
        localStorage.setItem('spinCount', spinCount + 1);

        spinBtn.disabled = true;

        let spins = Math.floor(Math.random() * 10) + 10;
        let randomDegree = Math.floor(Math.random() * 360);
        let finalDegree = (360 * spins) + randomDegree;

        // Apply the spin transformation
        box.style.transition = 'transform 4s ease-out';
        box.style.transform = `rotate(${finalDegree}deg)`;

        let wheelSound = document.getElementById("wheel");
        wheelSound.play();

        setTimeout(function() {
            let computedDegree = finalDegree % 360;
            let targetDegree = -180;
            let selectedSegmentIndex = Math.floor((targetDegree - (computedDegree % 360) + 360) % 360 / segmentDegree);
            if (selectedSegmentIndex < 0) {
                selectedSegmentIndex += numberOfSegments;
            }

            let selectedDiscountElement = document.querySelector(`#box .font[data-index="${selectedSegmentIndex + 1}"]`);

            let selectedDiscount = selectedDiscountElement ? selectedDiscountElement.innerText : 'No Discount';
            let discountMatch = selectedDiscount.match(/(\d+%?)/);
            let discountValue = discountMatch ? discountMatch[0] : 'No Discount';
            sessionStorage.setItem('spinWheelDiscount', discountValue);
            let applauseSound = document.getElementById("applause");
            applauseSound.play();

            let couponId = selectedDiscountElement.getAttribute('data-coupon-id');
            let route = '{{ route("getSpinCoupon") }}';

            fetch(route, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ coupon_id: couponId })
            })
                .then(response => response.json())
                .then(couponCode => {
                    let html = `<h2 class="text-success">Congratulation</h2>
                        <p>Here is you coupon for ${selectedDiscount} : <b>${couponCode}</b></p>
                        <a class="shopBtn" href="{{ route('products') }}">Continue Shopping</a>`;
                    let spinSuccessDiv = document.querySelector('.spinSuccess');
                    spinSuccessDiv.innerHTML = html;
                    spinSuccessDiv.classList.add('spinDefault')
                    document.getElementById('spin-btn').innerHTML = `Spin Again`
                    spinBtn.disabled = false;
                });

        }, 5000);
    });
</script>

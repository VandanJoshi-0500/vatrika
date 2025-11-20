@extends('frontend.layouts.main')

@section('content')
@php
    $minDate = date('Y-m-d', strtotime('+1 day'));
    $partialLimit = date('Y-m-d', strtotime('+3 days'));
@endphp

<div class="container my-5">
    <h2 class="mb-4 text-center">Your Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) == 0)
        <h5 class="text-center text-muted">Your cart is empty 😶</h5>
    @else

    <div class="card shadow">
        <div class="card-body">

            @php
                $fullTotal = 0;
                $partialTotal = 0;
            @endphp

            @foreach($cart as $row => $item)

                @php
                    $price = $item['price'];
                    $fullTotal += $price;

                    $partialAmount = $item['product_id'] == 1 ? 3000 : 5000;

                    $date = $item['booking']['date'];

                    if (!$date || $date <= $partialLimit) {
                        $partialTotal += $price;
                    } else {
                        $partialTotal += $partialAmount;
                    }
                @endphp

                <div class="border rounded p-3 mb-4">

                    <div class="d-flex justify-content-between">
                        <h4>{{ $item['name'] }} (Item #{{ $row+1 }})</h4>

                        <div>
                            <strong>₹{{ number_format($price) }}</strong>

                            <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="row" value="{{ $row }}">
                                <button class="btn btn-danger btn-sm ms-3">Remove</button>
                            </form>
                        </div>
                    </div>

                    <hr>

                    <h5>Booking Details</h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Date</label>
                            <input type="date"
                                   class="form-control booking-date"
                                   min="{{ $minDate }}"
                                   data-row="{{ $row }}"
                                   value="{{ $item['booking']['date'] }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Time Slot</label>
                            <select class="form-control booking-slot" data-row="{{ $row }}">
                                <option value="">Select Slot</option>
                                <option value="Morning (9 AM - 12 PM)"
                                    {{ $item['booking']['slot']=="Morning (9 AM - 12 PM)" ? "selected" : "" }}>
                                    Morning (9 AM – 12 PM)
                                </option>
                                <option value="Afternoon (12 PM - 4 PM)"
                                    {{ $item['booking']['slot']=="Afternoon (12 PM - 4 PM)" ? "selected" : "" }}>
                                    Afternoon (12 PM – 4 PM)
                                </option>
                                <option value="Evening (4 PM - 7 PM)"
                                    {{ $item['booking']['slot']=="Evening (4 PM - 7 PM)" ? "selected" : "" }}>
                                    Evening (4 PM – 7 PM)
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="text-danger small fw-bold d-none invalid-msg-{{ $row }}">
                        ⚠ Please select BOTH date and time slot for this item.
                    </div>

                </div>

            @endforeach


            <!-- TOTAL -->
            <div class="card p-3">
                <h5>Total Full Payment: ₹{{ number_format($fullTotal) }}</h5>
                <h5>Total Partial Payment: ₹{{ number_format($partialTotal) }}</h5>

                <button onclick="payFull()" class="btn btn-success w-100 mt-3">
                    Pay Full Amount (₹{{ number_format($fullTotal) }})
                </button>

                <button onclick="payPartial()" class="btn btn-warning w-100 mt-3">
                    Pay Partial Amount (₹{{ number_format($partialTotal) }})
                </button>
            </div>

        </div>
    </div>

    @endif
</div>

<!-- RAZORPAY SCRIPT -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    let minDate = "{{ $minDate }}";
    let partialLimit = "{{ $partialLimit }}";

    // Update booking
    document.querySelectorAll('.booking-date, .booking-slot').forEach(el => {
        el.addEventListener('change', () => {

            let row = el.dataset.row;
            let date = document.querySelector(`.booking-date[data-row="${row}"]`).value;
            let slot = document.querySelector(`.booking-slot[data-row="${row}"]`).value;

            fetch("{{ route('cart.updateBooking') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ row, date, slot })
            }).then(() => {
                location.reload();
            });
        });
    });


    // VALIDATE
    function validateBookings() {
        let valid = true;

        document.querySelectorAll('.booking-date').forEach(input => {

            let row = input.dataset.row;
            let date = input.value;
            let slot = document.querySelector(`.booking-slot[data-row="${row}"]`).value;

            if (date === "" || slot === "") {
                document.querySelector(`.invalid-msg-${row}`).classList.remove("d-none");
                valid = false;
            } else {
                document.querySelector(`.invalid-msg-${row}`).classList.add("d-none");
            }
        });

        return valid;
    }


    // FULL PAYMENT
    function payFull() {

        if (!validateBookings()) {
            alert("Please complete booking details for all items.");
            return;
        }

        fetch("{{ route('pay.full') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        })
        .then(res => res.json())
        .then(data => openRazorpay(data));
    }

    // PARTIAL PAYMENT
    function payPartial() {

        if (!validateBookings()) {
            alert("Please complete booking details for all items.");
            return;
        }

        fetch("{{ route('pay.partial') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        })
        .then(res => res.json())
        .then(data => openRazorpay(data));
    }


    // OPEN RAZORPAY POPUP
    function openRazorpay(data) {

        var options = {
            "key": data.key,
            "amount": data.amount,
            "currency": "INR",
            "name": "Your Website Name",
            "description": data.description,
            "order_id": data.order_id,
            "handler": function (response){

                fetch("{{ route('payment.success') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(response)
                })
                .then(() => {
                    window.location.href = "/cart";
                });
            },
            "theme": {
                "color": "#3399cc"
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    }

</script>

@endsection

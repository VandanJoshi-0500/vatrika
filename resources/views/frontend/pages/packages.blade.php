@extends('frontend.layouts.main')

@section('content')
<div class="container my-5">

    <h2 class="mb-4 text-center">Our Packages</h2>

    <div class="row justify-content-center">

        <!-- Package 1 -->
        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://img.freepik.com/free-vector/3d-delivery-box-parcel_78370-825.jpg" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body text-center">
                    <h4>Half Day Package</h4>
                    <p class="text-muted">Price: ₹10,000</p>

                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="1">
                        <input type="hidden" name="name" value="Half Day Package">
                        <input type="hidden" name="price" value="10000">
                        <button class="btn btn-primary w-100">Add to Cart</button>
                        {{-- <input type="hidden" name="id" value="1">
                        <input type="hidden" name="name" value="Half Day Package">
                        <input type="hidden" name="price" value="10000"> --}}
                    </form>
                </div>
            </div>
        </div>

        <!-- Package 2 -->
        <div class="col-md-4">
            <div class="card shadow">
                <img src="https://img.freepik.com/free-vector/3d-delivery-box-parcel_78370-825.jpg" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body text-center">
                    <h4>Full Day Package</h4>
                    <p class="text-muted">Price: ₹20,000</p>

                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        {{-- <input type="hidden" name="id" value="2">
                        <input type="hidden" name="name" value="Half Day Package">
                        <input type="hidden" name="price" value="20000"> --}}
                        <input type="hidden" name="id" value="2">
                        <input type="hidden" name="name" value="Full Day Package">
                        <input type="hidden" name="price" value="20000">
                        <button class="btn btn-primary w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

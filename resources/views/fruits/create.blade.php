@extends('layout')

@section('content')
<div class="container my-5">
    
    <div class="card p-5 mx-auto" style="
        max-width: 500px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        border-left: 5px solid #FF6B6B;
    ">
        <h2 class="text-center mb-4" style="
            color: #FF6B6B; 
            font-family: 'Segoe UI', sans-serif; 
            letter-spacing: 1px;">
            Add New Fruit
        </h2>

        
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        
        <form action="{{ route('fruits.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label" style="font-weight: 500;">Fruit Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter fruit name" required
                    style="border-radius: 10px; border: 1px solid #FF6B6B; padding: 10px;">
            </div>

            <div class="mb-3">
                <label for="color" class="form-label" style="font-weight: 500;">Color</label>
                <input type="text" name="color" id="color" class="form-control" placeholder="e.g. Red, Green" required
                    style="border-radius: 10px; border: 1px solid #FF6B6B; padding: 10px;">
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label" style="font-weight: 500;">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Enter quantity" required
                    style="border-radius: 10px; border: 1px solid #FF6B6B; padding: 10px;">
            </div>

            <div class="mb-3">
                <label for="price" class="form-label" style="font-weight: 500;">Price ($)</label>
                <input type="number" name="price" id="price" class="form-control" placeholder="Enter price" step="0.01" required
                    style="border-radius: 10px; border: 1px solid #FF6B6B; padding: 10px;">
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn" style="
                    background: linear-gradient(45deg, #FF6B6B, #FFA07A); 
                    color: white; 
                    font-weight: 600; 
                    padding: 10px 30px; 
                    border-radius: 50px; 
                    border: none;
                    transition: 0.3s;">
                    Add Fruit
                </button>
            </div>
        </form>
    </div>
</div>


<style>
body {
    background: url('/images/fruit-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}
</style>
@endsection

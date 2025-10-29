@extends('layout')

@section('content')
<div class="container py-5" style="background-color: #f9f9f9; min-height: 80vh;">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 p-4" style="background-color: #ffffff;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Edit Fruit 🍎</h2>
                    <p class="text-muted">Update the details of your fruit collection</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('fruits.update', $fruit->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control rounded-pill" value="{{ $fruit->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Color</label>
                        <input type="text" name="color" class="form-control rounded-pill" value="{{ $fruit->color }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantity</label>
                        <input type="number" name="quantity" class="form-control rounded-pill" value="{{ $fruit->quantity }}" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control rounded-pill" value="{{ $fruit->price }}" min="0" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('fruits.selectForEdit') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Update Fruit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

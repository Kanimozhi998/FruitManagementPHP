@extends('layout')

@section('content')
<div class="container py-5" style="background-color: #f9f9f9; min-height: 80vh;">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Select a Fruit to Edit 🍇</h2>
        <p class="text-muted">Click on a fruit below to update its details</p>
    </div>

    <div class="row justify-content-center">
        @foreach($fruits as $fruit)
            <div class="col-md-6 col-lg-5 mb-3">
                <div class="card shadow-sm border-0 rounded-4 p-3 d-flex flex-row align-items-center justify-content-between"
                     style="background-color: #ffffff;">
                    <div>
                        <h5 class="fw-semibold mb-1">{{ $fruit->name }}</h5>
                        <small class="text-muted">Color: {{ $fruit->color }} | Qty: {{ $fruit->quantity }} | ${{ number_format($fruit->price, 2) }}</small>
                    </div>
                    <a href="{{ route('fruits.edit', $fruit->id) }}" class="btn btn-warning btn-sm rounded-pill px-4">Edit</a>
                </div>
            </div>
        @endforeach
    </div>

    @if($fruits->isEmpty())
        <div class="text-center mt-5">
            <p class="text-muted fw-semibold">No fruits available. <a href="{{ route('fruits.create') }}" class="text-primary">Add a new fruit</a></p>
        </div>
    @endif
</div>
@endsection

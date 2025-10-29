@extends('layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">Select a Fruit to Delete</h2>


    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex flex-column gap-3 align-items-center">
        @foreach($fruits as $fruit)
        <form action="{{ route('fruits.destroy', $fruit->id) }}" method="POST" class="w-50">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn py-2 w-100" style="background-color: #f8d7da; color: #842029; border-radius: 0.5rem;">
                <i class="bi bi-trash me-2"></i> {{ $fruit->name }}
            </button>
        </form>
        @endforeach
    </div>
</div>
@endsection

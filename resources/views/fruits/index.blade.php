@extends('layout')

@section('content')
<div class="text-center py-5" style="background-color: #f5f7fa;">
    <h1 class="mb-3" style="color: #3a3a3a;">🍎 Fruit Management System</h1>
    <p class="text-muted mb-5" style="color: #6c757d;">
        Manage your fruits effortlessly — add, view, update, or delete your collection.
    </p>

    <div class="d-grid gap-3 col-6 mx-auto">
        
        <a href="{{ route('fruits.create') }}" class="btn py-2" style="background-color: #d1e7dd; color: #0f5132; font-weight: 500;">
            <i class="bi bi-plus-circle me-2"></i> Add Fruit
        </a>

       
        <a href="{{ route('fruits.viewFruits') }}" class="btn py-2" style="background-color: #cff4fc; color: #055160; font-weight: 500;">
            <i class="bi bi-list-ul me-2"></i> View Fruits
        </a>

       
        <a href="{{ route('fruits.selectForEdit') }}" class="btn py-2" style="background-color: #fff3cd; color: #664d03; font-weight: 500;">
            <i class="bi bi-pencil-square me-2"></i> Edit Fruit
        </a>

        
        <a href="{{ route('fruits.selectForDelete') }}" class="btn py-2" style="background-color: #f8d7da; color: #842029; font-weight: 500;">
            <i class="bi bi-trash me-2"></i> Delete Fruit
        </a>
    </div>
</div>
@endsection

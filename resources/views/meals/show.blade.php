@extends('layouts.app')

@section('title', $meal['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">{{ $meal['name'] }}</h2>
            <ul class="list-unstyled fs-5">
                <li><strong>الرقم:</strong> {{ $meal['id'] }}</li>
                <li><strong>الاسم:</strong> {{ $meal['name'] }}</li>
                <li><strong>التصنيف:</strong> {{ $meal['category'] }}</li>
                <li><strong>السعر:</strong> {{ $meal['price'] }} ₪</li>
            </ul>
            <a href="{{ route('meals.index') }}" class="btn btn-secondary">رجوع إلى القائمة</a>
        </div>
    </div>
@endsection
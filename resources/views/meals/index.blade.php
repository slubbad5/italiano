@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h1 class="mb-3">قائمة الطعام</h1>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>الوجبة</th>
                <th>التصنيف</th>
                <th>السعر</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($meals as $meal)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $meal['name'] }}

                        @if ($loop->first)
                            <span class="badge bg-success">الأول</span>
                        @endif
                        @if ($loop->last)
                            <span class="badge bg-secondary">الأخير</span>
                        @endif

                        @if ($meal['price'] < 50)
                            <span class="badge bg-danger">عرض خاص</span>
                        @endif
                    </td>
                    <td>{{ $meal['category'] }}</td>
                    <td>{{ $meal['price'] }} ₪</td>
                    <td>
                        <a href="{{ route('meals.show', $meal['id']) }}" class="btn btn-sm btn-primary">التفاصيل</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <img src="{{ asset('images/empty.svg') }}" alt="لا يوجد عناصر" width="150">
                        <p class="mt-3">لا يوجد عناصر حالياً</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
@extends('layouts.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
    <div class="card">
        <h1>การ์ดถึง {{ $to }}</h1>
        <p>จาก {{ $from }}</p>
        <p>{{ $wish }}</p>
        <a href="{{ route('card.index') }}">กลับไปหน้าสร้างการ์ด</a>
    </div>


@endsection

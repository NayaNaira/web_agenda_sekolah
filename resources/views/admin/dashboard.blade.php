@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    @foreach ($cards as $group => $items)
        <h2>{{ $group }}</h2>
        <div class="cards">
            @foreach ($items as $c)
                <a class="card stat" href="{{ route('admin.crud.index', $c['key']) }}">
                    <span class="num">{{ $c['total'] }}</span>
                    <span>{{ $c['title'] }}</span>
                </a>
            @endforeach
        </div>
    @endforeach
@endsection

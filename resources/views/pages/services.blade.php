@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Unitkeep offers full-service management, leasing & placement, work-order desks, owner reporting, turnover prep, and HOA liaison support across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['full-service-management','Full-Service Management','https://images.unsplash.com/photo-1560448204-e02f11c3be61?auto=format&fit=crop&w=1600&q=80'],
                ['leasing-placement','Leasing & Placement','https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1600&q=80'],
                ['work-order-desk','Work-Order Desk','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['owner-reporting','Owner Reporting','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80'],
                ['turnover-prep','Turnover Prep','https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80'],
                ['hoa-liaison','HOA Liaison','https://images.unsplash.com/photo-1460317440166-783457571dd4?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

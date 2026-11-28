@extends('layouts.app')

@section('title', 'Unitkeep Management')
@section('meta_description', 'Triangle property management for leasing, work orders, and owner statements — unit status and vendor tickets stay in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Unitkeep<br>Management</h1>
        <p>Triangle property management for leasing, work orders, and owner statements — unit status and vendor tickets stay in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Talk to leasing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View management services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Unitkeep offers full-service management, leasing & placement, work-order desks, owner reporting, turnover prep, and HOA liaison support across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['full-service-management','Full-Service Management','Leasing through owner packets.','https://images.unsplash.com/photo-1560448204-e02f11c3be61?auto=format&fit=crop&w=1600&q=80'],
                ['work-order-desk','Work-Order Desk','Resident tickets with SLA notes.','https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1600&q=80'],
                ['owner-reporting','Owner Reporting','Monthly rent and repair clarity.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Raleigh owners stay with Unitkeep</h2>
        <p class="lede">A management company that treats renewals, maintenance, and owner packets as one operating system — not three inboxes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Leasing with unit truth</h3>
                <p>Availability, showings, and applications share the same unit record.</p>
            </div>
            <div class="panel">
                <h3>Work-order SLAs</h3>
                <p>Resident tickets route to vendors with status residents can see.</p>
            </div>
            <div class="panel">
                <h3>Owner packet cadence</h3>
                <p>Rent, repairs, and reserves land in monthly statements without spreadsheet archaeology.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Unitkeep ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>214</strong> Units live</div>
                    <div class="metric"><strong>$182k</strong> Rent pipeline</div>
                    <div class="metric"><strong>19</strong> Open WOs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

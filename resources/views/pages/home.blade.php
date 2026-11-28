@extends('layouts.app')

@section('title', 'Cycleguide IVF Support')
@section('meta_description', 'Injection training, calendar coaching, and pharmacy logistics for Twin Cities IVF patients — support that stays organized beside your clinic plan.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cycleguide<br>IVF Support</h1>
        <p>Injection training, calendar coaching, and pharmacy logistics for Twin Cities IVF patients — support that stays organized beside your clinic plan.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book support intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View IVF support services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cycleguide provides IVF intake coaching, injection training, cycle calendar support, pharmacy logistics, transfer-week planning, and partner education across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['injection-training','Injection Training','Hands-on practice before stim starts.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['cycle-calendar-coaching','Cycle Calendar Coaching','Day-by-day plans that mirror clinic orders.','https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['pharmacy-logistics','Pharmacy Logistics','Delivery timing support for specialty meds.','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why patients book Cycleguide</h2>
        <p class="lede">Independent coaching that respects your clinic protocol — calendars, injection confidence, and logistics without replacing your physician.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Injection confidence</h3>
                <p>Hands-on training sessions reduce midnight panic before stim starts.</p>
            </div>
            <div class="panel">
                <h3>Calendar clarity</h3>
                <p>We mirror clinic orders into a readable daily plan.</p>
            </div>
            <div class="panel">
                <h3>ERP-run support cases</h3>
                <p>Sessions, kits, and invoices stay visible for clients and coaches.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cycleguide ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active clients</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>40</strong> Train kits</div>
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

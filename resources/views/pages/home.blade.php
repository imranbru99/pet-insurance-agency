@extends('layouts.app')

@section('title', 'Coverpaw Insurance Agency')
@section('meta_description', 'Independent plan comparisons, enrollment help, and claims coaching for Triangle pet owners — deductibles and waiting periods explained before you buy.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Coverpaw<br>Insurance Agency</h1>
        <p>Independent plan comparisons, enrollment help, and claims coaching for Triangle pet owners — deductibles and waiting periods explained before you buy.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a plan consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View agency services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Coverpaw offers plan comparison consults, new enrollments, multi-pet bundling, claims coaching, renewal reviews, and employer pet-benefit education across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['plan-comparison','Plan Comparison Consult','Plain-English deductibles and waiting periods.','https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80'],
                ['new-enrollment','New Enrollment','Application help with clean effective dates.','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
                ['claims-coaching','Claims Coaching','Document checklists for cleaner submissions.','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families call Coverpaw</h2>
        <p class="lede">An agency that explains exclusions before the emergency — not after the claim denial letter.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Side-by-side plans</h3>
                <p>We compare deductibles, reimbursements, and waiting periods in plain English.</p>
            </div>
            <div class="panel">
                <h3>Claims coaching</h3>
                <p>Document checklists help owners submit cleaner claims the first time.</p>
            </div>
            <div class="panel">
                <h3>ERP-run book of business</h3>
                <p>Renewals, leads, and invoices stay organized for advisors and staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Coverpaw ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Active policies</div>
                    <div class="metric"><strong>$62k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Renewals</div>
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

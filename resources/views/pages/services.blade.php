@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Judicialforge offers Judicial Aptitude Diagnostic, Court Statistics Coaching, Opinion Drafting Block, World Trade Center Study Lab, Judicial Clerk Cohort, and Chief Judge Progress Review across Manhattan, Brooklyn, Queens, Bronx & Greater NYC.</p>
        <div class="grid-3">
            @foreach([
                ['judicial-aptitude-diagnostic','Judicial Aptitude Diagnostic','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['court-statistics-coaching','Court Statistics Coaching','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['opinion-drafting-block','Opinion Drafting Block','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['world-trade-center-study-lab','World Trade Center Study Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['judicial-clerk-cohort','Judicial Clerk Cohort','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['chief-judge-progress-review','Chief Judge Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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

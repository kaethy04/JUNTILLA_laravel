@extends('layouts.barbie')

@section('title', 'Home')

@section('content')
    <section class="barbie-hero">
        <div>
            <h1>Welcome to the Homepage</h1>
            <blockquote style="margin:0;margin-top:0.5rem;font-style:italic;color:#6b2a4a">“Dream big, sparkle more, and be unapologetically you.”</blockquote>

            <p style="margin-top:1rem">
                <a class="btn-barbie" href="/contact">Contact Us</a>
            </p>
        </div>
        <div class="card" style="flex:1">
            <h3>Explore</h3>
            <p>Use the navigation above to visit the About and Contact pages.</p>
        </div>
    </section>
@endsection

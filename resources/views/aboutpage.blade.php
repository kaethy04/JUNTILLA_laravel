@extends('layouts.barbie')

@section('title', 'About Me')

@section('content')
    <section style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap">
        <div style="flex:0 0 220px">
            <div class="card" style="text-align:center">
                <img src="{{ asset('images/profile-placeholder.svg') }}" alt="Profile" style="width:150px;height:150px;border-radius:50%;object-fit:cover;margin-bottom:0.75rem" onerror="this.src='https://via.placeholder.com/150/FFB3D9/ffffff?text=You'">
                <h2>KATHY</h2>
                <p style="margin-top:0.25rem;color:#6b6b6b">BSIT</p>
                <p style="margin-top:0.75rem"><a href="/contact" class="btn-barbie">Contact</a></p>
            </div>
        </div>

        <div style="flex:1;min-width:220px">
            <h1>About Me</h1>
            <p>Hi — I'm <strong>Kathleen M. Juntilla</strong>Bachelor of Science in Information Technology - 3B - DAY</p>
            <p><strong>Cebu Technological University - Danao Campus</strong></p>

            <div style="margin-top:1rem" class="card">
                <h3>Skills & Interests</h3>
                <ul style="margin:0;padding-left:1.25rem">
                    <li>PHP</li>
                    <li>Web design & CSS</li>
                    
                </ul>
            </div>

            <div style="margin-top:1rem" class="card">
                <h3>Links</h3>
                <p><a href="#" style="color:var(--pink-700)">GitHub</a> · <a href="#" style="color:var(--pink-700)">LinkedIn</a></p>
            </div>
        </div>
    </section>
@endsection

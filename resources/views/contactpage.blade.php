@extends('layouts.barbie')

@section('title', 'Contact')

@section('content')
    <section>
        <h1>Contact</h1>
        <p>If you'd like to get in touch, write a message below.</p>

        <div style="margin-top:1rem" class="card">
            <form>
                <label style="display:block;margin-bottom:0.5rem">Name</label>
                <input type="text" style="width:100%;padding:0.6rem;border-radius:8px;border:1px solid #eee;margin-bottom:0.75rem" />

                <label style="display:block;margin-bottom:0.5rem">Message</label>
                <textarea style="width:100%;padding:0.6rem;border-radius:8px;border:1px solid #eee;margin-bottom:0.75rem" rows="4"></textarea>

                <button class="btn-barbie" type="button">Send</button>
            </form>
        </div>
    </section>
@endsection

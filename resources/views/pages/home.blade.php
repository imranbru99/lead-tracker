@extends('layouts.app')

@section('title', 'Leadline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Leadline</h1>
        <p>Leadline is a lead that is not a customer yet: the source, the heat, and the next call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Leads</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Lead Tracker record.</li><li><strong>Source</strong> — stored on each Lead Tracker record.</li><li><strong>Heat</strong> — stored on each Lead Tracker record.</li><li><strong>Next call</strong> — stored on each Lead Tracker record.</li></ul>
    </div>
</section>
@endsection

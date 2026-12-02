@extends('layouts.app')

@section('title', 'Milemark')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Milemark</h1>
        <p>Milemark records a personal milestone, the date you hit it, and who saw it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Milestones</a>
        </div>
        <ul><li><strong>Milestone</strong> — stored on each Milestone Tracker record.</li><li><strong>Hit</strong> — stored on each Milestone Tracker record.</li><li><strong>Who saw it</strong> — stored on each Milestone Tracker record.</li><li><strong>Note</strong> — stored on each Milestone Tracker record.</li></ul>
    </div>
</section>
@endsection

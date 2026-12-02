@extends('layouts.app')

@section('title', 'Plainlist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Plainlist</h1>
        <p>Plainlist keeps one unordered inbox of things to do, with no scores and no calendar.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Inbox</a>
        </div>
        <ul><li><strong>Item</strong> — stored on each Simple To-Do List record.</li><li><strong>Bucket</strong> — stored on each Simple To-Do List record.</li><li><strong>Done</strong> — stored on each Simple To-Do List record.</li><li><strong>Note</strong> — stored on each Simple To-Do List record.</li></ul>
    </div>
</section>
@endsection

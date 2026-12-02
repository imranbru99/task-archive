@extends('layouts.app')

@section('title', 'Oldtasks')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Oldtasks</h1>
        <p>Oldtasks keeps finished or abandoned tasks with the reason they left the live list.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Archive</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Task Archive record.</li><li><strong>Left the list</strong> — stored on each Task Archive record.</li><li><strong>Reason</strong> — stored on each Task Archive record.</li><li><strong>Keep searchable</strong> — stored on each Task Archive record.</li><li><strong>Note</strong> — stored on each Task Archive record.</li></ul>
    </div>
</section>
@endsection

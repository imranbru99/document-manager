@extends('layouts.app')

@section('title', 'Docshelf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Docshelf</h1>
        <p>Docshelf files a document by type, year, and whether the paper original still exists.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Documents</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Document Manager record.</li><li><strong>Type</strong> — stored on each Document Manager record.</li><li><strong>Year</strong> — stored on each Document Manager record.</li><li><strong>Paper original exists</strong> — stored on each Document Manager record.</li></ul>
    </div>
</section>
@endsection

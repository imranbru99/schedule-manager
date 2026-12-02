@extends('layouts.app')

@section('title', 'Dayorder')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Dayorder</h1>
        <p>Dayorder is the order of a day: a sequence number, a label, and a fixed or flexible mark.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Schedule</a>
        </div>
        <ul><li><strong>Order</strong> — stored on each Schedule Manager record.</li><li><strong>Label</strong> — stored on each Schedule Manager record.</li><li><strong>Date</strong> — stored on each Schedule Manager record.</li><li><strong>Fixed time</strong> — stored on each Schedule Manager record.</li></ul>
    </div>
</section>
@endsection

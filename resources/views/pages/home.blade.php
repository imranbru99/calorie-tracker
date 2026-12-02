@extends('layouts.app')

@section('title', 'Kcallog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Kcallog</h1>
        <p>Kcallog logs one food, the calories, the meal slot, and whether you guessed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Calories</a>
        </div>
        <ul><li><strong>Food</strong> — stored on each Calorie Tracker record.</li><li><strong>Calories</strong> — stored on each Calorie Tracker record.</li><li><strong>Slot</strong> — stored on each Calorie Tracker record.</li><li><strong>Guessed</strong> — stored on each Calorie Tracker record.</li></ul>
    </div>
</section>
@endsection

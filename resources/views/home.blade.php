@extends('layouts.main_layout')
@section('content')

{{-- <div class="text-center">
    @foreach ($person_languages as $person => $languages)
        <x-card-person :$person :$languages />
    @endforeach
</div> --}}

{{-- slots and components --}}
<div>
    <h4 class="text-info">How does the slot work?</h4>
    <x-other-card>
        <h1 class="text-danger">This is the slot!</h1>
        <h1 class="text-danger">This is the slot!</h1>
        <h1 class="text-danger">This is the slot!</h1>
    </x-other-card>
</div>

@endsection
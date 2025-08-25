@extends('layouts.main_layout')
@section('content')

{{-- <div class="text-center">
    @foreach ($person_languages as $person => $languages)
        <x-card-person :$person :$languages />
    @endforeach
</div> --}}

{{-- slots and components --}}
{{-- <div>
    <h4 class="text-info">How does the slot work?</h4>
    <x-other-card>
        <h1 class="text-danger">This is the slot!</h1>
    </x-other-card>
</div> --}}

{{-- Multislots --}}
{{-- <x-multi-slot>
    <x-slot:title>This is the title</x-slot>
    <x-slot:content>This is the content</x-slot>
    <x-slot:footer>
        <ul>
            <li>Item 1</li>
            <li>Item 2</li>
            <li>Item 3</li>
        </ul>
    </x-slot>
</x-multi-slot>
 --}}

<h4>This is the anonymous component</h4>
<x-alert-card>First Message</x-alert-card>
<x-alert-card>Second Message</x-alert-card>
<x-alert-card>Third Message</x-alert-card>

@endsection
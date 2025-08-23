@extends('layouts.main_layout')

@section('content')
<h3>This is a text from the view</h3>

{{-- render component --}}
<x-my-component message="Message for the component" />

{{-- render subfolder component --}}
<x-admin.admin-card :name="$myName" test="Hello World" />

<h3>This is a text from view 2</h3>

<p>{{ $myName }}</p>

@endsection
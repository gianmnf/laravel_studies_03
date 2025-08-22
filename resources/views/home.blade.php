@extends('layouts.main_layout')

@section('content')
<h3>This is a text from the view</h3>

{{-- render component --}}
<x-my-component />

{{-- render subfolder component --}}
<x-admin.admin-card />

<h3>This is a text from view 2</h3>

@endsection
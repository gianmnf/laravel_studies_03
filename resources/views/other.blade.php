@extends('layouts.other_layout')

@section('page_title', 'Other Page')

@section('top_bar')
    <div>Additional content for the top bar</div>
    @parent
@endsection

@section('content')
    <p>View Content</p>
@endsection

@section('bottom_bar')
    <p>Footer Content</p>
@endsection
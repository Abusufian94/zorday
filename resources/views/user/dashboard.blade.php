@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Welcome to your Dashboard, {{ Auth::user()->name }}!</h1>
    <p>This page is visible only to authenticated users.</p>
</div>
@endsection

@extends('layouts.demo')

@section('body')
<h1>Send money home (simulation)</h1>
<p>A university demo of a cashier remittance service.</p>
<a class="btn btn-primary" href="{{ route("register") }}">Register</a>
<a class="btn btn-outline-primary" href="{{ route("login") }}">Login</a>
<a class="btn btn-link" href="{{ route("how") }}">How it works</a>
@endsection

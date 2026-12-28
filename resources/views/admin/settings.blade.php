@extends('layouts.app')
@section('title', 'Rates and fees')

@section('content')
<div class="row justify-content-center"><div class="col-md-7 col-lg-5">
<h1>Rates and fees</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" class="card card-body">
    @csrf @method('PUT')
    <label class="form-label" for="rate">EGP per USD</label><input id="rate" name="exchange_rate" type="number" step="0.01" class="form-control mb-3" value="{{ $setting->exchange_rate_piasters / 100 }}">
    <label class="form-label" for="pf">Platform fee</label><div class="input-group mb-3"><input id="pf" name="platform_fee" type="number" step="0.01" class="form-control" value="{{ $setting->platform_fee_bps / 100 }}"><span class="input-group-text">%</span></div>
    <label class="form-label" for="cf">Cashier fee</label><div class="input-group mb-3"><input id="cf" name="cashier_fee" type="number" step="0.01" class="form-control" value="{{ $setting->cashier_fee_bps / 100 }}"><span class="input-group-text">%</span></div>
    <button class="btn btn-primary">Save</button>
</form>
</div></div>
@endsection

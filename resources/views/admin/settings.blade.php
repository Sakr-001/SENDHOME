@extends('layouts.demo')

@section('body')
<h1>Rate and fees</h1>
<form method="POST" action="{{ route("admin.settings.update") }}">
    @csrf @method("PUT")
    <label class="form-label">EGP per USD</label><input name="exchange_rate" type="number" step="0.01" class="form-control mb-2" value="{{ $setting->exchange_rate_piasters / 100 }}">
    <label class="form-label">Platform fee %</label><input name="platform_fee" type="number" step="0.01" class="form-control mb-2" value="{{ $setting->platform_fee_bps / 100 }}">
    <label class="form-label">Cashier fee %</label><input name="cashier_fee" type="number" step="0.01" class="form-control mb-2" value="{{ $setting->cashier_fee_bps / 100 }}">
    <button class="btn btn-primary">Save</button>
</form>
@endsection

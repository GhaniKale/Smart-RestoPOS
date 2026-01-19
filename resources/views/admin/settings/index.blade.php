@extends('layouts.staff')

@section('content')
<h2 class="fw-bold mb-3">Settings</h2>
<div class="card p-3">
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tax Enabled</label>
                <select name="tax_enabled" class="form-select">
                    <option value="1" @selected($settings['tax_enabled'] == '1')>Yes</option>
                    <option value="0" @selected($settings['tax_enabled'] == '0')>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tax Rate (%)</label>
                <input type="number" name="tax_rate_percent" class="form-control" value="{{ $settings['tax_rate_percent'] }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Points Per Rp</label>
                <input type="number" name="points_per_rp" class="form-control" value="{{ $settings['points_per_rp'] }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Points Enabled</label>
                <select name="points_enabled" class="form-select">
                    <option value="1" @selected($settings['points_enabled'] == '1')>Yes</option>
                    <option value="0" @selected($settings['points_enabled'] == '0')>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Store Name</label>
                <input type="text" name="store_name" class="form-control" value="{{ $settings['store_name'] }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Store Phone</label>
                <input type="text" name="store_phone" class="form-control" value="{{ $settings['store_phone'] }}">
            </div>
            <div class="col-md-12">
                <label class="form-label">Store Address</label>
                <input type="text" name="store_address" class="form-control" value="{{ $settings['store_address'] }}">
            </div>
        </div>
        <button class="btn btn-accent mt-3" type="submit">Save Settings</button>
    </form>
</div>
@endsection

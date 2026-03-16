@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Website Settings</h1>

<div class="row">
    <div class="col-md-8">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            @forelse($settings as $group => $groupSettings)
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-capitalize">{{ $group }} Settings</h5>
                    </div>
                    <div class="card-body">
                        @foreach($groupSettings as $setting)
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                                @if($setting->type === 'textarea')
                                    <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                                @elseif($setting->type === 'boolean')
                                    <select name="settings[{{ $setting->key }}]" class="form-select">
                                        <option value="1" @selected($setting->value == '1')>Yes</option>
                                        <option value="0" @selected($setting->value == '0')>No</option>
                                    </select>
                                @elseif($setting->type === 'number')
                                    <input type="number" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control">
                                @else
                                    <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="alert alert-info">No settings configured yet. Add some settings using the form on the right.</div>
            @endforelse

            @if($settings->count() > 0)
                <button class="btn btn-dark" type="submit">Save All Settings</button>
            @endif
        </form>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Add New Setting</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Key *</label>
                        <input type="text" name="key" class="form-control" placeholder="e.g. site_name" required>
                        <small class="text-muted">Use snake_case for setting keys</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Value</label>
                        <input type="text" name="value" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="boolean">Yes/No</option>
                            <option value="number">Number</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Group *</label>
                        <select name="group" class="form-select" required>
                            <option value="general">General</option>
                            <option value="store">Store</option>
                            <option value="shipping">Shipping</option>
                            <option value="payment">Payment</option>
                            <option value="email">Email</option>
                            <option value="seo">SEO</option>
                        </select>
                    </div>
                    <button class="btn btn-dark w-100" type="submit">Add Setting</button>
                </form>
            </div>
        </div>

        @if($settings->flatten()->count() > 0)
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Delete Settings</h5>
            </div>
            <div class="card-body">
                @foreach($settings->flatten() as $setting)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small>{{ $setting->key }}</small>
                        <form method="POST" action="{{ route('admin.settings.destroy', $setting) }}" onsubmit="return confirm('Delete this setting?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

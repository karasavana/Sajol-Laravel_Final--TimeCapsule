@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <h1 class="h3 mb-3">Create Time Capsule</h1>

    <form action="{{ route('capsules.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        @error('title')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        @error('description')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Open Date &amp; Time</label>
        <input type="datetime-local" name="open_date" class="form-control" value="{{ old('open_date') }}" required>
        @error('open_date')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary">Save Capsule</button>
      <a href="{{ route('capsules.index') }}" class="btn btn-link">Cancel</a>
    </form>
  </div>
</div>
@endsection

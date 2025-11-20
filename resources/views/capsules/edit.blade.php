@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <h1 class="h3 mb-3">Edit Time Capsule</h1>

    <form action="{{ route('capsules.update', $capsule) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $capsule->title) }}" required>
        @error('title')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $capsule->description) }}</textarea>
        @error('description')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Open Date &amp; Time</label>
        <input type="datetime-local" name="open_date" class="form-control" value="{{ old('open_date', $capsule->open_date->format('Y-m-d\TH:i')) }}" required>
        @error('open_date')
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary">Update Capsule</button>
      <a href="{{ route('capsules.show', $capsule) }}" class="btn btn-link">Cancel</a>
    </form>
  </div>
</div>
@endsection

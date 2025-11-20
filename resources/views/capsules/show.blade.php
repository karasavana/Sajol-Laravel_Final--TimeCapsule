@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h1 class="h4 mb-0">{{ $capsule->title }}</h1>
          <div>
            <a href="{{ route('capsules.edit', $capsule->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <a href="{{ route('capsules.index') }}" class="btn btn-sm btn-link">Back to list</a>
          </div>
        </div>

        <div class="mb-3">
          <strong>Open Date:</strong>
          <span class="badge bg-light text-dark border">{{ $capsule->open_date }}</span>
        </div>

        <div class="mb-0">
          <strong>Description:</strong>
          <p class="mb-0">{{ $capsule->description ?: 'No description provided.' }}</p>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Messages</h2>

        @if ($capsule->messages->isEmpty())
          <p class="text-muted mb-0">No messages have been added to this capsule yet.</p>
        @else
          <ul class="list-group">
            @foreach ($capsule->messages as $message)
              <li class="list-group-item">
                <div class="fw-semibold mb-1">{{ $message->sender_name }}</div>
                <div>{{ $message->content }}</div>
                <div class="text-muted small mt-1">{{ $message->created_at->format('M d, Y H:i') }}</div>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

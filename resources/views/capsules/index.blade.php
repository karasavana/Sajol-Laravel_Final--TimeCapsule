@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
  <div>
    <h1 class="h4 mb-0">All Capsules</h1>
    <p class="text-muted small mb-0">Manage your stored memories and their unlock dates.</p>
  </div>
  <a href="{{ route('capsules.create') }}" class="btn btn-success">
    + Create Capsule
  </a>
</div>

<div class="mb-3">
  <span class="badge rounded-pill bg-primary-subtle text-primary">
    {{ $capsules->count() }} total
  </span>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-0">
    <table class="table table-hover table-striped mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th scope="col">Title</th>
          <th scope="col" style="width: 160px;">Open Date</th>
          <th scope="col" style="width: 220px;" class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($capsules as $capsule)
          <tr>
            <td class="fw-semibold">{{ $capsule->title }}</td>
            <td>
              <span class="badge bg-light text-dark border">
                {{ $capsule->open_date }}
              </span>
            </td>
            <td class="text-end">
              <a class="btn btn-sm btn-primary me-1" href="{{ route('capsules.show', $capsule->id) }}">View</a>
              <a class="btn btn-sm btn-warning me-1" href="{{ route('capsules.edit', $capsule->id) }}">Edit</a>
              <form action="{{ route('capsules.destroy', $capsule->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this capsule?')">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="text-center text-muted py-4">No capsules yet. Create your first one!</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

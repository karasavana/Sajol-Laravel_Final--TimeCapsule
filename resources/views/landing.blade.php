@extends('layouts.app')

@section('content')
<div class="row justify-content-center mb-5">
  <div class="col-lg-10">
    <div class="tc-hero-shell text-center">
      <h1 class="display-4 fw-semibold mb-3">Bottle your memories for the future.</h1>
      <p class="lead mb-4">
        TimeCapsule lets you write messages, store moments, and choose the exact date when they
        unlock. 
      </p>

      <div class="d-flex justify-content-center gap-3 mb-4 flex-wrap">
        <a href="{{ route('capsules.create') }}" class="btn btn-light btn-lg px-4">Create a Capsule</a>
        <a href="{{ route('capsules.index') }}" class="btn btn-outline-light btn-lg px-4">Browse Capsules</a>
      </div>

    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-4">
    <div class="h-100 tc-section-card">
      <h2 class="h6 fw-semibold mb-2">Write to your future self</h2>
      <p class="small text-muted mb-0">Capture how you feel todayyour goals, fears, and dreamsand let your future self read it when the time is right.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="h-100 tc-section-card">
      <h2 class="h6 fw-semibold mb-2">Attach memories</h2>
      <p class="small text-muted mb-0">Store meaningful details like descriptions or notes with each capsule so every moment has context when it reopens.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="h-100 tc-section-card">
      <h2 class="h6 fw-semibold mb-2">Track your milestones</h2>
      <p class="small text-muted mb-0">Use capsules for yearly check-ins, life events, or class projects and see how much has changed over time.</p>
    </div>
  </div>
</div>
@endsection

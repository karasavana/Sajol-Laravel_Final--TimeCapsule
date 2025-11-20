@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <h1 class="h3 mb-3">About TimeCapsule</h1>
    <p class="text-muted">
      TimeCapsule is a simple web app for creating digital time capsules. You choose a title,
      write a message, set an open date, and store it. When that date arrives, you can open the
      capsule and read what past-you was thinking.
    </p>

    <h2 class="h5 mt-4">What you can do</h2>
    <ul class="text-muted">
      <li>Create capsules with a title, description, and unlock date.</li>
      <li>Edit or delete capsules as your plans change.</li>
      <li>Browse all of your upcoming capsules in one place.</li>
        </ul>

    </p>
  </div>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Capsule;
use Illuminate\Http\Request;

class CapsuleController extends Controller
{
    public function index()
    {
        $capsules = Capsule::with('messages')->get();
        return view('capsules.index', compact('capsules'));
    }

    public function create()
    {
        return view('capsules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'open_date' => 'required|date',
        ]);

        // Simple default user for this project; no auth system wired up.
        $data['user_id'] = 1;

        Capsule::create($data);

        return redirect()->route('capsules.index');
    }

    public function show(Capsule $capsule)
    {
        return view('capsules.show', compact('capsule'));
    }

    public function edit(Capsule $capsule)
    {
        return view('capsules.edit', compact('capsule'));
    }

    public function update(Request $request, Capsule $capsule)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'open_date' => 'required|date',
        ]);

        $capsule->update($data);

        return redirect()->route('capsules.index');
    }

    public function destroy(Capsule $capsule)
    {
        $capsule->delete();

        return redirect()->route('capsules.index');
    }
}

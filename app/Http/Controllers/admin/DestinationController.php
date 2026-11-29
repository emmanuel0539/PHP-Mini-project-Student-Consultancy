<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\admin\AdminController;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends AdminController
{
    public function index()
    {
        $this->data['destinations'] = Destination::latest()->get();

        return view('admin.destination.index', $this->data);
    }

    public function create()
    {
        return view('admin.destination.create', $this->data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $imagePath = $request->file('image')->store('destinations', 'public');

        Destination::create([
            'image' => $imagePath,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('destinations.index')->with('success', 'Destination added successfully');
    }

    public function edit($id)
    {
        $this->data['destination'] = Destination::findOrFail($id);

        return view('admin.destination.edit', $this->data);
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }

            $destination->image = $request->file('image')->store('destinations', 'public');
        }

        $destination->title = $request->title;
        $destination->description = $request->description;
        $destination->status = $request->status ?? 1;
        $destination->save();

        return redirect()->route('destinations.index')->with('success', 'Destination updated successfully');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()->back()->with('success', 'Destination deleted successfully');
    }
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\admin\AdminController;
use App\Models\HomeSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSliderController extends AdminController
{
    public function index()
    {
    $this->data['sliders'] = HomeSlider::latest()->get();

    return view('admin.home-slider.index', $this->data);
    }

    public function create()
        {
    return view('admin.home-slider.create', $this->data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'subtitle' => 'nullable|string|max:255',
            'heading' => 'nullable|string|max:255',
            'para1' => 'nullable|string',
            'para2' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        $imagePath = $request->file('image')->store('home-sliders', 'public');

        HomeSlider::create([
            'image' => $imagePath,
            'subtitle' => $request->subtitle,
            'heading' => $request->heading,
            'para1' => $request->para1,
            'para2' => $request->para2,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('home-sliders.index')->with('success', 'Slider added successfully');
    }

    public function edit($id)
{
    $this->data['slider'] = HomeSlider::findOrFail($id);

    return view('admin.home-slider.edit', $this->data);
}

public function update(Request $request, $id)
{
    $slider = HomeSlider::findOrFail($id);

    $request->validate([
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        'subtitle' => 'nullable|string|max:255',
        'heading' => 'nullable|string|max:255',
        'para1' => 'nullable|string',
        'para2' => 'nullable|string',
        'button_text' => 'nullable|string|max:255',
        'button_link' => 'nullable|string|max:255',
    ]);

    if ($request->hasFile('image')) {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->image = $request->file('image')->store('home-sliders', 'public');
    }

    $slider->subtitle = $request->subtitle;
    $slider->heading = $request->heading;
    $slider->para1 = $request->para1;
    $slider->para2 = $request->para2;
    $slider->button_text = $request->button_text;
    $slider->button_link = $request->button_link;
    $slider->save();

    return redirect()->route('home-sliders.index')->with('success', 'Slider updated successfully');
}

    public function destroy($id)
    {
        $slider = HomeSlider::findOrFail($id);

        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()->back()->with('success', 'Slider deleted successfully');
    }
}

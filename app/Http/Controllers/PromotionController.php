<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->paginate(10);
        return view('promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'image.required' => 'Gambar promosi wajib diupload',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'image.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        // Set default values
        $data = [
            'title' => $request->title ?? 'Promosi Banner ' . date('d/m/Y'),
            'description' => $request->description ?? 'Banner Promosi',
            'discount_type' => $request->discount_type ?? 'percentage',
            'discount_value' => $request->discount_value ?? 0,
            'start_date' => $request->start_date ?? date('Y-m-d'),
            'end_date' => $request->end_date ?? date('Y-m-d', strtotime('+30 days')),
            'is_active' => $request->is_active ?? true,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        Promotion::create($data);

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil ditambahkan!');
    }

    public function edit(Promotion $promotion)
    {
        return view('promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'nullable|boolean'
        ]);

        // Keep existing data, only update if provided
        $data = [
            'title' => $request->title ?? $promotion->title,
            'description' => $request->description ?? $promotion->description,
            'discount_type' => $request->discount_type ?? $promotion->discount_type,
            'discount_value' => $request->discount_value ?? $promotion->discount_value,
            'start_date' => $request->start_date ?? $promotion->start_date,
            'end_date' => $request->end_date ?? $promotion->end_date,
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        $promotion->update($data);

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil diupdate!');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }

        $promotion->delete();

        return redirect()->route('promotions.index')
            ->with('success', 'Promosi berhasil dihapus!');
    }
}
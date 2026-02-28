<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use Illuminate\Http\Request;

class PerfumeController extends Controller
{
    // عرض كل العطور
    public function index()
    {
        return Perfume::with('category')->get();
    }

    // عرض عطر واحد
    public function show($id)
    {
        return Perfume::with('category')->findOrFail($id);
    }

    // إضافة عطر جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image1')) {
            $data['image1'] = $request->file('image1')->store('perfumes', 'public');
        }

        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('perfumes', 'public');
        }

        if ($request->hasFile('image3')) {
            $data['image3'] = $request->file('image3')->store('perfumes', 'public');
        }

        $perfume = Perfume::create($data);

        return response()->json([
            'message' => 'Perfume created successfully',
            'perfume' => $perfume
        ], 201);
    }

    // تعديل عطر
    public function update(Request $request, $id)
    {
        $perfume = Perfume::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string|max:1000',
            'price' => 'sometimes|required|numeric',
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image1')) {
            $data['image1'] = $request->file('image1')->store('perfumes', 'public');
        }

        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('perfumes', 'public');
        }

        if ($request->hasFile('image3')) {
            $data['image3'] = $request->file('image3')->store('perfumes', 'public');
        }

        $perfume->update($data);

        return response()->json([
            'message' => 'Perfume updated successfully',
            'perfume' => $perfume
        ]);
    }

    // حذف عطر
    public function destroy($id)
    {
        $perfume = Perfume::findOrFail($id);
        $perfume->delete();

        return response()->json([
            'message' => 'Perfume deleted successfully'
        ]);
    }

    // البحث
    public function search($keyword)
    {
        $perfumes = Perfume::with('category')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('description', 'LIKE', "%{$keyword}%")
            ->get();

        return response()->json($perfumes);
    }
}
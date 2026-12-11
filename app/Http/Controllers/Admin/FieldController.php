<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $fields = Field::where('name', 'like', '%' . $search . '%')
            ->paginate(3)->withQueryString();

        return view('admin.fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fields.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('fields', 'public');
            if ($imagePath === false) {
                return back()
                    ->withErrors(['image' => 'Foto gagal diunggah.'])
                    ->withInput();
            }
            $validated['image'] = $imagePath;
        } else {
            $validated['image'] = null;
        }

        Field::create($validated);
        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Field $field)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Field $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Field $field)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldImage = $field->image;
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('fields', 'public');
            if ($imagePath === false) {
                return back()
                    ->withErrors(['image' => 'Foto gagal diunggah.'])
                    ->withInput();
            }
            $validated['image'] = $imagePath;
        } else {
            unset($validated['image']);
        }



        try {
            if (!$field->update($validated)) {
                throw new \RuntimeException('Update gagal.');
            }
        } catch (\Exception $e) {
            if ($imagePath && $imagePath !== $oldImage) {
                Storage::disk('public')->delete($imagePath);
            }

            report($e);

            return back()
                ->withErrors(['update' => 'Lapangan gagal diperbarui.'])
                ->withInput();
        }

        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $field->image
        ) {
            if (!Storage::disk('public')->delete($oldImage)) {
                report(new \RuntimeException(
                    'Gagal menghapus foto lama: ' . $oldImage
                ));
            }
        }

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Field $field)
    {
        if ($field->schedules()->exists()) {
            return redirect()->route('admin.fields.index')
                ->with('error', 'Lapangan masih memiliki jadwal.');
        }
        $field->delete();
        if ($field->image) {
            Storage::disk('public')->delete($field->image);
        }

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}

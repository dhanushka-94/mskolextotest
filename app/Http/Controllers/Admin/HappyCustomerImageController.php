<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HappyCustomerImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HappyCustomerImageController extends Controller
{
    /** Max upload size in kilobytes (500 KB). */
    private const MAX_KB = 500;

    public function index()
    {
        $images = HappyCustomerImage::ordered()->paginate(50);
        $activeCount = HappyCustomerImage::active()->count();
        $nextOrder = (int) HappyCustomerImage::max('order') + 1;

        return view('admin.happy-customers.index', compact('images', 'activeCount', 'nextOrder'));
    }

    public function create()
    {
        $nextOrder = (int) HappyCustomerImage::max('order') + 1;

        return view('admin.happy-customers.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'images' => 'required|array|min:1|max:50',
            'images.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:' . self::MAX_KB,
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'images.required' => 'Please select at least one image.',
            'images.max' => 'You can upload a maximum of 50 images at once.',
            'images.*.max' => 'Each image must be 500 KB or smaller.',
            'images.*.image' => 'Each file must be a valid image.',
            'images.*.mimes' => 'Allowed formats: JPG, JPEG, PNG, WEBP.',
        ]);

        // Extra per-file size messages (clearer for bulk)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid() && $file->getSize() > self::MAX_KB * 1024) {
                    $validator->after(function ($v) use ($file) {
                        $v->errors()->add(
                            'images',
                            $file->getClientOriginalName() . ' is over 500 KB (' . round($file->getSize() / 1024) . ' KB).'
                        );
                    });
                }
            }
        }

        if ($validator->fails()) {
            return redirect()->route('admin.happy-customers.index')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $startOrder = $request->filled('order')
                ? (int) $request->order
                : ((int) HappyCustomerImage::max('order') + 1);
            $isActive = $request->boolean('is_active', true);
            $created = 0;

            foreach ($request->file('images') as $offset => $file) {
                if ($file->getSize() > self::MAX_KB * 1024) {
                    continue;
                }

                $path = $this->storeUpload($file);

                HappyCustomerImage::create([
                    'title' => $request->title,
                    'alt_text' => $request->alt_text ?: 'Happy MSK Customer',
                    'image_path' => $path,
                    'storage_disk' => 'public',
                    'file_size' => $file->getSize(),
                    'order' => $startOrder + $offset,
                    'is_active' => $isActive,
                ]);
                $created++;
            }

            if ($created === 0) {
                return redirect()->route('admin.happy-customers.index')
                    ->with('error', 'No images were uploaded. Each file must be 500 KB or smaller.');
            }

            return redirect()->route('admin.happy-customers.index')
                ->with('success', $created === 1
                    ? '1 photo uploaded successfully!'
                    : "{$created} photos uploaded successfully (bulk)!");
        } catch (\Exception $e) {
            return redirect()->route('admin.happy-customers.index')
                ->with('error', 'Failed to upload: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(HappyCustomerImage $happyCustomerImage)
    {
        return view('admin.happy-customers.edit', [
            'image' => $happyCustomerImage,
        ]);
    }

    public function update(Request $request, HappyCustomerImage $happyCustomerImage)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:' . self::MAX_KB,
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ], [
            'image.max' => 'Image must be 500 KB or smaller.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $data = [
                'title' => $request->title,
                'alt_text' => $request->alt_text ?: 'Happy MSK Customer',
                'order' => $request->order ?? $happyCustomerImage->order,
                'is_active' => $request->has('is_active'),
            ];

            if ($request->hasFile('image')) {
                $happyCustomerImage->deleteImageFile();
                $file = $request->file('image');
                $data['image_path'] = $this->storeUpload($file);
                $data['storage_disk'] = 'public';
                $data['file_size'] = $file->getSize();
            }

            $happyCustomerImage->update($data);

            return redirect()->route('admin.happy-customers.index')
                ->with('success', 'Happy customer photo updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(HappyCustomerImage $happyCustomerImage)
    {
        try {
            $happyCustomerImage->deleteImageFile();
            $happyCustomerImage->delete();

            return redirect()->route('admin.happy-customers.index')
                ->with('success', 'Happy customer photo deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.happy-customers.index')
                ->with('error', 'Failed to delete: ' . $e->getMessage());
        }
    }

    public function toggle(HappyCustomerImage $happyCustomerImage)
    {
        $happyCustomerImage->update(['is_active' => !$happyCustomerImage->is_active]);

        return redirect()->route('admin.happy-customers.index')
            ->with('success', $happyCustomerImage->is_active ? 'Photo activated.' : 'Photo deactivated.');
    }

    private function storeUpload($file): string
    {
        $uploadPath = 'happy-customers/' . date('Y/m');
        if (!Storage::disk('public')->exists($uploadPath)) {
            Storage::disk('public')->makeDirectory($uploadPath);
        }

        $filename = time() . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());

        return $file->storeAs($uploadPath, $filename, 'public');
    }
}

@extends('admin.layout')

@section('title', 'Edit Happy Customer Photo')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Edit Happy Customer Photo</h1>
            <p class="text-gray-400 mt-1">Replace image must be 500 KB or smaller</p>
        </div>
        <a href="{{ route('admin.happy-customers.index') }}" class="text-gray-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </a>
    </div>

    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-gray-800 rounded-lg border border-gray-700 p-6">
        <form action="{{ route('admin.happy-customers.update', $image) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Current photo</label>
                @if($image->hasImage())
                    <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" class="w-48 h-48 object-cover rounded-lg border border-gray-600">
                @else
                    <p class="text-red-400 text-sm">File missing on disk</p>
                @endif
                <p class="mt-2 text-xs text-gray-500">
                    @if($image->file_size) {{ number_format($image->file_size / 1024, 1) }} KB · @endif
                    {{ $image->storage_disk }} · {{ $image->image_path }}
                </p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Replace image (optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#f59e0b] file:text-black file:font-semibold hover:file:bg-[#d97706]"
                       onchange="previewReplace(this)">
                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP · <strong class="text-[#f59e0b]">max 500 KB</strong></p>
                <div id="replacePreview" class="mt-3 hidden">
                    <img id="replaceImg" src="" alt="Preview" class="w-48 h-48 object-cover rounded-lg border border-gray-600">
                </div>
            </div>

            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $image->title) }}"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#f59e0b]">
            </div>

            <div class="mb-6">
                <label for="alt_text" class="block text-sm font-medium text-gray-300 mb-2">Alt text</label>
                <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', $image->alt_text) }}"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#f59e0b]">
            </div>

            <div class="mb-6">
                <label for="order" class="block text-sm font-medium text-gray-300 mb-2">Display order</label>
                <input type="number" id="order" name="order" value="{{ old('order', $image->order) }}" min="0"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#f59e0b]">
            </div>

            <div class="mb-8">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-600 text-[#f59e0b] focus:ring-[#f59e0b] bg-gray-700" {{ old('is_active', $image->is_active) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-300">Show on homepage</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-[#f59e0b] hover:bg-[#d97706] text-black font-semibold px-6 py-3 rounded-lg transition-colors">Save changes</button>
                <a href="{{ route('admin.happy-customers.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewReplace(input) {
    const box = document.getElementById('replacePreview');
    const img = document.getElementById('replaceImg');
    if (!input.files || !input.files[0]) {
        box.classList.add('hidden');
        return;
    }
    img.src = URL.createObjectURL(input.files[0]);
    box.classList.remove('hidden');
}
</script>
@endsection

@extends('admin.layout')

@section('title', 'Upload Happy Customers')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Upload Happy Customer Photos</h1>
            <p class="text-gray-400 mt-1">Each file must be 500 KB or smaller</p>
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
        <form action="{{ route('admin.happy-customers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Photos <span class="text-red-400">*</span>
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-600 border-dashed rounded-lg hover:border-[#f59e0b] transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-400 justify-center">
                            <label for="images" class="relative cursor-pointer bg-gray-700 rounded-md font-medium text-[#f59e0b] hover:text-[#d97706] px-3 py-1">
                                <span>Select images</span>
                                <input id="images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only" multiple required onchange="previewImages(this)">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">JPG, PNG, WEBP · <strong class="text-[#f59e0b]">max 500 KB each</strong> · multiple allowed</p>
                    </div>
                </div>
                <div id="imagePreview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3 hidden"></div>
            </div>

            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Title (optional, applied to all in this upload)</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-[#f59e0b]"
                       placeholder="e.g. December customers">
            </div>

            <div class="mb-6">
                <label for="alt_text" class="block text-sm font-medium text-gray-300 mb-2">Alt text (optional)</label>
                <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', 'Happy MSK Customer') }}"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-[#f59e0b]">
            </div>

            <div class="mb-6">
                <label for="order" class="block text-sm font-medium text-gray-300 mb-2">Starting order</label>
                <input type="number" id="order" name="order" value="{{ old('order', $nextOrder) }}" min="0"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-[#f59e0b]">
                <p class="mt-1 text-xs text-gray-500">Multiple uploads get order +1, +2, … from this value</p>
            </div>

            <div class="mb-8">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-600 text-[#f59e0b] focus:ring-[#f59e0b] bg-gray-700" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-300">Show on homepage</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-[#f59e0b] hover:bg-[#d97706] text-black font-semibold px-6 py-3 rounded-lg transition-colors">Upload</button>
                <a href="{{ route('admin.happy-customers.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImages(input) {
    const box = document.getElementById('imagePreview');
    box.innerHTML = '';
    if (!input.files || !input.files.length) {
        box.classList.add('hidden');
        return;
    }
    box.classList.remove('hidden');
    Array.from(input.files).forEach(file => {
        const kb = (file.size / 1024).toFixed(1);
        const over = file.size > 500 * 1024;
        const wrap = document.createElement('div');
        wrap.className = 'relative rounded-lg overflow-hidden border ' + (over ? 'border-red-500' : 'border-gray-600');
        const img = document.createElement('img');
        img.className = 'w-full h-28 object-cover';
        img.src = URL.createObjectURL(file);
        const label = document.createElement('div');
        label.className = 'absolute bottom-0 inset-x-0 bg-black/70 text-xs px-2 py-1 ' + (over ? 'text-red-400' : 'text-gray-300');
        label.textContent = kb + ' KB' + (over ? ' — too large' : '');
        wrap.appendChild(img);
        wrap.appendChild(label);
        box.appendChild(wrap);
    });
}
</script>
@endsection

@extends('admin.layout')

@section('title', 'Happy Customers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Happy Customers</h1>
            <p class="text-gray-400 mt-1">Homepage carousel photos · list view · bulk upload (max 500 KB each)</p>
        </div>
        <div class="text-sm text-gray-400">
            Total: <span class="text-white font-semibold">{{ $images->total() }}</span>
            · Active: <span class="text-green-400 font-semibold">{{ $activeCount }}</span>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-500/20 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="bg-red-500/20 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Bulk Upload -->
    <div class="bg-gray-800 rounded-lg border border-gray-700 p-5">
        <h2 class="text-lg font-semibold text-white mb-1">Bulk Upload</h2>
        <p class="text-sm text-gray-400 mb-4">Select multiple images. <span class="text-[#f59e0b] font-semibold">Each file must be 500 KB or smaller</span> (JPG / PNG / WEBP).</p>

        <form id="bulkUploadForm" action="{{ route('admin.happy-customers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="order" value="{{ $nextOrder }}">
            <input type="hidden" name="is_active" value="1">

            <div class="flex flex-col md:flex-row gap-4 md:items-end">
                <div class="flex-1">
                    <label for="images" class="block text-sm font-medium text-gray-300 mb-2">Images</label>
                    <input id="images"
                           name="images[]"
                           type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           multiple
                           required
                           class="block w-full text-sm text-gray-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-[#f59e0b] file:text-black file:font-semibold hover:file:bg-[#d97706] bg-gray-700 border border-gray-600 rounded-lg"
                           onchange="validateBulkImages(this)">
                </div>
                <div class="w-full md:w-56">
                    <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Title (optional)</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2.5 text-white text-sm focus:outline-none focus:border-[#f59e0b]"
                           placeholder="Batch title">
                </div>
                <button type="submit" id="bulkSubmitBtn"
                        class="bg-[#f59e0b] hover:bg-[#d97706] disabled:opacity-50 disabled:cursor-not-allowed text-black font-semibold px-6 py-2.5 rounded-lg transition-colors whitespace-nowrap">
                    Upload Selected
                </button>
            </div>

            <div id="bulkStatus" class="text-sm text-gray-400 hidden"></div>
            <div id="bulkPreview" class="hidden overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-400 border-b border-gray-700">
                            <th class="py-2 pr-4 font-medium">File</th>
                            <th class="py-2 pr-4 font-medium">Size</th>
                            <th class="py-2 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody id="bulkPreviewBody" class="text-gray-300"></tbody>
                </table>
            </div>
        </form>
    </div>

    <!-- List View -->
    <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-700 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white">Photo List</h2>
            <span class="text-xs text-gray-500">Showing {{ $images->firstItem() ?? 0 }}–{{ $images->lastItem() ?? 0 }} of {{ $images->total() }}</span>
        </div>

        @if($images->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-900/60">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Photo</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Title / Alt</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Order</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Size</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($images as $image)
                    <tr class="hover:bg-gray-700/30">
                        <td class="px-4 py-3">
                            <div class="w-14 h-14 rounded-lg overflow-hidden bg-gray-900 border border-gray-700 flex-shrink-0">
                                @if($image->hasImage())
                                    <img src="{{ $image->image_url }}" alt="{{ $image->alt_text ?? 'Happy customer' }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[10px] text-red-400">Missing</div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-white font-medium">{{ $image->title ?: 'Untitled' }}</div>
                            <div class="text-xs text-gray-500 truncate max-w-xs">{{ $image->alt_text ?: '—' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-300">{{ $image->order }}</td>
                        <td class="px-4 py-3 text-sm text-gray-300">
                            @if($image->file_size)
                                {{ number_format($image->file_size / 1024, 1) }} KB
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($image->is_active)
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-500/15 text-green-400">Active</span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-500/15 text-red-400">Hidden</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.happy-customers.edit', $image) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg">Edit</a>
                                <form action="{{ route('admin.happy-customers.toggle', $image) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="{{ $image->is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white text-xs font-medium px-3 py-1.5 rounded-lg">
                                        {{ $image->is_active ? 'Hide' : 'Show' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.happy-customers.destroy', $image) }}" method="POST" onsubmit="return confirm('Delete this photo permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-700">
            {{ $images->links() }}
        </div>
        @else
        <div class="p-10 text-center text-gray-400">
            No photos yet. Use bulk upload above to add some.
        </div>
        @endif
    </div>
</div>

<script>
const MAX_BYTES = 500 * 1024;

function validateBulkImages(input) {
    const status = document.getElementById('bulkStatus');
    const preview = document.getElementById('bulkPreview');
    const body = document.getElementById('bulkPreviewBody');
    const btn = document.getElementById('bulkSubmitBtn');
    body.innerHTML = '';

    if (!input.files || !input.files.length) {
        status.classList.add('hidden');
        preview.classList.add('hidden');
        btn.disabled = false;
        return;
    }

    let overLimit = 0;
    Array.from(input.files).forEach(file => {
        const tooBig = file.size > MAX_BYTES;
        if (tooBig) overLimit++;
        const tr = document.createElement('tr');
        tr.className = 'border-b border-gray-700/50';
        tr.innerHTML = `
            <td class="py-2 pr-4">${file.name}</td>
            <td class="py-2 pr-4">${(file.size / 1024).toFixed(1)} KB</td>
            <td class="py-2 ${tooBig ? 'text-red-400' : 'text-green-400'}">${tooBig ? 'Over 500 KB — will be rejected' : 'OK'}</td>
        `;
        body.appendChild(tr);
    });

    preview.classList.remove('hidden');
    status.classList.remove('hidden');

    if (overLimit > 0) {
        status.className = 'text-sm text-red-400';
        status.textContent = `${overLimit} file(s) are over 500 KB. Remove them or compress before uploading.`;
        btn.disabled = true;
    } else {
        status.className = 'text-sm text-green-400';
        status.textContent = `${input.files.length} file(s) ready · each under 500 KB`;
        btn.disabled = false;
    }
}

document.getElementById('bulkUploadForm').addEventListener('submit', function (e) {
    const input = document.getElementById('images');
    if (!input.files || !input.files.length) return;
    for (const file of input.files) {
        if (file.size > MAX_BYTES) {
            e.preventDefault();
            alert('Each image must be 500 KB or smaller. One or more selected files are too large.');
            return;
        }
    }
});
</script>
@endsection

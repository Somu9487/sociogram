@extends('layouts.app')

@section('content')
<div class="bg-card rounded-2xl p-6">
    <h2 class="text-2xl font-bold mb-4">Create new post</h2>

    <form method="POST" action="{{ route('Post.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Upload Area -->
        <div id="dropzone" class="border-2 border-dashed border-white/20 rounded-xl p-6 text-center cursor-pointer">
            <input type="file" name="media[]" multiple accept="image/*,video/*" class="hidden" id="fileInput">
            <p class="text-white/50">📸 Drag & drop or click to upload</p>

            <!-- Preview -->
            <div id="preview" class="grid grid-cols-3 gap-2 mt-4"></div>
        </div>

        <!-- Caption -->
        <textarea name="caption" rows="3" class="w-full mt-4 p-3 bg-black/30 rounded-xl" placeholder="Write a caption..."></textarea>

        <!-- Location -->
        <input type="text" name="location" class="w-full mt-3 p-3 bg-black/30 rounded-xl" placeholder="Location (optional)">

        <!-- Options -->
        <div class="flex gap-4 mt-4">
            <label><input type="checkbox" name="comments_disabled"> Disable comments</label>
            <label><input type="checkbox" name="like_count_hidden"> Hide like count</label>
        </div>

        <!-- Submit -->
        <button type="submit" class="bg-purple-600 w-full p-3 rounded-xl mt-6">
            Share
        </button>
    </form>
</div>

<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');

    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', e => e.preventDefault());
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        fileInput.files = e.dataTransfer.files;
        previewFiles(fileInput.files);
    });
    fileInput.addEventListener('change', () => previewFiles(fileInput.files));

    function previewFiles(files) {
        const preview = document.getElementById('preview');
        preview.innerHTML = '';
        for(let file of files) {
            const url = URL.createObjectURL(file);
            const img = document.createElement('img');
            img.src = url;
            img.className = 'rounded-lg h-24 w-full object-cover';
            preview.appendChild(img);
        }
    }
</script>
@endsection

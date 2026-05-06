@extends('layouts.app')

@section('content')
<style>
/* ---------- PREMIUM ENHANCEMENTS ---------- */
.edit-card {
    background: var(--surface);
    backdrop-filter: blur(20px);
    border-radius: 32px;
    border: 1px solid var(--border);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}
.edit-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.edit-header {
    background: linear-gradient(135deg, rgba(131,58,180,0.08), rgba(253,29,29,0.04));
    border-bottom: 1px solid var(--border);
    padding: 1.5rem 2rem;
}

.edit-title {
    font-size: 1.75rem;
    font-weight: 800;
    background: var(--grad-primary);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
}

.edit-sub {
    font-size: 0.875rem;
    color: var(--text-tertiary);
    margin-top: 0.25rem;
}

/* Avatar ring + hover effects */
.avatar-upload {
    position: relative;
    width: 96px;
    height: 96px;
}
.avatar-preview {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid transparent;
    background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045) border-box;
    -webkit-mask:
        linear-gradient(#fff 0 0) padding-box,
        linear-gradient(#fff 0 0);
    mask:
        linear-gradient(#fff 0 0) padding-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    transition: all 0.25s;
}
.avatar-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    cursor: pointer;
    backdrop-filter: blur(4px);
}
.avatar-upload:hover .avatar-overlay {
    opacity: 1;
}
.avatar-upload:hover .avatar-preview {
    transform: scale(1.02);
}

/* Premium input group */
.input-group {
    margin-bottom: 1.5rem;
}
.input-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-tertiary);
    margin-bottom: 0.5rem;
}
.sg-input-premium {
    width: 100%;
    background: var(--input-bg);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 14px 18px;
    font-size: 0.95rem;
    color: var(--text);
    transition: all 0.2s;
    outline: none;
}
.sg-input-premium:focus {
    border-color: #c13fd4;
    box-shadow: 0 0 0 3px rgba(193,63,212,0.2);
    background: var(--surface-strong);
}
.sg-input-premium::placeholder {
    color: var(--text-tertiary);
    font-weight: 400;
}

/* Textarea */
textarea.sg-input-premium {
    resize: vertical;
    min-height: 100px;
}

/* Character counter */
.char-counter {
    text-align: right;
    font-size: 0.7rem;
    color: var(--text-tertiary);
    margin-top: 0.3rem;
}
.char-counter.warning {
    color: #f97316;
}
.char-counter.danger {
    color: #ef4444;
}

/* Radio group premium */
.radio-group {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}
.radio-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    padding: 0.5rem 1rem;
    background: var(--input-bg);
    border-radius: 40px;
    transition: 0.2s;
}
.radio-option:hover {
    background: var(--hover-bg);
}
.radio-option input {
    accent-color: #c13fd4;
    width: 18px;
    height: 18px;
}
.radio-option span {
    font-size: 0.9rem;
}

/* Premium toggle (Instagram style) */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 56px;
    height: 30px;
}
.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #a0a0c0;
    transition: 0.3s;
    border-radius: 34px;
}
.toggle-slider:before {
    position: absolute;
    content: "";
    height: 26px;
    width: 26px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}
input:checked + .toggle-slider {
    background: linear-gradient(95deg, #833ab4, #fd1d1d);
}
input:checked + .toggle-slider:before {
    transform: translateX(26px);
}

/* Buttons */
.btn-gradient {
    background: linear-gradient(95deg, #833ab4, #fd1d1d, #fcb045);
    background-size: 200% auto;
    transition: 0.3s;
    border: none;
    padding: 14px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 1rem;
    color: white;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-gradient:hover {
    background-position: right center;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(131,58,180,0.4);
}
.btn-outline {
    background: transparent;
    border: 1.5px solid var(--border);
    border-radius: 40px;
    padding: 14px;
    font-weight: 600;
    text-align: center;
    color: var(--text);
    transition: 0.2s;
}
.btn-outline:hover {
    background: var(--hover-bg);
    border-color: var(--text-secondary);
}
</style>

<div class="max-w-2xl mx-auto pt-6 pb-16 px-4">
    <div class="edit-card">
        {{-- Header --}}
        <div class="edit-header">
            <div class="edit-title">
                <i class="fas fa-user-astronaut"></i> Edit Profile
            </div>
            <div class="edit-sub">Customize how you appear to the world</div>
        </div>

        <form method="POST" action="{{ route('Profile.update') }}" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Avatar Section --}}
            <div class="flex items-center flex-wrap gap-6 pb-2 border-b border-dashed border-gray-200 dark:border-gray-700">
                <div class="avatar-upload">
                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=833ab4&color=fff&name='.urlencode(auth()->user()->username) }}"
                         id="avatarPreview"
                         class="avatar-preview">
                    <label for="avatarInput" class="avatar-overlay">
                        <i class="fas fa-camera text-white text-2xl"></i>
                    </label>
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                </div>
                <div>
                    <p class="text-lg font-bold">{{ auth()->user()->username }}</p>
                    <p class="text-sm text-gray-500">High‑quality JPG or PNG (max 5MB)</p>
                    <label for="avatarInput" class="text-sm text-purple-500 font-semibold cursor-pointer mt-1 inline-block hover:underline">Change photo</label>
                </div>
            </div>

            {{-- Username --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-at mr-1"></i> USERNAME</label>
                <input type="text" name="username"
                       value="{{ old('username', auth()->user()->username) }}"
                       class="sg-input-premium"
                       placeholder="username">
                @error('username')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Name --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-user mr-1"></i> FULL NAME</label>
                <input type="text" name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       class="sg-input-premium"
                       placeholder="Your full name">
            </div>

            {{-- Bio with live counter --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-quote-left mr-1"></i> BIO</label>
                <textarea name="bio" id="bioInput" rows="3" class="sg-input-premium" placeholder="Tell your story...">{{ old('bio', auth()->user()->bio) }}</textarea>
                <div class="char-counter" id="bioCounter">0 / 150</div>
            </div>

            {{-- Email --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-envelope mr-1"></i> EMAIL</label>
                <input type="email" name="email"
                       value="{{ old('email', auth()->user()->email ?? '') }}"
                       class="sg-input-premium"
                       placeholder="your@email.com">
            </div>

            {{-- Website --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-link mr-1"></i> WEBSITE</label>
                <input type="url" name="website"
                       value="{{ old('website', auth()->user()->website) }}"
                       class="sg-input-premium"
                       placeholder="https://yourportfolio.com">
            </div>

            {{-- Gender --}}
            <div class="input-group">
                <label class="input-label"><i class="fas fa-venus-mars mr-1"></i> GENDER</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="gender" value="male" {{ old('gender', auth()->user()->gender) == 'male' ? 'checked' : '' }}>
                        <span>Male</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="gender" value="female" {{ old('gender', auth()->user()->gender) == 'female' ? 'checked' : '' }}>
                        <span>Female</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="gender" value="other" {{ old('gender', auth()->user()->gender) == 'other' ? 'checked' : '' }}>
                        <span>Other</span>
                    </label>
                </div>
            </div>

            {{-- Private Account Toggle --}}
            <div class="flex items-center justify-between py-3 border-t border-dashed border-gray-200 dark:border-gray-700 pt-4">
                <div>
                    <p class="font-semibold flex items-center gap-2">
                        <i class="fas fa-lock text-purple-500"></i> Private Account
                    </p>
                    <p class="text-xs text-gray-400">Only approved followers can see your posts and stories</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" name="is_private" value="1"
                        {{ auth()->user()->is_private ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-gradient flex-1">
                    <i class="fas fa-check-circle"></i> Save Changes
                </button>
                <a href="{{ route('profile.show', auth()->user()->username) }}"
                   class="btn-outline flex-1">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Avatar preview
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

// Bio character counter (150 limit)
const bioTextarea = document.getElementById('bioInput');
const bioCounter = document.getElementById('bioCounter');

function updateBioCounter() {
    let len = bioTextarea.value.length;
    bioCounter.innerText = `${len} / 150`;
    if (len >= 140) bioCounter.classList.add('warning');
    if (len >= 150) bioCounter.classList.add('danger');
    if (len < 140) bioCounter.classList.remove('warning', 'danger');
    if (len > 150) bioTextarea.value = bioTextarea.value.substring(0, 150);
}
if (bioTextarea) {
    bioTextarea.addEventListener('input', updateBioCounter);
    updateBioCounter();
}
</script>
@endsection

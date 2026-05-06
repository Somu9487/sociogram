import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Like button handler
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        let postId = this.dataset.post;
        let method = this.classList.contains('liked') ? 'DELETE' : 'POST';
        await fetch(`/post/${postId}/like`, {
            method: method,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        this.classList.toggle('liked');
        // Update like count if needed
    });
});

// Bookmark button handler
document.querySelectorAll('.bookmark-btn').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        let postId = this.dataset.post;
        await fetch(`/post/${postId}/bookmark`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        this.innerText = this.innerText === '🔖' ? '📌' : '🔖';
    });
});



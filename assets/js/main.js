// Toggle favorite via AJAX
function toggleFavorite(btn, propertyId) {
    fetch('toggle-favorite.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'property_id=' + encodeURIComponent(propertyId)
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'login_required') {
            window.location.href = 'auth/login.php';
            return;
        }
        if (data.status === 'added') {
            btn.classList.add('active');
        } else if (data.status === 'removed') {
            btn.classList.remove('active');
        }
    })
    .catch(() => alert('Something went wrong. Please try again.'));
}

// Auto-scroll chat window to bottom on load
document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('chatBox');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
});

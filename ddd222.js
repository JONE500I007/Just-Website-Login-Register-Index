document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const uploadBtn = document.getElementById('uploadBtn');
    const deleteBtn = document.getElementById('deleteBtn');
    const profileImg = document.getElementById('profileImg');

    uploadBtn.addEventListener('click', function() {
        // Simulating file upload
        alert('File upload functionality would be implemented here.');
    });

    deleteBtn.addEventListener('click', function() {
        profileImg.src = 'image/Tor444.png';
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        // Here you would typically send the form data to a server
        alert('Form submitted! In a real application, this data would be saved.');
    });
});
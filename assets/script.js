document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-like, .btn-save').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            const action = button.dataset.action;
            const forumId = button.dataset.id;
            const formData = new FormData();
            formData.append('action', action);
            formData.append('forum_id', forumId);
            fetch(window.location.pathname, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (action === 'like') {
                            document.querySelector('#likeCount').textContent = data.likes;
                            button.classList.toggle('btn-success', data.status === 'liked');
                            button.textContent = data.status === 'liked' ? 'Disukai' : 'Suka';
                        }
                        if (action === 'save') {
                            button.classList.toggle('btn-warning', data.status === 'saved');
                            button.textContent = data.status === 'saved' ? 'Tersimpan' : 'Simpan';
                        }
                        Swal.fire({
                            icon: 'success',
                            title: data.message,
                            toast: true,
                            position: 'top-end',
                            timer: 1400,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: data.message,
                            toast: true,
                            position: 'top-end',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    }
                });
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const searchHint = document.getElementById('searchHint');

    if (searchInput && searchHint) {
        searchInput.addEventListener('input', function () {
            if (searchInput.value.trim().length > 0) {
                searchHint.textContent = 'Tekan tombol Cari untuk memfilter data berdasarkan keyword.';
            } else {
                searchHint.textContent = 'Ketik judul, genre, atau platform untuk mencari data.';
            }
        });
    }

    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm('Yakin ingin menghapus game ini? Data genre, platform, dan review terkait akan ikut terhapus.');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    const gameForm = document.getElementById('gameForm');
    if (gameForm) {
        gameForm.addEventListener('submit', function (event) {
            if (!validateGameForm(gameForm)) {
                event.preventDefault();
            }
        });
    }

    const editGameForm = document.getElementById('editGameForm');
    if (editGameForm) {
        editGameForm.addEventListener('submit', function (event) {
            if (!validateGameForm(editGameForm)) {
                event.preventDefault();
                return;
            }

            const confirmed = confirm('Simpan perubahan data game ini?');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    }

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            clearErrors(loginForm);
            const username = loginForm.querySelector('#username_or_email');
            const password = loginForm.querySelector('#password');
            let valid = true;

            if (!username.value.trim()) {
                showError(loginForm, 'username_or_email', 'Username atau email wajib diisi.');
                valid = false;
            }
            if (!password.value.trim()) {
                showError(loginForm, 'password', 'Password wajib diisi.');
                valid = false;
            }
            if (!valid) event.preventDefault();
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            clearErrors(registerForm);
            const username = registerForm.querySelector('#username');
            const email = registerForm.querySelector('#email');
            const password = registerForm.querySelector('#password');
            const passwordConfirm = registerForm.querySelector('#password_confirm');
            let valid = true;

            if (username.value.trim().length < 3) {
                showError(registerForm, 'username', 'Username minimal 3 karakter.');
                valid = false;
            }
            if (!email.value.includes('@')) {
                showError(registerForm, 'email', 'Email harus valid.');
                valid = false;
            }
            if (password.value.length < 6) {
                showError(registerForm, 'password', 'Password minimal 6 karakter.');
                valid = false;
            }
            if (password.value !== passwordConfirm.value) {
                showError(registerForm, 'password_confirm', 'Konfirmasi password tidak sama.');
                valid = false;
            }
            if (!valid) event.preventDefault();
        });
    }

    const reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function (event) {
            clearErrors(reviewForm);
            const status = reviewForm.querySelector('#status');
            const rating = reviewForm.querySelector('#rating');
            const reviewText = reviewForm.querySelector('#review_text');
            const ratingValue = Number(rating.value);
            const hasReviewInput = rating.value.trim() !== '' || reviewText.value.trim() !== '';
            let valid = true;

            if (!status.value) {
                showError(reviewForm, 'status', 'Pilih status game terlebih dahulu.');
                valid = false;
            }
            if (hasReviewInput) {
                if (!rating.value || ratingValue < 1 || ratingValue > 10) {
                    showError(reviewForm, 'rating', 'Rating harus berada di antara 1 sampai 10.');
                    valid = false;
                }
                if (reviewText.value.trim().length < 10) {
                    showError(reviewForm, 'review_text', 'Review minimal 10 karakter.');
                    valid = false;
                }
            }
            if (!valid) event.preventDefault();
        });
    }

    const resetFormBtn = document.getElementById('resetFormBtn');
    if (resetFormBtn && gameForm) {
        resetFormBtn.addEventListener('click', function () {
            setTimeout(function () {
                clearErrors(gameForm);
            }, 0);
        });
    }
});

function validateGameForm(form) {
    clearErrors(form);

    const title = form.querySelector('#title');
    const description = form.querySelector('#description');
    const genres = form.querySelectorAll('input[name="genres[]"]:checked');
    const platforms = form.querySelectorAll('input[name="platforms[]"]:checked');
    let valid = true;

    if (!title.value.trim() || title.value.trim().length < 2) {
        showError(form, 'title', 'Judul game minimal 2 karakter.');
        valid = false;
    }

    if (!description.value.trim() || description.value.trim().length < 10) {
        showError(form, 'description', 'Deskripsi minimal 10 karakter.');
        valid = false;
    }

    if (genres.length === 0) {
        showError(form, 'genres', 'Pilih minimal satu genre.');
        valid = false;
    }

    if (platforms.length === 0) {
        showError(form, 'platforms', 'Pilih minimal satu platform.');
        valid = false;
    }

    return valid;
}

function clearErrors(form) {
    form.querySelectorAll('.invalid-feedback-custom').forEach(function (element) {
        element.textContent = '';
    });
}

function showError(form, fieldName, message) {
    const target = form.querySelector('[data-error-for="' + fieldName + '"]');
    if (target) {
        target.textContent = message;
    }
}

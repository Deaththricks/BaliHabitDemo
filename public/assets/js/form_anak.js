(function () {
    'use strict';

    const errorIds = {
        name: 'err-name',
        birth_date: 'err-birth_date',
        gender: 'err-gender',
        photo: 'err-photo'
    };

    function showError(field, message) {
        const element = document.getElementById(errorIds[field]);

        if (element) {
            element.textContent = message;
            element.classList.remove('hidden');
        }
    }

    function clearError(field) {
        const element = document.getElementById(errorIds[field]);

        if (element) {
            element.textContent = '';
            element.classList.add('hidden');
        }
    }

    function validateChildForm(form) {
        if (!form) return false;

        Object.keys(errorIds).forEach(clearError);

        let isValid = true;

        // Validasi nama anak
        const nameInput = form.querySelector('[name="name"]');
        const name = nameInput ? nameInput.value.trim() : '';

        if (!name) {
            showError('name', 'Nama anak wajib diisi.');
            isValid = false;
        } else if (name.length > 100) {
            showError('name', 'Nama anak maksimal 100 karakter.');
            isValid = false;
        }

        // Validasi tanggal lahir
        const birthInput = form.querySelector('[name="birth_date"]');
        const birthDate = birthInput ? birthInput.value : '';

        if (!birthDate) {
            showError('birth_date', 'Tanggal lahir wajib diisi.');
            isValid = false;
        } else if (birthInput.max && birthDate > birthInput.max) {
            showError('birth_date', 'Tanggal lahir tidak boleh melewati hari ini.');
            isValid = false;
        }

        // Validasi jenis kelamin
        const genderInput = form.querySelector('[name="gender"]:checked');

        if (!genderInput) {
            showError('gender', 'Pilih jenis kelamin anak.');
            isValid = false;
        }

        // Validasi foto (opsional, maksimal 2 MB)
        const photoInput = document.getElementById('fotoInput');
        const photo = photoInput && photoInput.files
            ? photoInput.files[0]
            : null;

        if (photo) {
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            const extensionAllowed = /\.(jpe?g|png|webp)$/i.test(photo.name);
            const typeAllowed = !photo.type || allowedTypes.includes(photo.type);

            if (!extensionAllowed || !typeAllowed) {
                showError('photo', 'Foto harus berformat JPG, PNG, atau WEBP.');
                isValid = false;
            } else if (photo.size > 2 * 1024 * 1024) {
                showError('photo', 'Ukuran foto maksimal 2 MB.');
                isValid = false;
            }
        }

        return isValid;
    }

    // Jadikan fungsi dapat dipanggil oleh tombol pada Blade.
    window.validateChildForm = validateChildForm;

    // Hapus pesan error ketika pengguna mulai memperbaiki input.
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formEditAnak');

        if (!form) return;

        const nameInput = form.querySelector('[name="name"]');
        const birthInput = form.querySelector('[name="birth_date"]');
        const genderInputs = form.querySelectorAll('[name="gender"]');
        const photoInput = document.getElementById('fotoInput');

        if (nameInput) {
            nameInput.addEventListener('input', () => clearError('name'));
        }

        if (birthInput) {
            birthInput.addEventListener('change', () => clearError('birth_date'));
        }

        genderInputs.forEach(input => {
            input.addEventListener('change', () => clearError('gender'));
        });

        if (photoInput) {
            photoInput.addEventListener('change', () => clearError('photo'));
        }
    });
})();

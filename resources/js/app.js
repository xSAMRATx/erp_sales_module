import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import './sale-form';

window.Alpine = Alpine;
Alpine.start();

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        if (form.dataset.confirmed) return;
        event.preventDefault();

        const result = await Swal.fire({
            title: form.dataset.confirm,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, delete',
        });

        if (result.isConfirmed) {
            form.dataset.confirmed = '1';
            form.requestSubmit();
        }
    });
});

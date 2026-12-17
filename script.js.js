document.addEventListener('DOMContentLoaded', () => {
    const addForms = document.querySelectorAll('.add-form');

    addForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const button = form.querySelector('button');
            const originalText = button.innerText;

            button.innerText = 'Добавлено ✓';
            button.style.background = '#00e5ff';
            button.style.color = '#051018';

            const formData = new FormData(form);

            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const cartBadge = document.querySelector('.cart-count');
                    if (cartBadge) {
                        cartBadge.innerText = data.cart_count;
                        cartBadge.style.animation = 'none';
                        cartBadge.offsetHeight;
                        cartBadge.style.animation = 'cartPulse 0.5s ease-in-out';
                    }

                    showToast('Запчасть добавлена в предзаказ');

                    setTimeout(() => {
                        button.innerText = originalText;
                        button.style.background = '';
                        button.style.color = '';
                    }, 1500);
                } else {
                    showToast(data.message || 'Ошибка добавления', true);
                    button.innerText = originalText;
                    button.style.background = '';
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                button.innerText = originalText;
                button.style.background = '';
            });
        });
    });

    function showToast(message, isError = false) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'toast';
        if (isError) {
            toast.style.borderColor = '#ff4d6d';
            toast.style.boxShadow = '0 0 30px rgba(255,77,109,0.35)';
        }

        toast.innerHTML = `<span class="toast-icon" style="color: ${isError ? '#ff4d6d' : '#00e5ff'}">${isError ? '✕' : '✓'}</span> ${message}`;

        container.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
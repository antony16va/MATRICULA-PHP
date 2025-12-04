document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[name="forma"]');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const usuario = document.getElementById('usuario').value;
            const password = document.getElementById('password').value;

            if (!usuario || !password) {
                alert('Por favor complete todos los campos');
                return;
            }

            const formData = new FormData();
            formData.append('usuario', usuario);
            formData.append('password', password);

            fetch('../controllers/AuthController.php?action=login', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                }
                return response.text();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al iniciar sesión');
            });
        });
    }
});

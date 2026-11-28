// Ver imagen de perfil en grande
        function verImagenGrande(src) {
            const modal = new bootstrap.Modal(document.getElementById('modalImagenGrande'));
            document.getElementById('imagenGrande').src = src;
            modal.show();
        }

        // Toggle menu de opciones de avatar
        function toggleAvatarOptions() {
            const menu = document.getElementById('avatarOptions');
            menu.classList.toggle('show');
        }

        // Cierra el menu al hacer click fuera
        document.addEventListener('click', function(e) {
            const container = document.querySelector('.profile-avatar-container');
            const menu = document.getElementById('avatarOptions');
            if (container && !container.contains(e.target)) {
                menu.classList.remove('show');
            }
        });

        // Seleccionar nueva imagen
        function seleccionarImagen() {
            document.getElementById('inputImagen').click();
            document.getElementById('avatarOptions').classList.remove('show');
        }

        // Subir imagen SIN recargar la página
        function subirImagen(input) {
            if (input.files && input.files[0]) {
                const formData = new FormData();
                formData.append('img_usuario', input.files[0]);

                fetch('index.php?url=perfil&action=modificarImagen', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Imagen actualizada',
                            text: data.msj,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // modificar la imagen del perfil
                        const nuevaRuta = data.imagen + '?' + new Date().getTime();
                        document.getElementById('imagenPerfil').src = nuevaRuta;

                        // modificar la imagen del header
                        const headerImg = document.getElementById('headerAvatarImg');
                        if (headerImg) headerImg.src = nuevaRuta;
                        
                        // modificar la sesión en el controlador ya se hizo
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.msj || 'Error desconocido'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al subir la imagen: ' + error.message
                    });
                });
            }
        }

        // Eliminar imagen SIN recargar la página
        function eliminarImagen() {
            document.getElementById('avatarOptions').classList.remove('show');

            Swal.fire({
                title: 'Eliminar imagen?',
                text: 'Se eliminara tu foto de perfil',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#cc1d1d',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Si, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('index.php?url=perfil&action=eliminarImagen', {
                        method: 'POST'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Imagen eliminada',
                                text: data.msj,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            
                            const defaultImg = 'assets/img/perfiles/default.png';
                            const timestamp = '?' + new Date().getTime();
                            
                            // modificar la imagen del perfil
                            document.getElementById('imagenPerfil').src = defaultImg + timestamp;

                            // modificar la imagen del header
                            const headerImg = document.getElementById('headerAvatarImg');
                            if (headerImg) headerImg.src = defaultImg + timestamp;

                            // Ocultar opción de eliminar
                            const deleteOption = document.querySelector('.delete-option');
                            if (deleteOption) deleteOption.style.display = 'none';
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.msj
                            });
                        }
                    });
                }
            });
        }

        // Abrir modal de contrasena
        function abrirModalPassword() {
            const modal = new bootstrap.Modal(document.getElementById('modalPassword'));
            modal.show();
        }

        // Abrir modal de correo
        function abrirModalEmail() {
            const modal = new bootstrap.Modal(document.getElementById('modalEmail'));
            modal.show();
        }

        // Toggle mostrar/ocultar contrasena
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Cambiar correo
        const formEmail = document.getElementById('formCambiarEmail');
        if (formEmail) formEmail.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('index.php?url=perfil&action=cambiarEmail', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Correo actualizado',
                        text: data.msj,
                        timer: 1600,
                        showConfirmButton: false
                    });
                    bootstrap.Modal.getInstance(document.getElementById('modalEmail')).hide();
                    this.reset();
                    // refresca la vista para mostrar el correo nuevo
                    setTimeout(() => location.reload(), 1600);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.msj
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al cambiar el correo'
                });
            });
        });

        // Cambiar contrasena
        document.getElementById('formCambiarPassword').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('index.php?url=perfil&action=cambiarPassword', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Contrasena cambiada',
                        text: data.msj,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    bootstrap.Modal.getInstance(document.getElementById('modalPassword')).hide();
                    this.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.msj
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al cambiar la contrasena'
                });
            });
        });

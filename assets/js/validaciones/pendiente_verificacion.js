const btn = document.getElementById('resendBtn');
const cdEl = document.getElementById('resend-cooldown');
const txtEl = document.getElementById('resendText');
const iconEl = document.getElementById('resendIcon');
const COOLDOWN = 60;
let cdInterval = null;

        function startCooldown(from) {
            let secs = from ?? COOLDOWN;
            btn.disabled = true;
            iconEl.className = 'fa fa-clock';
            txtEl.textContent = 'Reenviar en ' + secs + 's';
            cdEl.style.display = 'none';

            // guardar timestamp en sessionStorage para sobrevivir recargas
            sessionStorage.setItem('resendCooldownEnd', Date.now() + secs * 1000);

            if (cdInterval) clearInterval(cdInterval);
            cdInterval = setInterval(function () {
                secs--;
                txtEl.textContent = 'Reenviar en ' + secs + 's';
                if (secs <= 0) {
                    clearInterval(cdInterval);
                    btn.disabled = false;
                    iconEl.className = 'fa fa-paper-plane';
                    txtEl.textContent = 'Reenviar correo';
                    sessionStorage.removeItem('resendCooldownEnd');
                }
            }, 1000);
        }

        // Restaurar cooldown si la página se recargó durante el contador
        (function () {
            const end = parseInt(sessionStorage.getItem('resendCooldownEnd') || '0');
            const remaining = Math.floor((end - Date.now()) / 1000);
            if (remaining > 0) startCooldown(remaining);
        })();

        document.getElementById('resendForm').addEventListener('submit', function () {
            startCooldown();
        });
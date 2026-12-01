    <footer class="pie">
        <div class="pie__interior">
            <p class="pie__marca">Doggies en Acción 234</p>
            <p>Proyecto Huellitas de Luz, CBTis 234</p>
            <nav aria-label="Enlaces del pie">
                <a href="<?= e($rutaBase ?? '') ?>perros.php">Perritos</a>
                <a href="<?= e($rutaBase ?? '') ?>adoptar/como_adoptar.php">Cómo adoptar</a>
                <a href="<?= e($rutaBase ?? '') ?>voluntariado.php">Ser voluntario</a>
                <a href="<?= e($rutaBase ?? '') ?>donar.php">Donar</a>
                <a href="<?= e($rutaBase ?? '') ?>login/registro.php">Crear cuenta</a>
            </nav>
            <a class="enlace-admin" href="<?= e($rutaBase ?? '') ?>admin/index.php">Acceso de administración</a>
        </div>
    </footer>
    <script>
        (function () {
            var boton = document.querySelector('.menu-boton');
            var menu = document.getElementById('menu-principal');
            if (!boton || !menu) {
                return;
            }

            function alternar(abierto) {
                boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
                menu.classList.toggle('menu--abierto', abierto);
            }

            boton.addEventListener('click', function () {
                alternar(boton.getAttribute('aria-expanded') !== 'true');
            });
            document.addEventListener('click', function (evento) {
                if (!menu.contains(evento.target) && !boton.contains(evento.target)) {
                    alternar(false);
                }
            });
            document.addEventListener('keydown', function (evento) {
                if (evento.key === 'Escape') {
                    alternar(false);
                    boton.focus();
                }
            });
            menu.addEventListener('click', function (evento) {
                if (evento.target.closest('a')) {
                    alternar(false);
                }
            });
        })();
    </script>
</body>
</html>

<?php
// Instalador oficial de Composer
copy('https://getcomposer.org/installer', 'composer-setup.php');

// Verificar el hash del instalador
$hash = hash_file('SHA384', 'composer-setup.php');
if ($hash !== '48e28c1bb504386216ed3b25a9da42a3125e54c4d12bbf15b14335a69f822cbaaf43ef25d4f2295e05f19f9b3d44c0c1') {
    unlink('composer-setup.php');
    throw new RuntimeException('El hash del instalador no es válido.');
}

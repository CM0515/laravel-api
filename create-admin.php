#!/usr/bin/env php
<?php

/**
 * Script para crear un usuario administrador rápidamente
 * Uso: php create-admin.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "\n";
echo "=================================================\n";
echo "  CREAR USUARIO ADMINISTRADOR\n";
echo "=================================================\n\n";

// Nombre
echo "Ingresa el nombre (default: Admin): ";
$name = trim(fgets(STDIN)) ?: 'Admin';

// Email
echo "Ingresa el email (default: admin@example.com): ";
$email = trim(fgets(STDIN)) ?: 'admin@example.com';

// Verificar si el email ya existe
if (User::where('email', $email)->exists()) {
    echo "\n❌ Error: El email '$email' ya está registrado.\n\n";
    exit(1);
}

// Contraseña
echo "Ingresa la contraseña (default: password): ";
system('stty -echo');
$password = trim(fgets(STDIN)) ?: 'password';
system('stty echo');
echo "\n";

// Confirmación
echo "\n¿Deseas crear este usuario?\n";
echo "  Nombre: $name\n";
echo "  Email: $email\n";
echo "  Contraseña: " . str_repeat('*', strlen($password)) . "\n";
echo "\nEscribe 'si' para confirmar: ";

$confirm = trim(fgets(STDIN));

if (strtolower($confirm) !== 'si') {
    echo "\n❌ Operación cancelada.\n\n";
    exit(1);
}

try {
    $user = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);

    echo "\n✅ Usuario creado exitosamente!\n";
    echo "  ID: {$user->id}\n";
    echo "  Nombre: {$user->name}\n";
    echo "  Email: {$user->email}\n";
    echo "  Registrado: {$user->created_at}\n\n";
} catch (Exception $e) {
    echo "\n❌ Error al crear el usuario: {$e->getMessage()}\n\n";
    exit(1);
}

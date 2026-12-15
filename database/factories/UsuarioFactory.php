<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    /**
     * La contraseña actual usada por el factory.
     */
    protected static ?string $password;

    /**
     * Define el estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'telefono' => fake()->numerify('11########'),
            'direccion' => fake()->address(),
            'rol' => 'CLIENTE',
            'estado' => 'activo',
            'fecha_registro' => now(),
        ];
    }

    /**
     * Indica que el usuario es Administrador.
     */
    public function administrador(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'ADMINISTRADOR']);
    }

    /**
     * Indica que el usuario es Cocinero.
     */
    public function cocinero(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'COCINERO']);
    }

    /**
     * Indica que el usuario es Recepcionista.
     */
    public function recepcionista(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'RECEPCIONISTA']);
    }

    /**
     * Indica que el usuario es Encargado.
     */
    public function encargado(): static
    {
        return $this->state(fn (array $attributes) => ['rol' => 'ENCARGADO']);
    }

    /**
     * Indica que el usuario está de licencia.
     */
    public function enLicencia(): static
    {
        return $this->state(fn (array $attributes) => ['estado' => 'licencia']);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    private $apiBaseUrl = 'http://api:8080/api/usuarios';

    /**
     * Mostrar lista de usuarios
     */
    public function index(): View
    {
        try {
            $response = Http::get($this->apiBaseUrl);
            $usuarios = $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            $usuarios = [];
        }

        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario para crear nuevo usuario
     */
    public function create(): View
    {
        return view('usuarios.create');
    }

    /**
     * Almacenar nuevo usuario
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fechaNacimiento' => 'required|date'
        ]);

        try {
            $response = Http::post($this->apiBaseUrl, [
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'fechaNacimiento' => $request->fechaNacimiento
            ]);

            if ($response->successful()) {
                return redirect()->route('usuarios.index')
                    ->with('success', 'Usuario creado exitosamente.');
            } else {
                return back()->with('error', 'Error al crear el usuario.')
                    ->withInput();
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error de conexión con la API.')
                ->withInput();
        }
    }

    /**
     * Mostrar usuario específico
     */
    public function show($id): View
    {
        try {
            $response = Http::get($this->apiBaseUrl . '/' . $id);
            $usuario = $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            $usuario = null;
        }

        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Mostrar formulario para editar usuario
     */
    public function edit($id): View
    {
        try {
            $response = Http::get($this->apiBaseUrl . '/' . $id);
            $usuario = $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            $usuario = null;
        }

        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fechaNacimiento' => 'required|date'
        ]);

        try {
            $response = Http::put($this->apiBaseUrl . '/' . $id, [
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'fechaNacimiento' => $request->fechaNacimiento
            ]);

            if ($response->successful()) {
                return redirect()->route('usuarios.index')
                    ->with('success', 'Usuario actualizado exitosamente.');
            } else {
                return back()->with('error', 'Error al actualizar el usuario.')
                    ->withInput();
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error de conexión con la API.')
                ->withInput();
        }
    }

    /**
     * Eliminar usuario
     */
    public function destroy($id): RedirectResponse
    {
        try {
            $response = Http::delete($this->apiBaseUrl . '/' . $id);

            if ($response->successful()) {
                return redirect()->route('usuarios.index')
                    ->with('success', 'Usuario eliminado exitosamente.');
            } else {
                return back()->with('error', 'Error al eliminar el usuario.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error de conexión con la API.');
        }
    }

    /**
     * Buscar usuarios
     */
    public function search(Request $request): View
    {
        $termino = $request->get('q');
        $usuarios = [];

        if ($termino) {
            try {
                // Buscar por nombre
                $responseNombre = Http::get($this->apiBaseUrl . '/buscar/nombre/' . $termino);
                $usuariosPorNombre = $responseNombre->successful() ? $responseNombre->json() : [];

                // Buscar por apellido
                $responseApellido = Http::get($this->apiBaseUrl . '/buscar/apellido/' . $termino);
                $usuariosPorApellido = $responseApellido->successful() ? $responseApellido->json() : [];

                // Combinar resultados y eliminar duplicados
                $usuarios = collect($usuariosPorNombre)
                    ->merge($usuariosPorApellido)
                    ->unique('id')
                    ->values()
                    ->toArray();

            } catch (\Exception $e) {
                $usuarios = [];
            }
        }

        return view('usuarios.search', compact('usuarios', 'termino'));
    }
}
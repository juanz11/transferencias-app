<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Drogeria;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $search = $request->get('search', '');
        $drogueriaId = $request->get('drogueria_id', '');
        $zona = $request->get('zona', '');

        $clientes = Cliente::with('drogueriaRelacion')
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('codigo_cliente', 'like', "%{$search}%")
                      ->orWhere('nombre_cliente', 'like', "%{$search}%");
                });
            })
            ->when($drogueriaId && $drogueriaId !== 'todas', function($query) use ($drogueriaId) {
                $query->where('drogueria', $drogueriaId);
            })
            ->when($zona && $zona !== 'todas', function($query) use ($zona) {
                $query->where('zona', $zona);
            })
            ->orderBy('nombre_cliente')
            ->paginate(15);

        $droguerias = Drogeria::orderBy('nombre')->get();
        $zonas = Cliente::whereNotNull('zona')->where('zona', '!=', '')->distinct()->orderBy('zona')->pluck('zona');

        return view('clientes.index', compact('clientes', 'search', 'drogueriaId', 'droguerias', 'zona', 'zonas'));
    }

    public function create()
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $droguerias = Drogeria::all();
        return view('clientes.create', compact('droguerias'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $request->validate([
            'codigo_cliente' => 'required|string|max:255|unique:clientes,codigo_cliente',
            'nombre_cliente' => 'required|string|max:255',
            'drogueria' => 'required|exists:droguerias,id',
            'zona' => 'nullable|string|max:255',
        ], [
            'codigo_cliente.unique' => 'El código de cliente ya existe registrado.',
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    public function show(Cliente $cliente)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $droguerias = Drogeria::all();
        return view('clientes.edit', compact('cliente', 'droguerias'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $request->validate([
            'codigo_cliente' => 'required|string|max:255|unique:clientes,codigo_cliente,' . $cliente->id . ',id',
            'nombre_cliente' => 'required|string|max:255',
            'drogueria' => 'required|exists:droguerias,id',
            'zona' => 'nullable|string|max:255',
        ], [
            'codigo_cliente.unique' => 'El código de cliente ya existe registrado.',
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy(Cliente $cliente)
    {
        if (!auth()->check() || auth()->user()->rol !== 'admin') {
            return redirect()->route('visitador.home');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }
}

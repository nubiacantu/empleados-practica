<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;

class EmpleadoController extends Controller
{
    public function index() {
        $empleados = Empleado::all();

        return view('empleados', compact('empleados'));
    }

    public function store(Request $request) {

        $request->validate([
            'nombre' => 'required|regex:/^[\pL\s\-\'\.]+$/u',
            'edad' => 'required|integer|min:18',
            'departamento' => 'required',
            'salario' => 'required|numeric|min:1'
        ]);

        $empleado = new Empleado();

        $empleado->nombre = $request->nombre;
        $empleado->edad = $request->edad;
        $empleado->departamento = $request->departamento;
        $empleado->salario = $request->salario;
        $empleado->departamento_id = 1;

        $empleado->save();

        return redirect('/empleados');
    }

    public function destroy($id) {

        $empleado = Empleado::find($id);

        if ($empleado) {
            $empleado->delete();
        }

        return redirect('/empleados');
    }
    public function edit($id) {

        $empleado = Empleado::find($id);

        if (!$empleado) {
            return redirect('/empleados');
        }

        return view('editar', compact('empleado'));
    }
    public function update(Request $request, $id) {

        $request->validate([
            'nombre' => 'required|regex:/^[\pL\s\-\'\.]+$/u',
            'edad' => 'required|integer|min:18',
            'departamento' => 'required',
            'salario' => 'required|numeric|min:1'
        ]);

        $empleado = Empleado::find($id);

        if (!$empleado) {
            return redirect('/empleados');
        }

        $empleado->nombre = $request->nombre;
        $empleado->edad = $request->edad;
        $empleado->departamento = $request->departamento;
        $empleado->salario = $request->salario;

        $empleado->save();

        return redirect('/empleados');
    }
}
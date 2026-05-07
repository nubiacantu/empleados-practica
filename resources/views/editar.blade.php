<!DOCTYPE html>
<html>
<head>
    <title>Editar empleado</title>
</head>
<body>

    <h1>Editar Empleado</h1>

    @if($errors->any())

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <form method="POST" action="/empleados/actualizar/{{ $empleado->id }}">

        @csrf

        <input type="text" name="nombre" value="{{ $empleado->nombre }}">

        <input type="number" name="edad" value="{{ $empleado->edad }}">

        <input type="text" name="departamento" value="{{ $empleado->departamento }}">

        <input type="number" step="0.01" name="salario" value="{{ $empleado->salario }}">

        <button type="submit">Actualizar</button>

    </form>

</body>
</html>
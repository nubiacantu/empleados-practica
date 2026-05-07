<!DOCTYPE html>
<html>
<head>
    <title>Empleados</title>
</head>
<body>

    <h1>Lista de Empleados</h1>
    @if($errors->any())

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <form method="POST" action="/empleados">

        @csrf

        <input type="text" name="nombre" placeholder="Nombre">

        <input type="number" name="edad" placeholder="Edad">

        <input type="text" name="departamento" placeholder="Departamento">

        <input type="number" name="salario" step="0.01" placeholder="Salario">

        <button type="submit">Agregar</button>

    </form>

    <hr>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Departamento</th>
            <th>Salario</th>
            <th colspan="2">Acciones</th>
        </tr>

        @foreach($empleados as $empleado)

        <tr>
            <td>{{ $empleado->id }}</td>
            <td>{{ $empleado->nombre }}</td>
            <td>{{ $empleado->edad }}</td>
            <td>{{ $empleado->departamento }}</td>
            <td>{{ $empleado->salario }}</td>

            <td>
                <a href="/empleados/eliminar/{{ $empleado->id }}">
                    Eliminar
                </a>
            </td>
            <td>
                <a href="/empleados/editar/{{ $empleado->id }}">
                    Editar
                </a>
            </td>
        </tr>
        

        @endforeach

    </table>

</body>
</html>
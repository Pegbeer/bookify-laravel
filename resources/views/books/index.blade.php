<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookify - Registro de Libros</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; color: #333; padding: 2rem; }
        .container { max-width: 900px; margin: 0 auto; }
        h1 { text-align: center; margin-bottom: 2rem; color: #2c3e50; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 2rem; margin-bottom: 2rem; }
        .card h2 { margin-bottom: 1.5rem; color: #34495e; font-size: 1.25rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: 600; font-size: 0.9rem; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 0.6rem 0.8rem; border: 1px solid #ddd; border-radius: 4px;
            font-size: 1rem; transition: border-color 0.2s;
        }
        input:focus { outline: none; border-color: #3498db; }
        .error { color: #e74c3c; font-size: 0.85rem; margin-top: 0.2rem; }
        .btn {
            background: #3498db; color: #fff; border: none; padding: 0.7rem 2rem;
            border-radius: 4px; font-size: 1rem; cursor: pointer; margin-top: 0.5rem;
            transition: background 0.2s;
        }
        .btn:hover { background: #2980b9; }
        .alert-success {
            background: #d4edda; color: #155724; padding: 0.75rem 1rem;
            border-radius: 4px; margin-bottom: 1rem; border: 1px solid #c3e6cb;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; color: #495057; }
        tr:hover { background: #f8f9fa; }
        .empty { text-align: center; padding: 2rem; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bookify</h1>

        <div class="card">
            <h2>Registrar Libro</h2>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                    @error('titulo') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor" value="{{ old('autor') }}" required>
                    @error('autor') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="anio_publicacion">Año de publicación</label>
                    <input type="number" id="anio_publicacion" name="anio_publicacion" value="{{ old('anio_publicacion') }}" min="1000" max="{{ date('Y') }}" required>
                    @error('anio_publicacion') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn">Registrar</button>
            </form>
        </div>

        <div class="card">
            <h2>Libros Registrados</h2>
            @if($books->isEmpty())
                <div class="empty">No hay libros registrados aún.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Año</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $index => $book)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->titulo }}</td>
                                <td>{{ $book->autor }}</td>
                                <td>{{ $book->anio_publicacion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>

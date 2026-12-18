<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To Do List</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-2">
    <main class="container">
        <h1>To Do List</h1>

        @if (session('success'))
            <div class="alert theme-success mb-4" role="alert">{{ session('success') }}</div>
        @endif

        <section class="card mb-4">
            <div class="card-body">
                <h2 class="h6">Tambah Tugas</h2>
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama Tugas</label>
                        <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required>
                        @error('name') <small class="fg-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                        @error('description') <small class="fg-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn-solid theme-primary">Tambah</button>
                </form>
            </div>
        </section>

        <section class="card">
            <div class="card-body">
                <h2 class="h6">Daftar Tugas</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Tugas</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tasks as $task)
                                <tr>
                                    <th scope="row">{{ $task->name }}</th>
                                    <td>{{ $task->description }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $task->status === 'completed' ? 'bg-success fg-white' : 'bg-warning fg-black' }}">{{ $task->status }}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a class="btn-outline theme-primary btn-sm" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                                        <form class="d-inline" action="{{ route('tasks.delete', $task->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn-outline theme-danger btn-sm" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center fg-3">Belum ada tugas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-2">
    <main class="container edit">
        <h1>Edit Tugas</h1>
        <div class="card">
            <form class="card-body" action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label class="form-label" for="name">Nama Tugas</label>
                    <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required>
                    @error('name') <small class="fg-danger">{{ $message }}</small> @enderror
                </div>
                <div class="mb-5">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $task->description) }}</textarea>
                    @error('description') <small class="fg-danger">{{ $message }}</small> @enderror
                </div>
                <div class="mb-5">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="pending" @selected(old('status', $task->status) === 'pending')>pending</option>
                        <option value="completed" @selected(old('status', $task->status) === 'completed')>completed</option>
                    </select>
                    @error('status') <small class="fg-danger">{{ $message }}</small> @enderror
                </div>
                <div>
                    <button type="submit" class="btn-solid theme-primary">Simpan</button>
                    <a href="{{ route('tasks.index') }}" class="btn-outline theme-secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

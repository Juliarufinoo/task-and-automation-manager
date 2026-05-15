@extends('layouts.app')

@section('content')

<div class="page-header">
    <h1>Editar Tarefa</h1>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">← Voltar</a>
</div>

<div class="form-card">
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Título <span class="required">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $task->title) }}"
                maxlength="255"
                required
                autofocus
            >
            @error('title')
                <span class="error-msg">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea
                id="description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="4"
                maxlength="1000"
            >{{ old('description', $task->description) }}</textarea>
            @error('description')
                <span class="error-msg">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status <span class="required">*</span></label>
            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" {{ old('status', $task->status) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <span class="error-msg">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>
</div>

@endsection

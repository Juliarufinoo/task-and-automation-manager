@extends('layouts.app')

@section('content')

<div class="page-header">
    <h1>Tarefas</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Nova Tarefa</a>
</div>

@if($tasks->isEmpty())
    <div class="empty-state">
        <p>Nenhuma tarefa encontrada.</p>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Criar primeira tarefa</a>
    </div>
@else
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Criada em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr class="{{ $task->isCompleted() ? 'row-completed' : '' }}">
                    <td>{{ $task->id }}</td>
                    <td class="task-title">{{ $task->title }}</td>
                    <td class="task-desc">{{ $task->description ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ \App\Models\Task::STATUSES[$task->status] }}
                        </span>
                    </td>
                    <td>{{ $task->created_at->format('d/m/Y') }}</td>
                    <td class="actions">

                        @unless($task->isCompleted())
                        <form action="{{ route('tasks.complete', $task) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm" title="Concluir">✓ Concluir</button>
                        </form>
                        @endunless

                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">✎ Editar</a>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('Excluir esta tarefa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">✕ Excluir</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection

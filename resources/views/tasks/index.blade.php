@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                All Tasks
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                All tasks organised.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}"
           class="rounded-md bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
            + Create task
        </a>
    </div>

    <div class="space-y-3">

        @forelse ($tasks as $task)

            <article @class([
                'rounded-md border border-l-4 border-slate-200 bg-white px-5 py-4',
                'border-l-amber-500' => $task->status === 'pending',
                'border-l-blue-500' => $task->status === 'in_progress',
                'border-l-emerald-600' => $task->status === 'completed',
            ])>

                <div class="flex flex-col gap-4 sm:flex-row sm:justify-between">

                    <div class="min-w-0 flex-1">

                        <h2 class="break-words text-base font-semibold text-slate-900">
                            {{ $task->title }}
                        </h2>

                        <p class="mt-1 truncate text-sm text-slate-500">
                            {{ $task->description ?: 'No description.' }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">

                            <span @class([
                                'inline-flex items-center gap-2 font-medium',
                                'text-amber-700' => $task->status === 'pending',
                                'text-blue-600' => $task->status === 'in_progress',
                                'text-emerald-700' => $task->status === 'completed',
                            ])>

                                <span class="h-2 w-2 rounded-full bg-current"></span>

                                {{ ucwords(str_replace('_', ' ', $task->status)) }}

                            </span>

                            <span class="text-slate-500">
                                {{ ucfirst($task->priority) }} priority
                            </span>

                        </div>

                    </div>

                    <div class="flex shrink-0 flex-col justify-between gap-3 sm:items-end">

                        <span class="text-xs text-slate-500">
                            {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                        </span>

                        <div class="flex items-center gap-2">

                            {{-- View --}}
                            <a href="{{ route('tasks.show', $task) }}"
                               title="View task"
                               aria-label="View task"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="18"
                                     height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>

                                </svg>

                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('tasks.edit', $task) }}"
                               title="Edit task"
                               aria-label="Edit task"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 text-slate-600 transition hover:border-slate-400 hover:bg-slate-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="18"
                                     height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="m15 5 4 4"/>
                                    <path d="M4 16 16 4a2.83 2.83 0 0 1 4 4L8 20l-5 1 1-5Z"/>

                                </svg>

                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('tasks.destroy', $task) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this task?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        title="Delete task"
                                        aria-label="Delete task"
                                        class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-md border border-slate-200 text-red-600 transition hover:border-red-300 hover:bg-red-50">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="18"
                                         height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6"/>
                                        <path d="M9 6V3h6v3"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>

                                    </svg>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </article>

        @empty

            <div class="rounded-md border border-slate-200 bg-white px-6 py-12 text-center">

                <h2 class="text-base font-semibold text-slate-900">
                    No tasks yet
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Create your first task.
                </p>

            </div>

        @endforelse

    </div>

    @if ($tasks->hasPages())
        <div class="mt-6">
            {{ $tasks->links() }}
        </div>
    @endif

@endsection
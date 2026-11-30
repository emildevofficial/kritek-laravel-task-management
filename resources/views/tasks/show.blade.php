@extends('layouts.app')

@section('title', 'Task Details')

@section('content')

    <div class="mx-auto max-w-3xl">

        <div class="mb-6">

            <a href="{{ route('tasks.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-emerald-700 hover:underline">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="16"
                     height="16"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M5 12h14"/>
                </svg>

                Back to Tasks

            </a>

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900">
                Task Details
            </h1>

        </div>

        <article @class([
            'rounded-md border border-l-4 border-slate-200 bg-white p-6 sm:p-8',
            'border-l-amber-500' => $task->status === 'pending',
            'border-l-blue-500' => $task->status === 'in_progress',
            'border-l-emerald-600' => $task->status === 'completed',
        ])>

            <div class="space-y-6">

                {{-- Title --}}
                <div>
                    <h2 class="text-sm font-medium text-slate-500">
                        Title
                    </h2>

                    <p class="mt-2 break-words text-2xl font-semibold text-slate-900">
                        {{ $task->title }}
                    </p>
                </div>

                {{-- Description --}}
                <div>
                    <h2 class="text-sm font-medium text-slate-500">
                        Description
                    </h2>

                    <p class="mt-2 whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700">{{ $task->description ?? 'No description.' }}</p>
                </div>

                <div class="grid grid-cols-1 gap-6 border-t border-slate-200 pt-6 sm:grid-cols-2">

                    {{-- Status --}}
                    <div>
                        <h2 class="mb-2 text-sm font-medium text-slate-500">
                            Status
                        </h2>

                        <span @class([
                            'inline-flex items-center gap-2 text-sm font-medium',
                            'text-amber-700' => $task->status === 'pending',
                            'text-blue-600' => $task->status === 'in_progress',
                            'text-emerald-700' => $task->status === 'completed',
                        ])>

                            <span class="h-2 w-2 rounded-full bg-current"></span>

                            {{ ucwords(str_replace('_', ' ', $task->status)) }}

                        </span>
                    </div>

                    {{-- Priority --}}
                    <div>
                        <h2 class="mb-2 text-sm font-medium text-slate-500">
                            Priority
                        </h2>

                        <span @class([
                            'text-sm font-medium',
                            'text-slate-600' => $task->priority === 'low',
                            'text-amber-700' => $task->priority === 'medium',
                            'text-red-600' => $task->priority === 'high',
                        ])>
                            {{ ucfirst($task->priority) }}
                        </span>
                    </div>

                    {{-- Due Date --}}
                    <div>
                        <h2 class="text-sm font-medium text-slate-500">
                            Due Date
                        </h2>

                        <p class="mt-2 text-sm text-slate-700">
                            {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                        </p>
                    </div>

                    {{-- Created At --}}
                    <div>
                        <h2 class="text-sm font-medium text-slate-500">
                            Created At
                        </h2>

                        <p class="mt-2 text-sm text-slate-700">
                            {{ $task->created_at?->format('M d, Y H:i') ?? '—' }}
                        </p>
                    </div>

                    {{-- Updated At --}}
                    <div>
                        <h2 class="text-sm font-medium text-slate-500">
                            Last Updated
                        </h2>

                        <p class="mt-2 text-sm text-slate-700">
                            {{ $task->updated_at?->format('M d, Y H:i') ?? '—' }}
                        </p>
                    </div>

                </div>

            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">

                {{-- Delete --}}
                <form action="{{ route('tasks.destroy', $task) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this task?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="17"
                             height="17"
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

                        Delete Task

                    </button>

                </form>

                {{-- Edit --}}
                <a href="{{ route('tasks.edit', $task) }}"
                   class="inline-flex items-center gap-2 rounded-md bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="17"
                         height="17"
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

                    Edit Task

                </a>

            </div>

        </article>

    </div>

@endsection
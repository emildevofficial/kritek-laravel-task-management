@extends('layouts.app')

@section('title', 'Edit Task')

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
                Edit Task
            </h1>

        </div>

        <div class="rounded-md border border-slate-200 bg-white p-6 sm:p-8">

            <form action="{{ route('tasks.update', $task) }}" method="POST">

                @csrf
                @method('PUT')

                @include('tasks._form', ['task' => $task])

                <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-5">

                    <a href="{{ route('tasks.index') }}"
                       class="rounded-md border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="cursor-pointer rounded-md bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                        Update Task
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
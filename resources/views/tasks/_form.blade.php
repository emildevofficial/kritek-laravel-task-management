<div class="space-y-5">

    {{-- Title --}}
    <div>
        <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
            Title <span class="text-red-600">*</span>
        </label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $task?->title) }}"
            maxlength="255"
            required
            placeholder="Enter task title"
            class="w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
        >

        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
            Description
        </label>

        <textarea
            id="description"
            name="description"
            rows="5"
            placeholder="Enter task description"
            class="w-full resize-y rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
        >{{ old('description', $task?->description) }}</textarea>

        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        {{-- Status --}}
        <div>
            <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                Status <span class="text-red-600">*</span>
            </label>

            <select
                id="status"
                name="status"
                required
                class="w-full cursor-pointer rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >
                <option value="pending"
                    @selected(old('status', $task?->status ?? 'pending') === 'pending')>
                    Pending
                </option>

                <option value="in_progress"
                    @selected(old('status', $task?->status ?? 'pending') === 'in_progress')>
                    In Progress
                </option>

                <option value="completed"
                    @selected(old('status', $task?->status ?? 'pending') === 'completed')>
                    Completed
                </option>
            </select>

            @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Priority --}}
        <div>
            <label for="priority" class="mb-2 block text-sm font-medium text-slate-700">
                Priority <span class="text-red-600">*</span>
            </label>

            <select
                id="priority"
                name="priority"
                required
                class="w-full cursor-pointer rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
            >
                <option value="low"
                    @selected(old('priority', $task?->priority ?? 'medium') === 'low')>
                    Low
                </option>

                <option value="medium"
                    @selected(old('priority', $task?->priority ?? 'medium') === 'medium')>
                    Medium
                </option>

                <option value="high"
                    @selected(old('priority', $task?->priority ?? 'medium') === 'high')>
                    High
                </option>
            </select>

            @error('priority')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Due Date --}}
    <div>
        <label for="due_date" class="mb-2 block text-sm font-medium text-slate-700">
            Due Date
        </label>

        <input
            type="date"
            id="due_date"
            name="due_date"
            value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}"
            class="w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100"
        >

        @error('due_date')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <p class="text-xs text-slate-500">
        Fields marked with * are required.
    </p>

</div>
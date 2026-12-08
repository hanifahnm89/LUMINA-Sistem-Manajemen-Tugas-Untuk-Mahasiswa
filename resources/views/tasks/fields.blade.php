@if ($errors->any())
    <ul class="list-disc pl-5 text-sm text-red-700" role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<label class="block text-sm">
    Task Name
    <input type="text" name="task_name" value="{{ old('task_name') }}" maxlength="255" required
        class="w-full border rounded-xl px-4 py-3">
</label>

<label class="block text-sm">
    Course
    <input type="text" name="course" value="{{ old('course') }}" maxlength="255"
        class="w-full border rounded-xl px-4 py-3">
</label>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <label class="block text-sm">
        Deadline
        <input type="date" name="due_date" value="{{ old('due_date') }}" required
            class="w-full border rounded-xl px-4 py-3">
    </label>
    <label class="block text-sm">
        Priority
        <select name="priority" required class="w-full border rounded-xl px-4 py-3">
            <option value="">Set Priority</option>
            @foreach (['High', 'Medium', 'Low'] as $priority)
                <option @selected(old('priority') === $priority)>{{ $priority }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">
        Time
        <input type="time" name="time" value="{{ old('time') }}" required
            class="w-full border rounded-xl px-4 py-3">
    </label>
    <label class="block text-sm">
        Status
        <select name="status" required class="w-full border rounded-xl px-4 py-3">
            @foreach (['Not Started', 'In Progress', 'Done'] as $status)
                <option @selected(old('status', 'Not Started') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </label>
</div>

<label class="block text-sm">
    Description
    <textarea name="description" maxlength="10000" class="w-full border rounded-xl px-4 py-3">{{ old('description') }}</textarea>
</label>

<label class="block text-sm">
    Notes
    <textarea name="notes" maxlength="10000" class="w-full border rounded-xl px-4 py-3">{{ old('notes') }}</textarea>
</label>

<label class="block text-sm">
    URL Link
    <input type="url" name="url_link" value="{{ old('url_link') }}" maxlength="2048"
        class="w-full border rounded-xl px-4 py-3">
</label>
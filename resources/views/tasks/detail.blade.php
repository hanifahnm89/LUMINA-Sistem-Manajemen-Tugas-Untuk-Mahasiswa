@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-50">
    @include('components/sidebar')

    <main class="flex-1">
        <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/30 p-4">
            <article class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-[24px] bg-white p-6 shadow-2xl sm:p-8">
                <h1 class="break-words text-2xl font-bold text-primary">{{ $task->task_name }}</h1>

                <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Course</dt>
                        <dd class="break-words">{{ $task->course ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Deadline</dt>
                        <dd>{{ $task->due_date }} · {{ $task->time }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Priority</dt>
                        <dd>{{ $task->priority ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd>{{ $task->status }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-gray-500">Description</dt>
                        <dd class="whitespace-pre-wrap break-words">{{ $task->description ?? '—' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-gray-500">Notes</dt>
                        <dd class="whitespace-pre-wrap break-words">{{ $task->notes ?? '—' }}</dd>
                    </div>
                    @if ($task->url_link)
                        <div class="col-span-2">
                            <dt class="text-gray-500">URL Link</dt>
                            <dd><a href="{{ $task->url_link }}" class="break-all text-primary underline">{{ $task->url_link }}</a></dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 flex items-center justify-between gap-3">
                    <a href="{{ route('all-task') }}" class="text-sm font-bold text-primary">Back to All Tasks</a>
                    @if ($task->status !== 'Done')
                        <form action="{{ route('tasks.updateStatus', $task) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white">
                                Mark as Done
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        </div>
    </main>
</div>
@endsection
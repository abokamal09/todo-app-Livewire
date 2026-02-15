<div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center border-b pb-4">
        My Task Manager
    </h1>

    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        {{ session('success') }}
    </div>
    @endif

    <form wire:submit="save" class="mb-8">
        <div class="flex gap-2">
            <div class="flex-1">
                <input
                    type="text"
                    wire:model="title"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"
                    placeholder="What needs to be done?">
                @error('title') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="w-40">
                <input
                    type="date"
                    wire:model="dueDate"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border text-gray-500">
            </div>

            <button
                type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 disabled:opacity-50 flex items-center gap-2"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Add</span>
                <span wire:loading>...</span>
            </button>
        </div>
    </form>

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search tasks..." class="w-full border-gray-300 rounded-md shadow-sm p-2">
        </div>
        <div class="w-48">
            <select wire:model.live="priorityFilter" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                <option value="">All Priorities</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="setSortBy('priority')">
                        Priority @if($sortBy === 'priority') <span>{{ $sortDir === 'ASC' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" wire:click="setSortBy('due_date')">
                        Due Date @if($sortBy === 'due_date') <span>{{ $sortDir === 'ASC' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tasks as $task)
                <tr wire:key="{{ $task->id }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" wire:click="toggle({{ $task->id }})" @checked($task->is_done) class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded cursor-pointer">
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <select
                            wire:change="updatePriority({{ $task->id }}, $event.target.value)"
                            class="text-xs font-semibold rounded-full border-none py-1 pl-2 pr-6 cursor-pointer focus:ring-2 focus:ring-indigo-500
                                {{ $task->priority === 'high' ? 'bg-red-100 text-red-800' : ($task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            <option value="low" @selected($task->priority === 'low')>Low</option>
                            <option value="medium" @selected($task->priority === 'medium')>Medium</option>
                            <option value="high" @selected($task->priority === 'high')>High</option>
                        </select>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="{{ $task->is_done ? 'line-through text-gray-400' : 'text-gray-900' }}">{{ $task->title }}</span>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <input
                            type="date"
                            value="{{ $task->due_date?->format('Y-m-d') }}"
                            wire:change="updateDate({{ $task->id }}, $event.target.value)"
                            class="text-sm border-gray-200 rounded-md focus:border-indigo-500 focus:ring-indigo-500 text-gray-600">
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button wire:click="delete({{ $task->id }})" wire:confirm="Delete this task?" class="text-gray-400 hover:text-red-600 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tasks->links() }}</div>
</div>

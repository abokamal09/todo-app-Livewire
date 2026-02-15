<?php

namespace App\Livewire\Tasks;

use App\Models\Task;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\WithPagination;

#[Title('Tasks')]
class TaskIndex extends Component
{

    use WithPagination;

    public $dueDate = '';
    #[Validate('required|min:3')]
    public $title = '';

    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public $priorityFilter = '';

    #[Url(history: true)]
    public $sortBy = 'created_at';

    #[Url(history: true)]
    public $sortDir = 'DESC';

    // Reset pagination when searching
    public function updatedSearch()
    {
        $this->resetPage();
    }


    // Sorting Logic
    public function setSortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDir = ($this->sortDir === 'ASC') ? 'DESC' : 'ASC';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'ASC';
        }
    }

    public function save()
    {
        $this->validate();

        Task::create([
            'title' => $this->title,
            'priority' => 'medium',
            'due_date' => $this->dueDate,
            'is_done' => false,
        ]);

        $this->reset('title', 'dueDate');

        Session()->flash('success', 'Task created successfully!');
    }

    public function updateDate(Task $task, $date)
    {
        // If the date is empty, set to null, otherwise save the date
        $task->update(['due_date' => $date ?: null]);
    }

    public function toggle(Task $task)
    {
        $task->update([
            'is_done' => !$task->is_done
        ]);
    }

    public function delete(Task $task)
    {
        $task->delete();
    }

    public function updatePriority(Task $task, $priority)
    {
        if (in_array($priority, ['low', 'medium', 'high'])) {
            $task->update(['priority' => $priority]);
        }
    }

    public function render()
    {
        return view('livewire.tasks.task-index', [
            'tasks' => Task::query()
                ->where('title', 'like', "%{$this->search}%")
                ->when($this->priorityFilter, fn($q) => $q->where('priority', $this->priorityFilter))
                ->orderBy($this->sortBy, $this->sortDir)
                ->paginate(10)
        ]);
    }
}

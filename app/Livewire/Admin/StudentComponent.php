<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\StudentForm;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Jetstream\InteractsWithBanner;
use Livewire\Component;
use Livewire\WithPagination;

class StudentComponent extends Component
{
    use WithPagination, InteractsWithBanner;

    public StudentForm $form;
    public $deleteName = null;
    public $creating = false;
    public $editing = false;
    public $confirmingDeletion = false;
    public $selectedId = null;
    public $showDetail = null;

    # filter
    public ?string $class_name = null;
    public ?string $status = null;
    public ?string $search = null;

    public function show($id)
    {
        $student = Student::find($id);
        $this->form->setStudent($student);
        $this->showDetail = true;
    }

    public function showCreating()
    {
        $this->form->resetErrorBag();
        $this->form->reset();
        $this->creating = true;
    }

    public function create()
    {
        $this->form->store();
        $this->creating = false;
        $this->banner(__('Created successfully.'));
    }

    public function edit($id)
    {
        $this->form->resetErrorBag();
        $this->form->reset();
        $this->editing = true;
        /** @var Student $student */
        $student = Student::find($id);
        $this->form->setStudent($student);
    }

    public function update()
    {
        $this->form->update();
        $this->editing = false;
        $this->banner(__('Updated successfully.'));
    }

    public function confirmDeletion($id, $name)
    {
        $this->deleteName = $name;
        $this->confirmingDeletion = true;
        $this->selectedId = $id;
    }

    public function delete()
    {
        $this->form->setStudent(Student::find($this->selectedId))->delete();
        $this->confirmingDeletion = false;
        $this->banner(__('Deleted successfully.'));
    }

    public function render()
    {
        $students = Student::when($this->search, function (Builder $q) {
                return $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('nis', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
            })
            ->when($this->class_name, fn (Builder $q) => $q->where('class_name', $this->class_name))
            ->when($this->status, fn (Builder $q) => $q->where('status', $this->status))
            ->orderBy('name')
            ->paginate(20);
        return view('livewire.admin.students', ['students' => $students]);
    }
}

<?php

use Livewire\Component;
use App\Models\class_subject_teacher;
use App\Models\classe;

new class extends Component
{
    public $selectedclass, $classname, $editid, $editdata, $subject_name, $teacher_name;
    public $data = [];
    public function getClaseProperty()
    {
        return classe::all();
    }

    public function updatedSelectedclass()
    {
        if ($this->selectedclass) {
            $class = classe::findOrFail($this->selectedclass);
            $this->classname = $class->name;
            $this->data = class_subject_teacher::with('subject', 'teacher')->where('class_id', $this->selectedclass)->get();
        } else {
            $this->data = [];
        }
    }

    public function delete($id)
    {

        $data = class_subject_teacher::with('subject', 'teacher')->where('class_id', $this->selectedclass)->where('subject_id', $id)->first();

        if ($data) {
            $data->delete();
        }

        $this->data = class_subject_teacher::with('subject', 'teacher')
            ->where('class_id', $this->selectedclass)
            ->get();
    }
};
?>

<div>

    <div class="container">
        <h4 class="mb-4">Select Class to View Assign Subjects & Teachers</h4>
        <div class="row">
            <div class="col-md-6">
                <select class="form-select mb-4" wire:model.live="selectedclass">
                    <option value="">--Select Class--</option>
                    @foreach ($this->Clase as $clas)
                    <option value="{{ $clas->id }}">{{ $clas->class_name }}{{ $clas->section }}</option>
                    @endforeach

                </select>
            </div>
        </div>

        @if(!$selectedclass)
        <div class="alert alert-info mt-3">
            Please select a class.
        </div>

        @elseif(count($data)==0)
        <div class="alert alert-warning mt-3">
            No subjects assigned for this class.
        </div>

        @elseif(count($data)>0)


        <div class="row">
            @foreach($data as $assignment)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="fas fa-book"></i>
                            {{ $assignment->subject->name ?? 'N/A' }}
                        </h5>
                        <p class="card-text">
                            <strong>Teacher:</strong>
                            <span class="badge bg-success">
                                {{ $assignment->teacher->name ?? 'Not Assigned' }}
                            </span>
                        </p>

                        <button type="button" class="btn btn-danger" wire:click="delete({{ $assignment->subject->id }})">Delete</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @endif

    </div>



</div>
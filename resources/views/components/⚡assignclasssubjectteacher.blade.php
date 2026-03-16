<?php

use Livewire\Component;
use App\Models\class_subject_teacher;
use App\Models\classe;
use App\Models\Subject;
use App\Models\teacher;

new class extends Component {
    public $step = 1;
    public $selectedclassid, $classname;
    public $assignids = [];
    public function open()
    {
        $this->dispatch('assignmodal');
    }

    public function getClassProperty()
    {

        return classe::all();
    }

    public function updatedselectedclassid()
    {

        if ($this->selectedclassid) {
            $class = classe::findOrFail($this->selectedclassid);
            $this->classname = $class->class_name;
            $this->step = 2;
        }
    }


    public function getSubjectsProperty()
    {

        return Subject::all();
    }

    public function getTeacherProperty()
    {

        return teacher::all();
    }

    public function save()
    {

        $check = class_subject_teacher::where('class_id', $this->selectedclassid)->count();

        if ($check > 8) {
            session()->flash('error', 'Already Assigned Subjects and teachers to this Class');
        }

        $formcount = array_filter($this->assignids);
        $count = count($formcount);
        $total = $check + $count;

        if ($total > 8) {
            session()->flash('error', 'No more then 8 Classess Should be assigned');
            return;
        }

        foreach ($this->assignids as $subjectid=>$teacherid) {

            if (!$teacherid)
                continue;

            class_subject_teacher::create([

                'class_id'=>$this->selectedclassid,
                'subject_id'=>$subjectid,
                'teacher_id'=>$teacherid
            ]);

            session()->flash('success','Successfully Assigned to Class.'.$this->classname);
            $this->dispatch('closeassign');
            }
    }
};
?>

<div>

    <div>
        <div class="container bg-white shadow-sm rounded-3 mb-2 mb-2">
            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="d-flex justify-content-between align-items-center py-2 ">
                <h4>Assign Class Subject And Teacher</h4>
                <button type="button" class="btn btn-primary" wire:click="open">Assign Now</button>
            </div>
        </div>
    </div>

    <!--Modal--->
    <div class="modal fade" tabindex="-1" id="assignshow" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color:blue">
                    <h4>
                        {{ $step == 1 ? 'Select Class' : 'Assign Subjects & Teachers ('.$classname.')' }}
                    </h4>
                    <button class="btn btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    @if ($step==1)

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Select Class:</label>
                            <select class="form-select" wire:model.live="selectedclassid">
                                <option value="">--Select Class--</option>
                                @foreach ($this->Class as $class)
                                <option value="{{ $class->id }}">{{ $class->class_name }}{{ $class->section }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @endif

                    @if ($step==2)
                    @if ($selectedclassid)
                    @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <table class="table">

                        <thead>
                            <tr>
                                <th>Subjects</th>
                                <th>Teachers</th>
                            </tr>
                        </thead>

                        @foreach ($this->Subjects as $subject)
                        <tbody>
                            <tr>
                                <td>{{ $subject->name }}</td>
                                <td>

                                    <select class="form-select" wire:model.defer="assignids[{{ $subject->id }}]">

                                        <option value="">--Select Teacher</option>
                                        @foreach ($this->Teacher as $teacher)

                                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                        @endforeach

                                    </select>


                                </td>
                            </tr>
                        </tbody>
                        @endforeach
                    </table>

                    <button type="submit" wire:click="save" class="btn btn-primary">Assign Now</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                    @endif
                    @endif

                </div>
            </div>


        </div>


    </div>


</div>
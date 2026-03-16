<?php

use Livewire\Component;
use App\Models\Subject;

new class extends Component
{
    public $subject_name;
    public function open()
    {
        $this->dispatch('opensubject');
    }

    public function save()
    {

        $code = $this->generate($this->subject_name);
        $subjectname = ucfirst($this->subject_name);
        $data = Subject::create([

            'name' => $subjectname,
            'code' => $code,
        ]);

        if ($data) {
            session()->flash('success', 'Inserted Successfully');
            $this->reset('subject_name');
            $this->dispatch('closesubject');
        } else {
            session()->flash('error', 'Something Went Wrong');
        }
    }

    public function generate($subject_name)
    {
        $subject = strtoupper(substr($subject_name, 0, 4));

        $last = Subject::where('code', 'like', $subject . '%')->orderBy('code', 'desc')->first();

        if ($last && $last->code) {

            $parts = explode('-', $last->code);
            $seq = intval($parts[1]) + 1;
        } else {
            $seq = 1;
        }

        return $subject . '-' . str_pad($seq, 2, '0', STR_PAD_LEFT);
    }

    public function getSubjectProperty(){
       return Subject::all();
    }
};
?>

<div>
    <div>
        <div class="container bg-white shadow-sm rounded-3 mb-2">
            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="d-flex justify-content-between align-items-center py-2 ">
                <h4>Add Subjects</h4>
                <button type="button" class="btn btn-primary" wire:click="open">Add Subject</button>
            </div>
        </div>
    </div>

    <!--modal-->

    <div class="modal fade" tabindex="-1" id="modalsubject">
        <div class="modal-dialog model-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: blueviolet;">
                    <h3 class="text-white">📖 Add Subject</h3>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label ">Subject:</label>
                            <input type="text" wire:model.defer="subject_name" class="form-control" placeholder="Enter Subject Name">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" wire:click="save" class="btn btn-primary">Add Subject</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!----table--->

    <div class="container mt-4 ">
        <h4 class="text-center mb-4">View All Subjects</h4>
        <table class="table table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Subject_Code</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                
                @foreach ($this->Subject as $subject)

                    <tr>
                        <td>{{ $subject->name }}</td>
                        <td>{{ $subject->code }}</td>
                        <td>{{ $subject->status }}</td>
                    </tr>
                
                @endforeach


            </tbody>


        </table>

    </div>


</div>
<?php

use Livewire\Component;
use App\Models\classe;

new class extends Component
{
    public $classname, $section;
    public function open()
    {
        $this->dispatch('Openmodal');
    }

    public function save()
    {

        $data = classe::create([

            'class_name' => $this->classname,
            'section' => $this->section,
        ]);

        session()->flash('success', 'Inserted Successfully');
        $this->reset('classname', 'section');
        $this->dispatch('closemodal');
    }

    public function getDataProperty()
    {

        return  classe::all();
    }
};
?>

<div>

    <div class="container bg-white shadow-sm rounded-3 mb-2">
        <div class="d-flex justify-content-between align-items-center py-2 ">
            <h4>Add Classes</h4>
            <button type="button" class="btn btn-primary" wire:click="open">Add Classes</button>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <!---Open Modal----->
    <div class="modal fade " tabindex="-1" data-bs-backdrop="static" id="modalshow">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color:blueviolet">
                    <h3 class="text-center text-white">&#xF4FA; Add Class</h3>
                </div>
                <div class="modal-body">


                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Class Name:</label>
                            <input type="text" class="form-control mb-2" wire:model.defer="classname" placeholder="Enter Class Name">
                        </div>

                        <!--Section--->

                        <div class="col-md-12">
                            <label class="form-label">Section:</label>
                            <input type="text" class="form-control mb-3" wire:model.defer="section" placeholder="Enter Section">
                        </div>
                    </div>


                    <div class="d-flex gap-2">
                        <button type="submit" wire:click="save" class="btn btn-primary">Add Class Now</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!----Table---->

    <div class="container mt-5">
        <h4 class="text-center mb-3">View All Classes</h4>

        <table class="table table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th >Id</th>
                    <th>Class Name</th>
                    <th >Section</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($this->Data as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->class_name }}</td>
                    <td>{{ $data->section }}</td>
                </tr>

                @endforeach


            </tbody>


        </table>


    </div>

</div>
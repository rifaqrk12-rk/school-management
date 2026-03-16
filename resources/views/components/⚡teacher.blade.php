<?php

use Livewire\Component;
use App\Models\teacher;

new class extends Component
{
    public $name, $email, $phone, $qualification, $address;
    public function open()
    {

        $this->dispatch('openteacher');
    }
    public function save()
    {

        teacher::create([

            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'qualification' => $this->qualification,
            'address' => $this->address
        ]);

        session()->flash('success', 'Inserted Successfully');
        $this->reset('name', 'email', 'phone', 'qualification', 'address');
        $this->dispatch('closeteacher');
    }

    public function getTeacherProperty(){

        $teacher=teacher::all();
        return $teacher;
    }
};
?>

<div>
    <div class="container bg-white shadow-sm rounded-3 mb-2">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="d-flex justify-content-between align-items-center py-2 ">
            <h4>Add Teacher</h4>
            <button type="button" class="btn btn-primary" wire:click="open">Add Teacher</button>
        </div>
    </div>

    <!----modal--->

    <div class="modal fade" tabindex="-1" id="modalteacher">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background:blueviolet">
                    <h3 class="text-white">👨‍🏫 Add Teachers </h3>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Enter Name:</label>
                            <input type="text" wire:model.defer="name" class="form-control mb-2" placeholder="Enter Name">
                        </div>
                    </div>

                    <!---phone-->
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Email:</label>
                            <input type="text" wire:model.defer="email" class="form-control mb-2" placeholder="Enter Email">
                        </div>
                    </div>



                    <!---phone-->
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Phone:</label>
                            <input type="text" wire:model.defer="phone" class="form-control mb-2" placeholder="Enter Phone">
                        </div>
                    </div>


                    <!---Qualification-->
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Qualification :</label>
                            <input type="text" wire:model.defer="qualification" class="form-control mb-2" placeholder="Enter Qualifications">
                        </div>
                    </div>

                    <!---Address-->
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Address :</label>
                            <input type="text" wire:model.defer="address" class="form-control mb-2" placeholder="Enter Address">
                        </div>
                    </div>

                    <button type="submit" wire:click="save" class="btn btn-primary">Add Teachers</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                </div>

            </div>
        </div>
    </div>


    <!--Table---->

    <div class="container mt-4">

        <h3 class="text-center mb-4">View All Teachers </h3>

        <table class="table table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Qualification</th>
                    <th>Address</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($this->Teacher as $teacher)
                    <tr>

                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->phone }}</td>
                        <td>{{ $teacher->qualification }}</td>
                        <td>{{ $teacher->address }}</td>
                        <td>{{ $teacher->status }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>


    </div>

</div>

</div>
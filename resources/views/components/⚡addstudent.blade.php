<?php

use Livewire\Component;
use App\Models\classe;
use App\Models\student;

new class extends Component
{
    public $classname, $selectedid, $section, $name, $father_name, $dob, $phone, $address, $email, $admission_no;
    public $suggestions = [];
    public $admission_date;
    public function open()
    {

        $this->dispatch('Openstudent');
    }

    public function updatedClassname()
    {

        if (strlen($this->classname) > 2) {
            $this->suggestions = classe::Where('class_name', 'like', '%' . $this->classname . '%')->limit(5)->get();
        } else {
            $this->suggestions = [];
        }
    }

    public function selected($id, $classname)
    {

        $data = classe::findOrFail($id);
        $this->selectedid = $data->id;
        $this->classname = $data->class_name;
        $this->section = $data->section;
        $this->suggestions = [];
    }

    public function save()
    {

        $admission_no = $this->generate($this->admission_date);

        student::create([

            'name' => $this->name,
            'father_name' => $this->father_name,
            'dob' => $this->dob,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'admission_no' => $admission_no,
            'class_id' => $this->selectedid,
            'admission_date' => $this->admission_date
        ]);

        $this->reset('name', 'father_name', 'dob', 'phone', 'address', 'email', 'admission_no');
        session()->flash('success', 'Inserted Successfully');
        $this->dispatch('closestudent');
    }

    public function generate($date)
    {

        $last = student::where('admission_no', 'like', $date . '-%')->orderBy('admission_no', 'desc')->first();

        if ($last && $last->admission_no) {

            $parts = explode('-', $last->admission_no);
            $seq = intval($parts[1]) + 1;
        } else {
            $seq = 1;
        }

        return $date . '-' . str_pad($seq, 2, '0', STR_PAD_LEFT);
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
                <h4>Add Students</h4>
                <button type="button" class="btn btn-primary" wire:click="open">Add Students</button>
            </div>
        </div>
    </div>


    <div class="modal fade" tabindex="-1" id="studentopen" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color:blue">
                    <h4 class="text-white">Add Students</h4>
                </div>

                <div class="modal-body">
                    <!---class-->
                    <div class="row mb-2 position-relative">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Class :</label>
                            <input type="text" wire:model.live="classname" placeholder="Search Class" class="form-control">

                            @if (!empty($suggestions))

                            @foreach ($suggestions as $suggest )

                            <div class="border-bottom p-2" wire:click="selected({{ $suggest->id }},'{{ $suggest->class_name }}','{{ $suggest->section }}')">
                                {{ $suggest->class_name }}{{ $suggest->section }}
                            </div>
                            @endforeach

                            @endif


                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Section</label>
                            <input type="text" wire:model.live="section" class="form-control" placeholder="section automatically added">
                        </div>

                    </div>



                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Name:</label>
                            <input type="text" wire:model="name" placeholder="Enter Name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Father Name:</label>
                            <input type="text" wire:model="father_name" placeholder="Enter Name" class="form-control ">
                        </div>
                    </div>

                    <!----dob and phone---->
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dob:</label>
                            <input type="date" wire:model="dob" placeholder="Enter Date of Birth" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone:</label>
                            <input type="text" wire:model="phone" placeholder="Enter Phone" class="form-control">
                        </div>
                    </div>


                    <!----Email and Address---->
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email:</label>
                            <input type="email" wire:model="email" placeholder="Enter Email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Address:</label>
                            <input type="text" wire:model="address" placeholder="Enter Address" class="form-control">
                        </div>
                    </div>


                    <!----admission no and class---->
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Admission Date:</label>
                            <input type="date" wire:model="admission_date" class="form-control">
                        </div>
                    </div>


                    <button type="submit" wire:click="save" class="btn btn-primary w-100">Add Student</button>



                </div>

            </div>
        </div>



    </div>


</div>
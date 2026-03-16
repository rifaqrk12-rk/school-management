<?php

use Livewire\Component;
use App\Models\period;

new class extends Component
{
    public $period, $starttime, $endtime;
    public function open()
    {

        $this->dispatch('openperiod');
    }

    public function save()
    {

        $period = ucfirst($this->period);
        $data = period::create([

            'name' => $period,
            'start_time' => $this->starttime,
            'end_time' => $this->endtime,
        ]);

        session()->flash('success', 'Period Inserted Successfully');
        $this->dispatch('closeperiod');
    }

    public function getPeriodProperty()
    {

        return Period::all();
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
                <h4>Add Periods</h4>
                <button type="button" class="btn btn-primary" wire:click="open">Add Periods</button>
            </div>
        </div>
    </div>


    <div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="addperiod">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: blue;">
                    <h3 class="text-white">Add Periods</h3>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Period :</label>
                            <input type="text" class="form-control mb-3" wire:model.defer="period" placeholder="Period 1,Period 2,Period 3">
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Start Time:</label>
                            <input type="time" class="form-control mb-3" wire:model.defer="starttime" placeholder="e.g 08:15,09:00">
                        </div>
                    </div>

                    <!--Endtime--->
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">End Time:</label>
                            <input type="time" class="form-control mb-3" wire:model.defer="endtime" placeholder="e.g 08:55">
                        </div>
                    </div>

                    <button type="submit" wire:click="save" class="btn btn-primary">Add Days</button>
                    <button type="submit" data-bs-dismiss="modal" class="btn btn-secondary">Close</button>

                </div>

            </div>


        </div>



    </div>

    <!--table--->

    <div class="container mt-4 ">
        <h4 class="text-center mb-4">View All Subjects</h4>
        <table class="table table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($this->Period as $period)

                <tr>
                    <td>{{ $period->name }}</td>
                    <td>{{ $period->start_time }}</td>
                    <td>{{ $period->end_time }}</td>
                </tr>

                @endforeach


            </tbody>


        </table>

    </div>



</div>
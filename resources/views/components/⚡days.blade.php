<?php

use Livewire\Component;
use App\Models\day;

new class extends Component
{
    public $day, $order;

    public function open()
    {

        $this->dispatch('openday');
    }


    public function save()
    {

        $day = ucfirst($this->day);

        $data = day::create([

            'name' => $day,
            'order' => $this->order
        ]);

        if($data){
            session()->flash('success','Day Add Successfully');
        }
        else{
            session()->flash('error','something went wrong');
        }
        $this->dispatch('closeday');
    }

    public function getDayProperty(){

        $day=day::all();
        return $day;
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
                <h4>Add Days</h4>
                <button type="button" class="btn btn-primary" wire:click="open">Add Days</button>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="addday">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: blue;">
                    <h3 class="text-white">Add Days</h3>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Enter Day:</label>
                            <input type="text" class="form-control mb-3" wire:model.defer="day" placeholder="e.g Monday,Tuesday">
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Enter Order:</label>
                            <input type="number" class="form-control mb-3" wire:model.defer="order" placeholder="e.g 1,2">
                        </div>
                    </div>

                    <button type="submit" wire:click="save" class="btn btn-primary">Add Days</button>
                    <button type="submit" data-bs-dismiss="modal" class="btn btn-secondary">Close</button>

                </div>

            </div>


        </div>



    </div>


    <!--table------>

        <table class="table mt-5">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Day</th>
                    <th>Order</th>
                </tr>
            </theads>

                <tbody>
                    @foreach ($this->Day as $day)

                        <tr>
                            <td>{{ $day->id }}</td>
                            <td>{{ $day->name }}</td>
                            <td>{{ $day->order }}</td>
                        </tr>
                    
                    @endforeach
                </tbody>


        </table>

</div>
<?php

use Livewire\Component;
use App\Models\classe;
use App\Models\day;
use App\Models\period;
use App\Models\timetable;
use Carbon\Carbon;

new class extends Component
{
    public $selectedid, $class_name, $section, $year;
    public function getClasProperty()
    {
        return classe::all();
    }

    public function viewtimetable($id)
    {
        $data = classe::findOrFail($id);
        $this->selectedid = $id;
        $this->class_name = $data->class_name;
        $this->section = $data->section;
        $this->dispatch('viewtimetable');
    }

    public function getTimetableProperty()
    {
        $date = Carbon::now()->toDateString();
        $timetable = timetable::with(['classes', 'days', 'periods', 'subjects', 'teachers'])
            ->where('class_id', $this->selectedid)->where('academic_year', $date)
            ->get();


        return $timetable->groupBy('day_id');
    }

    public function getDaysProperty()
    {
        return day::all();
    }

    public function getPeriodProperty()
    {
        return period::all();
    }
  
};
?>

<div>

    <table class="table">

        <thead class="table-dark">
            <tr>
                <th>Class Name</th>
                <th>Section</th>
                <th>Academic_year</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($this->Clas as $class)
            <tr>
                <td>{{ $class->class_name }}</td>
                <td>{{ $class->section }}</td>
                <td>
                    Academic Year: {{ Carbon::parse($year)->year }}</td>
                <td>
                    <button type="button" wire:click="viewtimetable({{ $class->id }})" class="btn btn-primary">View Timetable</button>

                </td>
            </tr>

            @endforeach
        </tbody>

    </table>


    <!-----Modal----->

    <div class="modal fade" tabindex="-1" id="showtimetable" id="printable-area">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header" style="background-color:blue">
                    <h4 class="text-white">View Timetable for {{ $class_name }}{{ $section }}</h4>
                </div>
                <div class="modal-body">

                    <table class="table">
                        <thead>
                            {{-- Row 1: Day + Time slots --}}
                            <tr>
                                <th>Day / Time</th> {{-- Pehla column --}}
                                @foreach ($this->Period as $periods)
                                <th>
                                    {{ $periods->name }}<br>

                                </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($this->Timetable as $dayId => $entries)
                            @php
                            $year=$entries->first()->academic_year;

                            @endphp
                            <tr>
                                {{-- Day name - pehli entry se --}}
                                <td><strong>{{ $entries->first()->days->name ?? 'Unknown' }}</strong></td>

                                {{-- Period columns --}}
                                @foreach ($this->Period as $period)
                                @php
                                // Is period ki entry dhundho
                                $entry = $entries->where('period_id', $period->id)->first();
                                @endphp
                                <td>
                                    @if($entry)
                                    <strong>{{ $entry->subjects->name }}</strong><br>
                                    <small>{{ $entry->teachers->name }}</small>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>

                        <strong>Academic Year: {{ Carbon::parse($year)->year }}</strong>
                    </table>

                    <div class="modal-footer">
                       
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="printTimetable()">
                            <i class="fas fa-print"></i> Print / Save as PDF
                        </button>
                    </div>
                </div>




            </div>



        </div>

    </div>


</div>
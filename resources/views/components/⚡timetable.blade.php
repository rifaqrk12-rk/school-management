<?php

use Livewire\Component;
use App\Models\classe;
use App\Models\Subject;
use App\Models\period;
use App\Models\teacher;
use App\Models\timetable;
use App\Models\class_subject_teacher;
use App\Models\day;
use Carbon\Carbon;

new class extends Component
{
    public $editid, $selectedclass;
    // Check karo ke $timetable array initialize hai?
    public $timetables = [];  // Yeh hona chahiye
    public function getClaseProperty()
    {

        return classe::all();
    }

    public function timetable($id)
    {

        $data = classe::findOrFail($id);
        $this->editid = $data->id;
        $this->selectedclass = $data->class_name;
        $this->timetables = [];
        $this->dispatch('opentimetable');
    }

    public function getDaysProperty()
    {
        return day::all();
    }


    public function getPeriodsProperty()
    {

        return period::all();
    }

    public function getDataProperty()
    {

        $data = class_subject_teacher::with('teacher', 'subject')->where('class_id', $this->editid)->get();
        return $data;
    }


    public function save()
    {

        $date = Carbon::now()->toDateString();

        $count = 0;
        foreach ($this->timetables as $dayid => $periods) {

            foreach ($periods as $periodid => $data) {

                if (!empty($data['subject_id']) && !empty($data['teacher_id'])) {


                    $existingtime = timetable::where('teacher_id', $data['teacher_id'])->where('day_id', $dayid)
                        ->where('period_id', $periodid)->where('academic_year', $date)->first();

                    if ($existingtime) {

                        $teachername = teacher::find($data['teacher_id'])->name;
                        $dayname = day::find($dayid)->name;
                        $periodname = period::find($periodid)->name;
                        $conflictingclass = classe::find($existingtime->class_id);

                        $conflicts[] = "{$teachername} already teaching in {$conflictingclass->class_name} 
                    {$conflictingclass->section} on {$dayname} {$periodname}
                    ";
                    } else {

                        timetable::updateOrCreate(
                            [

                                'class_id' => $this->editid,
                                'day_id' => $dayid,
                                'period_id' => $periodid,
                                'academic_year' => $date
                            ],

                            [
                                'subject_id' => $data['subject_id'],
                                'teacher_id' => $data['teacher_id']
                            ]
                        );
                        $count++;
                    }
                }
            }
        }

        if (!empty($conflicts)) {

            session()->flash('error', implode('<br>', $conflicts));
        } elseif ($count > 0) {
            session()->flash('success', "$count timetable entries saved successfully!");
            $this->dispatch('closetimetable');
        } else {
            session()->flash('error', 'No entries to save!');
        }


        $this->timetables = [];
    }
    public function resetTimetable()
    {
        $date = Carbon::now()->toDateString();

        // ✅ Saara data delete karo is class ka
        timetable::where('class_id', $this->editid)
            ->where('academic_year', $date)
            ->delete();

        // ✅ Timetable array bhi reset karo
        $this->timetables = [];

        // ✅ Success message
        session()->flash('success', 'Timetable reset successfully! You can create new one.');

        // ✅ Modal open rahega (close nahi karna)
    }
};
?>

<div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">

        <thead>
            <tr>
                <th>Class Name</th>
                <th>Section</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($this->Clase as $clas)
            <tr>
                <td>{{ $clas->class_name }}</td>
                <td>{{ $clas->section }}</td>
                <td>
                    <button type="button" wire:click="timetable('{{ $clas->id }}')" class="btn btn-primary">Timetable</button>
                </td>
            </tr>

            @endforeach

        </tbody>

    </table>


    <!---Modal-->

    <div class="modal fade" tabindex="-1" data-bs-backdrop="static" id="timetable" wire:ignore.self>
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background-color:blue">
                    <h4 class="text-white">TimeTable for {{ $selectedclass }}</h4>
                </div>

                <div class="modal-body">

                    {{-- 🔥 CONFLICTS YAHAN SHOW HONGE (Modal body ke top pe) --}}
                    @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading fw-bold">⚠️ Teacher Conflicts Found!</h5>
                                <p class="mb-0">Following teachers are already assigned at same time:</p>
                                <hr>
                                <div class="mt-2 text-dark">
                                    {!! session('error') !!} {{-- HTML render karega --}}
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <table class="table table-bordered">
                        <!-- Header Row -->
                        <thead>
                            <tr>
                                <th>Day</th>
                                @foreach ($this->Periods as $period)
                                <th><small>{{ $period->name }}</small></th>
                                @endforeach
                            </tr>
                        </thead>

                        <!-- Body Rows -->
                        <tbody>
                            <!-- Monday Row -->

                            @foreach ($this->Days as $day)

                            <tr>
                                <td>{{ $day->name }}</td>

                                {{-- Period 1 --}}
                                @foreach ($this->Periods as $period)

                                @if ($period->name=='Break')
                                <td>15 mints Break</td>

                                @else
                                <td>
                                    <select class="form-select mb-1" wire:model.live="timetables.{{ $day->id }}.{{ $period->id }}.subject_id">
                                        <option value="">--Select Subject--</option>
                                        @foreach ($this->Data as $assignment)
                                        <option value="{{ $assignment->subject->id }}">{{ $assignment->subject->name }}</option>
                                        @endforeach

                                    </select>

                                    @if (!empty($timetables[$day->id][$period->id]['subject_id']))
                                    <select class="form-select mt-1" wire:model.live="timetables.{{ $day->id }}.{{ $period->id }}.teacher_id">
                                        {{-- ✅ IMPORTANT: Empty option --}}
                                        <option value="">--Select Teacher--</option>
                                        @foreach ($this->Data->where('subject_id', $timetables[$day->id][$period->id]['subject_id']) as $assignment)
                                        <option value="{{ $assignment->teacher_id }}">
                                            {{ $assignment->teacher->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @endif


                                </td>

                                @endif



                                @endforeach

                            </tr>

                            @endforeach
                        </tbody>
                    </table>

                    {{-- Reset Button - Left side --}}
                    <div class="me-auto">
                        <button type="button" class="btn btn-danger" wire:click="resetTimetable"
                            onclick="return confirm('⚠️ Are you sure? This will delete ALL periods for this class!')">
                            <i class="fas fa-trash"></i> Reset Timetable
                        </button>
                        <button type="submit" wire:click="save" class="btn btn-primary">Generate Timetable</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>


                    </div>



                </div>


            </div>

        </div>

    </div>
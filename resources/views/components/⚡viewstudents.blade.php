<?php

use Livewire\Component;
use App\Models\student;
use App\Models\classe;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $classid, $classname, $section;

    public function getClasdataProperty()
    {
        return classe::all();
    }

    public function updatedClassid()
    {
        if ($this->classid) {
            $data = classe::findOrFail($this->classid);
            $this->classname = $data->class_name;
            $this->section = $data->section;
            $this->resetPage();
        } else {
            $this->reset(['classname', 'section']);
        }
    }

    public function getStudentsProperty()
    {
        if ($this->classid) {
            return student::where('class_id', $this->classid)->paginate(5);
        }
        return collect([]);
    }


    public function downloadCsv()
    {
        if (!$this->classid) {
            session()->flash('error', 'Select Class First');
            return;
        }

        $students = student::where('class_id', $this->classid)->get();

        if ($students->isEmpty()) {
            session()->flash('error', 'Is class mein koi student nahi hai');
            return;
        }

        // File name with class name (spaces hatane ke liye)
        $fileName = 'students-' . str_replace(' ', '-', $this->classname) . '.csv';

        // Callback function prepare karo
        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');

            // Header row (UTF-8 support ke liye)
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for UTF-8

            // Header row
            fputcsv($file, ['Name', 'Father Name', 'Date of Birth', 'Phone', 'Email', 'Address', 'Admission No']);

            // Data rows
            foreach ($students as $student) {
                fputcsv($file, [
                    $student->name,
                    $student->father_name,
                    $student->dob,
                    $student->phone,
                    $student->email,
                    $student->address,
                    $student->admission_no
                ]);
            }

            fclose($file);
        };

        // Return response with headers
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
};
?>

<div class="py-4">
    {{-- Header Section --}}
    <div class="container mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-primary mb-1">
                    <i class="fas fa-users me-2"></i>Students Directory
                </h2>
                <p class="text-muted">View and manage students by class</p>
            </div>
            <a href="{{ route('admin-dashb') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>

            @if ($classid)
            <button wire:click="downloadCsv" class="btn btn-success">
                <i class="fas fa-download me-2"></i>Download CSV
            </button>
            @endif

        </div>
    </div>

    {{-- Class Selection Card --}}
    <div class="container mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-secondary mb-2">
                            <i class="fas fa-school me-2"></i>Select Class
                        </label>
                        <select class="form-select form-select-lg" wire:model.live="classid">
                            <option value="">-- Choose a class --</option>
                            @foreach ($this->Clasdata as $data)
                            <option value="{{ $data->id }}">
                                {{ $data->class_name }} - Section {{ $data->section }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @if ($classid)
                    <div class="col-md-4">
                        <div class="bg-light p-3 rounded">
                            <small class="text-muted d-block">Selected Class</small>
                            <span class="fw-bold fs-5">
                                {{ $classname }} - Section {{ $section }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Students Table Section --}}
    @if ($classid)
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-user-graduate me-2"></i>
                        {{ $classname }} - Section {{ $section }} Students
                    </h5>
                    <span class="badge bg-primary rounded-pill">
                        Total: {{ $this->Students->total() }}
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Date of Birth</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Admission No</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->Students as $student)
                            <tr>

                                <td>{{ $student->name }}</td>
                                <td>{{ $student->father_name }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ \Carbon\Carbon::parse($student->dob)->format('d M, Y') }}
                                    </span>
                                </td>
                                <td>
                                    @if($student->phone)
                                    <a href="tel:{{ $student->phone }}" class="text-decoration-none">
                                        <i class="fas fa-phone me-1 text-primary"></i>
                                        {{ $student->phone }}
                                    </a>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->email)
                                    <a href="mailto:{{ $student->email }}" class="text-decoration-none">
                                        <i class="far fa-envelope me-1 text-primary"></i>
                                        {{ $student->email }}
                                    </a>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $student->address }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $student->admission_no }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-user-slash fa-3x mb-3"></i>
                                        <h5>No students found in this class</h5>
                                        <p>Add students to see them here</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if($this->Students->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex justify-content-center">
                    {{ $this->Students->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    {{-- No Class Selected --}}
    <div class="container">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body text-center py-5">
                <i class="fas fa-hand-pointer fa-3x text-primary mb-3"></i>
                <h5 class="text-secondary">Select a class to view students</h5>
                <p class="text-muted mb-0">Choose from the dropdown above</p>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Add this in your layout or section --}}
<style>
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .table td {
        font-size: 0.95rem;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        padding: 0.5rem 0.9rem;
    }
</style>
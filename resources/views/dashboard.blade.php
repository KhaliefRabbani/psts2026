@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
</div>

<div class="row">
    <!-- Total Students Card -->
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="card-text mb-1">Total Siswa</p>
                        <h3 class="card-title mb-0">{{ $totalStudents }}</h3>
                    </div>
                    <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Teachers Card -->
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="card-text mb-1">Total Guru</p>
                        <h3 class="card-title mb-0">{{ $totalTeachers }}</h3>
                    </div>
                    <i class="bi bi-person-badge" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Subjects Card -->
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="card-text mb-1">Total Mapel</p>
                        <h3 class="card-title mb-0">{{ $totalSubjects }}</h3>
                    </div>
                    <i class="bi bi-book" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Grades Card -->
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="card-text mb-1">Total Kelas</p>
                        <h3 class="card-title mb-0">{{ $totalGrades }}</h3>
                    </div>
                    <i class="bi bi-building" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

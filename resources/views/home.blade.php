@extends('layouts.app')

@section('content')
    @include('default')
    <div class="container mt-4 mb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Posisi</h5>
                    <canvas id="employeeChart"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Kelompok Umur</h5>
                    <canvas id="ageChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        new Chart(document.getElementById('employeeChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($counts),
                }],
            },
        });

        new Chart(document.getElementById('ageChart'), {
            type: 'doughnut',
            data: {
                labels: @json($ageLabels),
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: @json($ageCounts),
                }],
            },
        });
    </script>
@endpush

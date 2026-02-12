@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Input Data Proyek</h1>

    <!-- Form Input JSON -->
    <form id="projectForm">
        <div class="mb-3">
            <label for="projects" class="form-label">Masukkan Data Proyek (Format JSON)</label>
            <textarea class="form-control" id="projects" rows="20" placeholder='Contoh input: [{"name": "Project Alpha", "budget": 10000, "sub_projects": [{"name": "Alpha-1", "budget": 5000, "sub_projects": []}]}]'></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Kirim</button>
    </form>

    <!-- Modal hasil perhitungan -->
    <div class="modal fade" id="budgetModal" tabindex="-1" aria-labelledby="budgetModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="budgetModalLabel">Hasil Perhitungan Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="budgetResponseContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Submit form dengan AJAX
        $('#projectForm').submit(function(e) {
            e.preventDefault(); // Mencegah form untuk submit secara default

            var projects = $('#projects').val();

            // Cek jika input valid
            try {
                projects = JSON.parse(projects);
            } catch (e) {
                alert('Input bukan format JSON yang valid!');
                return;
            }

            // Kirim data ke API menggunakan AJAX
            $.ajax({
                url: '/api/calculate-budget',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                    projects: projects // Data JSON yang akan dikirim
                },
                success: function(response) {
                    // Tampilkan hasil perhitungan di modal
                    var content = `
                        <p>Total Anggaran: <strong>Rp ${response.totalBudget.toLocaleString()}</strong></p>
                    `;

                    $('#budgetResponseContent').html(content);

                    const modalEl = document.getElementById('budgetModal');
                    const budgetModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    budgetModal.show();
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan, silakan coba lagi.');
                }
            });
        });
    });
</script>
@endpush

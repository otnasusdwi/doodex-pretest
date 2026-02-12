@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Input Data Transaksi</h1>

        <!-- Form Input JSON -->
        <form id="transactionForm">
            <div class="form-group">
                <label for="transactions">Masukkan Data Transaksi (Array/JSON):</label>
                <textarea id="transactions" class="form-control" rows="20" placeholder='[{"amount": 600000, "status": "SUCCESS", "date": "2026-02-12"}, {"amount": 300000, "status": "SUCCESS", "date": "2026-02-13"}]'></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Submit</button>
        </form>

        <!-- Popup hasil cek loyalty -->
        <div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="responseModalLabel">Respons</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="responseContent"></div>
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
            $('#transactionForm').submit(function(e) {
                e.preventDefault(); // Mencegah form untuk submit secara default

                var transactions = $('#transactions').val();

                // Cek jika input valid
                try {
                    transactions = JSON.parse(transactions);
                } catch (e) {
                    alert('Input bukan format JSON yang valid!');
                    return;
                }

                // Kirim data ke API menggunakan AJAX
                $.ajax({
                    url: '/api/calculate-loyalty',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                        transactions: transactions // Data JSON yang akan dikirim
                    },
                    success: function(response) {
                        // Tampilkan hasil respons di popup modal
                        var content = `
                            <p>Total Poin: ${response.totalPoints}</p>
                            <p>Diskon yang didapat: ${response.maxDiscount}</p>
                            <p>Jumlah Transaksi Bernilai Tinggi: ${response.highValueTransactionCount}</p>
                        `;
                        $('#responseContent').html(content);
                        const modalEl = document.getElementById('responseModal');
                        const responseModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                        responseModal.show();
                    },
                    error: function(xhr, status, error) {
                        alert('Terjadi kesalahan, silakan coba lagi.');
                    }
                });
            });
        });
    </script>
@endpush

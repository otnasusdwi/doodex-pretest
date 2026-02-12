@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Input Data Biaya Pengiriman</h1>

    <form id="shipmentForm" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="fragile_shipment_distance" class="form-label">Jarak Fragile Shipment (km)</label>
            <input
                type="number"
                class="form-control"
                id="fragile_shipment_distance"
                name="fragile_shipment_distance"
                min="0"
                value="100">
        </div>

        <div class="mb-3">
            <label for="priority_shipment_distance" class="form-label">Jarak Priority Shipment (km)</label>
            <input
                type="number"
                class="form-control"
                id="priority_shipment_distance"
                name="priority_shipment_distance"
                min="0"
                value="50">
        </div>

        <button type="submit" class="btn btn-primary">Hitung</button>
    </form>

    <div id="shipmentError" class="alert alert-danger mt-3 d-none" role="alert"></div>

    <div class="modal fade" id="shipmentModal" tabindex="-1" aria-labelledby="shipmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shipmentModalLabel">Hasil Perhitungan Biaya Pengiriman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="shipmentResponseContent"></div>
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
        function formatRupiah(value) {
            return 'Rp ' + Number(value).toLocaleString('id-ID');
        }

        $('#shipmentForm').submit(function(e) {
            e.preventDefault();

            $('#shipmentError').addClass('d-none').text('');

            $.ajax({
                url: '/api/calculate-shipment',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    fragile_shipment_distance: $('#fragile_shipment_distance').val(),
                    priority_shipment_distance: $('#priority_shipment_distance').val()
                },
                success: function(response) {
                    const content = `
                        <p>Fragile Shipment: ${formatRupiah(response.fragileTotalCost)}</p>
                        <p>Priority Shipment: ${formatRupiah(response.priorityTotalCost)}</p>
                        <p>Total Biaya Pengiriman: ${formatRupiah(response.grandTotalCost)}</p>
                    `;

                    $('#shipmentResponseContent').html(content);

                    const modalEl = document.getElementById('shipmentModal');
                    const shipmentModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    shipmentModal.show();
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat().join(' ');
                        $('#shipmentError').removeClass('d-none').text(errors);
                        return;
                    }

                    $('#shipmentError').removeClass('d-none').text('Terjadi kesalahan, silakan coba lagi.');
                }
            });
        });
    });
</script>
@endpush
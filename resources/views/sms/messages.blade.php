@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card p-3">
            <h3 class="mb-3">📨 SMS Sending History</h3>

            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('dashboard') }}" class="btn btn-success">
                    Send SMS
                </a>
            </div>

            @if ($messages->isEmpty())
                <p>No SMS records found.</p>
            @else
                <div class="table-responsive">
                    <table id="smsTable" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Mobile</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Response</th>
                                <th>Sent By</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messages as $log)
                                @php
                                    $response = json_decode($log->response, true);
                                    $code = $response['response_code'] ?? null;
                                @endphp
                                <tr>
                                    <td>
                                        <a href="tel:{{ $log->mobile }}">{{ $log->mobile }}</a>
                                    </td>
                                    <td>{{ $log->message }}</td>
                                    <td>
                                        @if ($log->status == 'success')
                                            <span class="badge bg-success">Success</span>
                                        @else
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($code == 202)
                                            <span class="badge bg-success">{{ sms_response_text($code) }}</span>
                                        @elseif ($code)
                                            <span class="badge bg-danger">{{ sms_response_text($code) }}</span>
                                        @else
                                            <span class="badge bg-secondary">No Response</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->user?->name ?? 'Unknown User' }}</td>
                                    <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const table = document.getElementById('smsTable');
    if (!table) {
        return;
    }

    $('#smsTable').DataTable({
        responsive: true,
        paging: true,
        pageLength: 25,
        lengthChange: true,
        info: true,
        order: [[5, 'desc']],
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'pdfHtml5',
                text: '📄 Export PDF',
                className: 'btn btn-danger btn-sm'
            },
            {
                extend: 'print',
                text: '🖨️ Print Table',
                className: 'btn btn-success btn-sm'
            }
        ],
        language: {
            search: "🔍 Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ messages"
        }
    });
});
</script>
@endpush

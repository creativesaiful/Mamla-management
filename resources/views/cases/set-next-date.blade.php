@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-3">

        @if ($cases->isEmpty())
            <p>No cases need a next date.</p>
        @else
            <div class="table-responsive">
                <table id="set-next-date-table" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>মামলা নং</th>
                            
                            <th>বাদী</th>
                            <th>বিবাদী</th>
                            <th>মোবাইল</th>
                            <th>স্টেজ</th>
                            <th>কোর্ট </th>
                            <th>পঃ তাং</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cases as $case)
                            @php
                                $nextDate = $case->dates()
                                    ->where('next_date', '>', today())
                                    ->orderBy('next_date', 'asc')
                                    ->first();
                            @endphp
                            <tr>
                                <td>{{ $case->case_number }}</td>
                         
                                <td>{{ $case->plaintiff_name }}</td>
                                <td>{{ $case->defendant_name }}</td>
                                <td><a href="tel:{{ $case->client_mobile }}">{{ $case->client_mobile }}</a></td>
                                <td>{{ $nextDate?->short_order ?? 'Not Set' }}</td>
                                <td>{{ $case->court->court_name }}</td>
                                <td>
                                    @if ($nextDate)
                                        {{ $nextDate->next_date->format('d-M-Y') }}
                                    @else
                                        <span class="text-danger">Not Set</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($nextDate)
                                        <a href="{{ route('cases.date-edit', $nextDate->id) }}"
                                            class="btn btn-sm btn-danger">Edit Date</a>
                                    @else
                                        <a href="{{ route('cases.next-date-create', $case->id) }}"
                                            class="btn btn-sm btn-success">Set Next Date</a>
                                    @endif
                                    <a href="{{ route('cases.show', $case) }}" class="btn btn-sm btn-info">View</a>
                                </td>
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
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('set-next-date-table');
    if (!table) {
        return;
    }

    // DataTable
    $('#set-next-date-table').DataTable({
        dom: 'Bfrtip',
        paging: true,
        pageLength: 25,
        lengthChange: true,
        info: true,
        buttons: [
            { extend: 'pdfHtml5', text: '📄 Export PDF', className: 'btn btn-danger btn-sm', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'print', text: '🖨️ Print Table', className: 'btn btn-success btn-sm', exportOptions: { columns: ':not(:last-child)' } }
        ]
    });
});
</script>
@endpush

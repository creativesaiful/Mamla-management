@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-3">

        @if ($cases->isEmpty())
            <p>No cases scheduled for today.</p>
        @else
            <div class="table-responsive">
                <table id="today-cases-table" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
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
                                <td>
                                    <input type="checkbox" class="case-checkbox"
                                        data-mobile="{{ $case->client_mobile }}"
                                        data-case="{{ $case->case_number }}"
                                        data-date="{{ $nextDate ? $nextDate->next_date->format('d-m-Y') : 'Not Set' }}">
                                </td>
                                <td>{{ $case->case_number }}</td>
                         
                                <td>{{ $case->plaintiff_name }}</td>
                                <td>{{ $case->defendant_name }}</td>
                                <td><a href="tel:{{ $case->client_mobile }}">{{ $case->client_mobile }}</a></td>
                                <td>{{ $nextDate?->short_order ?? 'Not Set' }}</td>
                                <td>{{ $case->court->court_name }}</td>
                                <td data-order="{{ $nextDate?->next_date->format('Y-m-d') ?? '9999-12-31' }}">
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

            {{-- SEND SMS BUTTON --}}
            <button class="btn btn-success mt-3" onclick="showSmsModal()">Send SMS to Selected</button>
        @endif
    </div>
</div>

{{-- SMS MODAL --}}
<div class="modal fade" id="smsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('send.sms') }}" method="POST">
            @csrf
            <div class="modal-content p-3">

                <h4>Send SMS to Clients</h4>

                <label for="sms-message" class="form-label">SMS Message</label>
                <textarea id="sms-message" class="form-control mt-2" name="sms_text" rows="5" required>আপনার মামলা নং [case_number], আপনার মামলার পরবর্তী তারিখ [next_date]।</textarea>
                <div class="form-text">[case_number] এবং [next_date] প্রতিটি নির্বাচিত মামলার তথ্য দিয়ে স্বয়ংক্রিয়ভাবে বদলাবে।</div>

                {{-- HIDDEN INPUT FOR PHONE NUMBERS --}}
                <input type="hidden" name="mobiles" id="selectedMobiles">

                <button class="btn btn-primary mt-3">Send Now</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('today-cases-table');
    if (!table) {
        return;
    }

    // DataTable
    $('#today-cases-table').DataTable({
        dom: 'Bfrtip',
        paging: true,
        pageLength: 25,
        lengthChange: true,
        info: true,
        order: [],
        buttons: [
            { extend: 'pdfHtml5', text: '📄 Export PDF', className: 'btn btn-danger btn-sm', exportOptions: { columns: ':not(:first-child):not(:last-child)' } },
            { extend: 'print', text: '🖨️ Print Table', className: 'btn btn-success btn-sm', exportOptions: { columns: ':not(:first-child):not(:last-child)' } }
        ]
    });

    // Select all
    const selectAll = document.getElementById('select-all');
    selectAll?.addEventListener('change', function(e){
        document.querySelectorAll('#today-cases-table .case-checkbox').forEach(cb => cb.checked = e.target.checked);
    });
});

// Show SMS modal
function showSmsModal() {
    let selected = document.querySelectorAll('#today-cases-table .case-checkbox:checked');
    if(selected.length === 0) { alert('Please select at least one case.'); return; }

    let phones = [];
    selected.forEach(cb => phones.push(cb.dataset.mobile));

    document.getElementById('selectedMobiles').value = phones.join(',');
    
    const smsModal = new bootstrap.Modal(document.getElementById('smsModal'));
    smsModal.show();
}
</script>
@endpush

@extends('admin.layout.app')

@section('content')

 
<meta name="csrf-token" content="{{ csrf_token() }}">

 
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="page-title">Report Logs</h4>
        <p class="page-subtitle">Manage your sales and pivot report data efficiently.</p>

        <div class="col-12">
            <div class="card">
                <div class="card-datatable table-responsive"> {{-- Added table-responsive for better mobile view --}}
                    <table id="reportTable" class="datatables-users table display nowrap w-100"> {{-- Added nowrap and w-100 --}}
                        <thead>
                            <tr>
                                <th>S. No.</th>
                                <th>Location Name</th>
                                <th>Payout ID</th>
                                <th>Posting Date</th>
                                <th>Net Fee</th>
                                <th>Sale Report</th>
                                <th>Pivot Report</th>
                                <th class="text-center">Action</th> {{-- Centered action header --}}
                            </tr>
                        </thead>
                        <tbody>
                        @if($logs->isNotEmpty()) {{-- Check if collection is not empty --}}
                            @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->id }}</td>
                                <td>{{ $log->location_name ?? 'N/A' }}</td> {{-- Access via summary relationship --}}
                                <td>{{ $log->payout_id ?? 'N/A' }}</td> {{-- Access via summary relationship --}}
                                <td>{{ $log->posting_date ?? 'N/A' }}</td> {{-- Access via summary relationship --}}
                                <td>${{ number_format($log->net_fee ?? 0, 2) }}</td> {{-- Access via summary relationship, formatted --}}
                                <td>
                                    @if (!empty($log->pivot_group_report))
                                            <a onclick="confirmDownload('output', '{{ $log->pivot_group_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                             <span class="text-muted">File Not Available</span>
                                        @endif
                                </td>
                                <td>
                                    @if (!empty($log->sage_invoice_report))
                                            <a onclick="confirmDownload('sage', '{{ $log->sage_invoice_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                            <span class="text-muted">File Not Available</span>
                                        @endif
                                </td>
                                <td class="text-center"> {{-- Centered action column --}}
                                    <a class="btn-link btn-details" href="{{ route('summary', encrypt($log->id)) }}">
                                        <i class="fas fa-info-circle"></i> Details
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center py-4">No report logs available.</td> {{-- Adjusted colspan --}}
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="content-backdrop fade"></div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDownload(type, fileName) {
        Swal.fire({
            title: 'Confirm Download',
            html: `Are you sure you want to download the file:<br><strong>"${fileName.split('/').pop()}"</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Download',
            cancelButtonText: 'No, Cancel',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                fetch('/download-file', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ type, fileName })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.message || "File download failed."); });
                    }
                    return response.blob();
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = fileName.split('/').pop();
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                    Swal.fire('Downloaded!', 'Your file has been downloaded successfully.', 'success');
                })
                .catch(error => {
                    Swal.fire('Error', error.message || 'Could not download the file. Please try again.', 'error');
                    console.error('Download error:', error);
                });
            }
        });
    }
</script>
@endsection
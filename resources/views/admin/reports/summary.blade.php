@extends('admin.layout.app')

@section('content')
 
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <nav class="breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#" class="text-muted">Report</a></li>
                <li class="breadcrumb-item"><a href="{{ route('report-logs') }}" class="text-muted">Logs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Summary</li>
            </ol>
        </nav>

        <div class="row justify-content-center"> {{-- Centering the main card --}}
            <div class="col-12 col-lg-9 summary-card-col"> {{-- Adjusted to take 9 columns on large screens for centering effect --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title-sm"><i class="fas fa-info-circle"></i>Report Details Summary</h5>
                        <div class="row report-detail-row">
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Location Name:</span> <span class="report-value highlight">{{ $logs->location_name ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Posting Date:</span> <span class="report-value">{{ \Carbon\Carbon::parse($logs->posting_date)->format('m.d.Y') }}</span>
                            </div>
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Payout ID:</span> <span class="report-value">{{ $logs->payout_id ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Customer ID:</span> <span class="report-value">{{ $logs->customer_id ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Invoice Number:</span> <span class="report-value">{{ $logs->invoice_number ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Net Fee:</span> <span class="report-value">${{ number_format($logs->net_fee ?? 0, 2) }}</span>
                            </div>
                             <div class="col-sm-6 col-md-4 report-detail-item">
                                <span class="report-label">Report Generated At:</span> <span class="report-value">{{ \Carbon\Carbon::parse($logs->created_at)->format('m.d.Y H:i A') }}</span>
                            </div>
                        </div>

                         

                        <h6 class="file-section-title"><i class="fas fa-file-excel"></i>Output Reports</h6>
                        <div class="row">
                            <div class="col-6 file-card-container"> {{-- Full width column --}}
                                <div class="file-card">
                                    <div class="d-flex align-items-center file-info">
                                        <i class="fas fa-file-excel file-icon"></i>
                                        <div>
                                            <div class="file-name">Daily Revenue Entries</div>
                                        </div>
                                    </div>
                                    <div class="file-actions">
                                        @if (!empty($logs->pivot_group_report))
                                            <a onclick="confirmDownload('output', '{{ $logs->pivot_group_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                             <span class="text-muted">File Not Available</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 file-card-container"> {{-- Full width column --}}
                                <div class="file-card">
                                    <div class="d-flex align-items-center file-info">
                                        <i class="fas fa-file-excel file-icon"></i>
                                        <div>
                                            <div class="file-name">Sage Invoice</div>
                                        </div>
                                    </div>
                                    <div class="file-actions">
                                        @if (!empty($logs->sage_invoice_report))
                                            <a onclick="confirmDownload('sage', '{{ $logs->sage_invoice_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                            <span class="text-muted">File Not Available</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h6 class="file-section-title"><i class="fas fa-file-csv"></i>Input Files</h6>
                        <div class="row">
                            <div class="col-6 file-card-container"> {{-- Full width column --}}
                                <div class="file-card">
                                    <div class="d-flex align-items-center file-info">
                                        <i class="fas fa-file-csv file-icon csv"></i> {{-- Added 'csv' class for specific icon color --}}
                                        <div>
                                            <div class="file-name">Raw Sales Report</div>
                                        </div>
                                    </div>
                                    <div class="file-actions">
                                        @if (!empty($logs->sales_report))
                                            <a onclick="confirmDownload('sales', '{{ $logs->sales_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                            <span class="text-muted">File Not Available</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 file-card-container"> {{-- Full width column --}}
                                <div class="file-card">
                                    <div class="d-flex align-items-center file-info">
                                        <i class="fas fa-file-csv file-icon csv"></i> {{-- Added 'csv' class for specific icon color --}}
                                        <div>
                                            <div class="file-name">Payout Report</div>
                                        </div>
                                    </div>
                                    <div class="file-actions">
                                        @if (!empty($logs->payout_report))
                                            <a onclick="confirmDownload('payout', '{{ $logs->payout_report }}')" href="#" class="download-link">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                            <span class="text-muted">File Not Available</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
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
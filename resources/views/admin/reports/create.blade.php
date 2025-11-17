@extends('admin.layout.app')
@section('content')
<!-- Content wrapper -->
<div class="content-wrapper">
  <!-- Content -->
  <div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="page-title">Generate Report</h4>
  <p class="page-subtitle">Manage your sales and pivot report data efficiently.</p>

    <!-- Card with Form -->
    <div class="card mb-6">
      <form id="create-report" class="card-body" method="POST">
        @csrf
        <input type="hidden" name="invoice_order" id="invoice_order" value="" />
         <div class="row g-6">

          <!-- Select Dashboard -->
          <div class="col-md-4">
            <label class="form-label" for="dashboard">Select Dashboard</label>
            <select id="dashboard" class="select2 form-select" name="location_id">
              <option value="">Select</option>
              @if($locations)
                @foreach($locations as $location)
                  <option value="{{ $location->id }}" data-name="{{ preg_replace('/\s+/', '', $location->name) }}">{{ $location->name }}</option>
                @endforeach
              @endif
            </select>
            <div class="error location_id_error"></div>
          </div>

          <!-- Posting Date -->
          <div class="col-md-2">
            <label class="form-label" for="posting_date">Posting Date</label>
            <input type="text" id="posting_date" class="form-control dob-picker" placeholder="YYYY-MM-DD" name="posting_date" />
            <div class="error posting_date_error"></div>
          </div>

          <div class="col-md-6"></div>

          <!-- Payout ID -->
          <div class="col-md-6">
            <label class="form-label" for="payout_id">Payout ID*</label>
            <input type="text" id="payout_id" class="form-control" placeholder="32152" name="payout_id" />
            <div class="error payout_id_error"></div>
          </div>

          <!-- Customer ID -->
          <div class="col-md-6">
            <label class="form-label" for="customer_id">Customer ID</label>
            <input type="text" id="customer_id" class="form-control" placeholder="C-0003" name="customer_id" value="C-0003" readonly="" />
            <div class="error customer_id_error"></div>
          </div>

          <!-- Invoice Number -->
          <div class="col-md-6">
            <label class="form-label" for="invoice_number">Invoice No*</label>
            <input type="text" id="invoice_number" class="form-control" placeholder="001" name="invoice_number" />
            <div class="error invoice_number_error"></div>
          </div>

          <!-- Net Fee -->
          <div class="col-md-6">
            <label class="form-label" for="net_fee">Net Fee</label>
            <input type="text" id="net_fee" class="form-control" placeholder="120" name="net_fee" />
            <div class="error net_fee_error"></div>
          </div>

          <!-- Sales Report -->
          <div class="col-md-4">
            <label class="form-label" for="sales_report">Sales Report (xlsx/csv)*</label>
            <input type="file" id="sales_report" name="sales_report" class="form-control" accept=".csv" />
            <div class="error sales_report_error"></div>
          </div>

          <!-- Payout Report -->
          <div class="col-md-4">
            <label class="form-label" for="payout_report">Payout Report (xlsx/csv)*</label>
            <input type="file" id="payout_report" name="payout_report" class="form-control" multiple accept=".csv" />
            <div class="error payout_report_error"></div>
          </div>

        </div>

        <!-- Buttons -->
        <div class="pt-6">
          <button type="submit" class="btn btn-primary me-4">Save & Generate</button>
          <button type="reset" class="btn btn-label-secondary">Clear</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JS for auto-generating invoice number -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const dashboard = document.getElementById("dashboard");
    const postingDate = document.getElementById("posting_date");
    const invoiceField = document.getElementById("invoice_number");

    async function fetchInvoiceNumber() {
        const locationId = dashboard.value;
        const date = postingDate.value;

        if (!locationId || !date) {
            invoiceField.value = "";
            return;
        }

        try {
            const response = await fetch(`/api/get-invoice-number?location_id=${locationId}&posting_date=${date}`);
            const data = await response.json();

            if (response.ok) {
                invoiceField.value = data.invoice_number || "1";
                invoice_order.value = data.invoice_order || "1";
            } else {
                console.error("Error:", data.message || "Unable to fetch invoice number");
                invoiceField.value = "";
            }
        } catch (error) {
            console.error("Request failed:", error);
            invoiceField.value = "";
        }
    }

    $('#dashboard').on('change', fetchInvoiceNumber);
    postingDate.addEventListener("change", fetchInvoiceNumber);
});
</script>


@endsection

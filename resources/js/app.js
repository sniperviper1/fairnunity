import 'jquery';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// DataTables core + Bootstrap 5 integration + Responsive
import DataTable from 'datatables.net-bs5';
import 'datatables.net-responsive-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import 'datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css';

// Toastr
import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

// Initialize Toastr defaults
toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 5000,
};
window.toastr = toastr;

// Initialize DataTable
document.addEventListener("DOMContentLoaded", () => {
    new DataTable('#myTable', {
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
    });
});

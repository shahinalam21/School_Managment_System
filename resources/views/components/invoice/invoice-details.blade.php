<!-- Modal -->
<div class="modal animated zoomIn" id="details-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Invoice</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="invoice" class="modal-body p-3">
                    <div class="container-fluid">
                        <br/>
                        <div class="row">
                            <div class="col-8">
                                <span class="text-bold text-dark">BILLED TO </span>
                                <p class="text-xs mx-0 my-1">Name:  <span id="CName"></span> </p>
                                <p class="text-xs mx-0 my-1">Email:  <span id="CEmail"></span></p>
                                <p class="text-xs mx-0 my-1">User ID:  <span id="CId"></span> </p>
                            </div>
                            <div class="col-4">
                                <img class="w-40" src="{{"images/logo.png"}}">
                                <p class="text-bold mx-0 my-1 text-dark">Invoice</p>
                                <p class="text-xs mx-0 my-1">Date: {{ date('Y-m-d') }} </p>
                            </div>
                        </div>
                        <hr class="mx-0 my-2 p-0 bg-secondary"/>
                        <div class="row">
                            <div class="col-12">
                                <table class="table w-100" id="invoiceTable">
                                    <thead class="w-100">
                                    <tr class="text-xs text-bold">
                                        <td>Name</td>
                                        <td>Qty</td>
                                        <td>Total</td>
                                    </tr>
                                    </thead>
                                    <tbody  class="w-100" id="invoiceList">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr class="mx-0 my-2 p-0 bg-secondary"/>
                        <div class="row">
                            <div class="col-12">
                                <p class="text-bold text-xs my-1 text-dark"> TOTAL: <i class="bi bi-currency-dollar"></i> <span id="total"></span></p>
                                <p class="text-bold text-xs my-2 text-dark"> PAYABLE: <i class="bi bi-currency-dollar"></i>  <span id="payable"></span></p>
                                <p class="text-bold text-xs my-1 text-dark"> VAT(5%): <i class="bi bi-currency-dollar"></i>  <span id="vat"></span></p>
                                <p class="text-bold text-xs my-1 text-dark"> Discount: <i class="bi bi-currency-dollar"></i>  <span id="discount"></span></p>
                            </div>

                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-primary" data-bs-dismiss="modal">Close</button>
                <button onclick="PrintPage()" class="btn bg-gradient-success">Print</button>
            </div>
        </div>
    </div>
</div>


<script>
async function InvoiceDetails(cus_id, inv_id) {
    showLoader();
    try {
        let res = await axios.post("/invoice-details", { cus_id: cus_id, inv_id: inv_id });
        hideLoader();
        console.log(res);

        // Extract data from response
        const customer = res.data.customer_details;
        const totals = res.data.invoice_total;
        const products = res.data.invoice_products;

        // Update customer details
        if (customer) {
            document.getElementById('CName').innerText = customer.name || 'N/A';
            document.getElementById('CEmail').innerText = customer.email || 'N/A';
            document.getElementById('CId').innerText = customer.id || 'N/A';
        } else {
            console.error("Customer details are missing.");
        }

        // Update totals
        if (totals) {
            document.getElementById('total').innerText = totals.total || '0';
            document.getElementById('payable').innerText = totals.payable || '0';
            document.getElementById('vat').innerText = totals.vat || '0';
            document.getElementById('discount').innerText = totals.discount || '0';
        } else {
            console.error("Invoice totals are missing.");
        }

        // Update invoice products
        let invoiceList = $('#invoiceList');
        invoiceList.empty();

        if (Array.isArray(products)) {
                products.forEach(function (item) {
                    let row = `<tr class="text-xs">
                <td>${item.product?.name || 'Unknown'}</td>
                <td>${item.qty || 0}</td>
                <td>${item.sale_price || 0}</td>
            </tr>`;

                invoiceList.append(row);
            });
        } else {
            console.error("Products data is missing or not an array.");
        }


        // Show the modal
        $("#details-modal").modal('show');
    } catch (error) {
        hideLoader();
        console.error("Error fetching invoice details:", error);
        alert("Failed to fetch invoice details. Please try again later.");
    }
}

function PrintPage() {
let printContents = document.getElementById('invoice').innerHTML;
let originalContents = document.body.innerHTML;
document.body.innerHTML = printContents;
window.print();
document.body.innerHTML = originalContents;
setTimeout(function() {
    location.reload();
}, 1000);
}
</script>


  <!-- Modal -->
  <div class="modal fade rtl" id="add_product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">
            <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_categories()"></i>
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          
        </div>
      </div>
    </div>
  </div>

  <script>
    console.log('mo2men');
    
    // Get minimum stock based on selected attribute radios
    function getSelectedStock() {
        let stocks = [];

        // For each attribute group
        $('.option:checked').each(function () {
            let stock = parseInt($(this).nextAll('span').first().text());
            stocks.push(stock);
        });

        if (stocks.length === 0) {
            return null; // nothing selected yet
        }

        return Math.min(...stocks); // min stock controls everything
    }

    function updateQuantityLimit() {
        let available = getSelectedStock();

        if (available === null) return; // no attributes selected yet

        let qtyInput = $("#quantity");

        qtyInput.attr("max", available);

        if (available <= 0) {
            qtyInput.val(0);
            $(".btn_1").prop("disabled", true);
            toastr_error("الكمية غير متوفرة لهذا الاختيار");
        } else {
            // Ensure quantity doesn't exceed available
            qtyInput.val(1);
            $(".btn_1").prop("disabled", false);
        }
    }

    // When user selects an option (radio button)
    $(document).on('change', '.option', function () {
        updateQuantityLimit();
    });

    // Trigger default selection on modal open
    $('#add_product_modal').on('shown.bs.modal', function () {
        // If first radio is auto-selected
        $('.option:checked').trigger('change');
    });

</script>

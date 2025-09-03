<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<? if($Pagename !='add-products.php') { ?><script src="assets/js/jquery.min.js"></script><? } ?>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="assets/plugins/chartjs/js/Chart.min.js"></script>
<script src="assets/plugins/chartjs/js/Chart.extension.js"></script>
<script src="assets/js/index.js"></script>
<!--app JS-->


<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script>


$(document).ready(function() {
$('#example, #example1').DataTable({
paging: true,
<? if($Pagename =='manage-make.php' || $Pagename =='manage-policy.php' || $Pagename =='manage-customer.php' || $Pagename =='manage-user.php'){?>
pageLength: 25,
<? } ?>
    });	


} );
</script>
<script>
$(document).ready(function() {
var table = $('#example2').DataTable( {
lengthChange: false,

pageLength: 1500,

buttons: [ 'copy', 'excel', 'pdf', 'print'] 
} );

table.buttons().container()
.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
} );
</script>

<script src="assets/plugins/select2/js/select2.min.js"></script>
<!-- <script src="assets/js/ui-auto.js"></script> -->
<script>
$('.single-select').select2({
theme: 'bootstrap4',
width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
placeholder: $(this).data('placeholder'),
allowClear: Boolean($(this).data('allow-clear')),
});
$('.single-search').select2({
theme: 'bootstrap4',
width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
placeholder: $(this).data('placeholder'),
maximumSelectionLength: 1,
allowClear: Boolean($(this).data('allow-clear')),
});

$('.multiple-select').select2({
theme: 'bootstrap4',
width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
placeholder: $(this).data('placeholder'),
allowClear: Boolean($(this).data('allow-clear')),
});
</script>

	<script>
		$(function () {
			$('[data-bs-toggle="popover"]').popover();
			$('[data-bs-toggle="tooltip"]').tooltip();
		})

// $(function(){
// var products = [<?=$procts_listname; ?>];
// $("#autocomplete").autocomplete({
// source: products,
// select: function(event, ui) { 
// $("#autocomplete").val(ui.item.value); 
// }
// });

// });
</script>
	
<!--app JS-->
<script src="assets/js/app.js"></script>
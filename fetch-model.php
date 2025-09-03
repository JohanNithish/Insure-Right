<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$make = $_POST['make'];

 ?>
<select class="single-select" data-placeholder="Choose anything" name="model" onchange="gettype(this.value);" id="model" required>
<? 
$sql_model=mysqli_query($conn,"select * from  model where status='1' and make='$make'  ORDER BY model asc"); 
if(mysqli_num_rows($sql_model)>>0){
?>
<option value="">Select Model</option>
<?
while($row_model=mysqli_fetch_array($sql_model))
{
?>
<option value="<?=$row_model['model']?>" <? if($row_model['model'] == $model) { ?>selected<? } ?> ><?=$row_model['model'];?></option>
<?
} }else{
?><option value="">No model found</option><?
}
?>
</select><script>$('.single-select').select2({
    theme: 'bootstrap4',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
	// maximumSelectionLength: 1,
    allowClear: Boolean($(this).data('allow-clear')),
});</script> 
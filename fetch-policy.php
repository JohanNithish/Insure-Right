<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$company = $_POST['company'];

 ?>
<select class="single-select" data-placeholder="Choose anything" name="policy_name" id="policy_name" required>
<? 
$sql_policy=mysqli_query($conn,"select * from  policy where status='1' and company_name='$company'  ORDER BY policy_name asc"); 
if(mysqli_num_rows($sql_policy)>>0){
?>
<option value="">Select Policy</option>
<?
while($row_policy=mysqli_fetch_array($sql_policy))
{
?>
<option value="<?=$row_policy['policy_name']?>" <? if($row_policy['policy_name'] == $policy_name) { ?>selected<? } ?> ><?=$row_policy['policy_name'];?></option>
<?
} }else{
?><option value="">No policy found</option><?
}
?>
</select><script>$('.single-select').select2({
    theme: 'bootstrap4',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
	// maximumSelectionLength: 1,
    allowClear: Boolean($(this).data('allow-clear')),
});</script> 
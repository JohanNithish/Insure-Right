<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');  

if(isset($_POST['Submit'])){
if($Submit=='Update Remarks'){

if($remarks_type=='Follow Up'){
$follow_up_time=$follow_hour.':'.$follow_min.' '.$follow_meridiem;
$location='list-followup.php';	
}
else{
$location='lost-policy.php';	
}
$update_commission=mysqli_query($conn,"update vehicle set remarks_type='$remarks_type', remarks='$remarks', follow_up='$follow_up', follow_up_time='$follow_up_time', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' where id='$MainId' ");
if($update_commission)
{
$msg = 'Remarks Updated Successfully';
header('Location:'.$location.'?msg='.$msg);	
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
}


if($type=='expired' || 	$type==""){
$subquery=" and ip.red < '$currentDate'";
$type="expired";
}
else{
if($type=='30'){
$start_number='16';
}elseif($type=='15'){
$start_number='11';	
}else{$start_number='0';}
$subquery=" and (datediff(ip.red, '$currentDate') between $start_number and $type)";
}




?>


<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="d-flex gap-2 mb-4">
<div class="mt-1">
<label for="inputAddress" class="form-label width-100" >Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio0" value="expired" <? if($type=='expired'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio0">Expired</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio1" value="10" <? if($type=='10'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio1">< 10 Days</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio2" value="15" <? if($type=='15'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio2">< 15 Days</label>
</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio3" value="30" <? if($type=='30'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio3">< 30 Days</label>
</div>

</div>

<div class="col-md-1 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<?
$select_policy=mysqli_query($conn, "select ip.*, v.vehicle_number, v.make, v.follow_up, v.follow_up_time, v.model, v.customer_name from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy on ip.insurance_id = latest_policy.insurance_id and ip.red = latest_policy.max_red where 1=1 and v.remarks_type!='Lost' $subquery order by ip.red asc"); 

if(mysqli_num_rows($select_policy)>>0){ 
?>

<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>RED</th>
<th>Customer Details</th>
<th>Vehicle Details</th>
<th>Policy Details</th>
<th>Policy Copy</th>
<th>Renewal</th>
<th>Remarks</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<? 
$SNo = 0;
while($row_policy=mysqli_fetch_array($select_policy))
{ 
$SNo = $SNo + 1; 
$id=$row_policy['id'];
$customer_name=$row_policy['customer_name'];
$customer_id=$row_policy['customer_id'];
$insurance_id=$row_policy['insurance_id'];
$make=$row_policy['make'];
$model=$row_policy['model'];
$mobile=$row_policy['mobile'];
$category=$row_policy['category'];
$vehicle_number=$row_policy['vehicle_number'];
$make=$row_policy['make'];
$model=$row_policy['model'];
$total_amount=$row_policy['total_amount'];
$policy_copy=$row_policy['policy_copy'];
$company_name=$row_policy['company_name'];
$policy_name=$row_policy['policy_name'];
$follow_up=$row_policy['follow_up'];
$policy_number=$row_policy['policy_number'];
$rsd = date('Y-m-d', strtotime($row_policy['rsd']));
$red = date('Y-m-d', strtotime($row_policy['red']));
$follow_up_time=$row_policy['follow_up_time'];
$email=$row_policy['email'];
$diff = (new DateTime($currentDate))->diff(new DateTime($red));
$days = (int) $diff->format('%r%a'); // signed number of days
if ($days > 1) {
    $rem_date= "$days days";
}
elseif ($days > 0) {
    $rem_date= "$days day";
} elseif ($days == 0) {
    $rem_date= "Exp.: Today";
} else {
    $rem_date= "Expired";
}
$created_datetime=$row_policy['created_datetime'];


?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($red))?><br>
<span class="text-danger fw-bold">(<?=$rem_date; ?>)</span></td>
<td><?=$customer_name; ?><br><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$vehicle_number; ?><br><?=$make;?><br><?=$model;?><br><?=$category;?></td>
<td><?=$company_name; ?><br><?=$policy_name; ?></td>
<td><a href="uploads/policy-documents/<?=$policy_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a></td>
<td>
<?if($status==0){?>
<a href="renewal-policy.php?id=<?=$insurance_id ?>" class="btn btn-warning">Renewal</a>
<? }else{echo "-";} ?>
</td>
<td>
<? if($follow_up!='0000-00-00'){echo '<p class="mb-2 d-flex">Follow Up: <b>'.date('d-m-Y', strtotime($follow_up)).' <br> '.$follow_up_time.'</b></p>';}
?> 
<a type="button"  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getremarks(<?=$insurance_id;?>)">Remarks</a>
</td>
<td class="d-flex gap-2">
<div class="d-flex gap-2 order-actions">
<a href="view-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="View"><i class="lni lni-eye"></i></a>
</div>

<!-- <a href="new-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a> -->
<!-- <a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='existing-policy.php?act=delete&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a> -->

</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? }else{echo "No Records Found";}  ?>

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-x">
<div class="modal-content">

<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary my-2">
<div class="card-body p-5">

<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>
<script>
function showcommission(val){
if (val == 'Lost') {
$('#output-box').html('<div class="col-md-12" ><label for="inputFirstName" class="form-label">Reason</label><textarea class="form-control" name="remarks"></textarea></div>');
} else if (val == 'Follow Up') {
$('#output-box').html('<div class="col-md-12" ><label for="inputFirstName" class="form-label">Follow Up</label><input type="date" class="form-control" name="follow_up"></div><div class="col-12"><label for="inputFirstName" class="form-label">Follow Up Time</label><div class="row"><div class="col-lg-4 pe-0 ps-8"><select class="form-select" name="follow_hour" id="follow_hour" required><option value="">Hour</option>	<? for($i=1; $i<=12; $i++){?><option value="<?=$i;?>" <? if($i == $Follow_up_time[0]) { ?>selected<? } ?>><?=$i;?></option><?}?></select>	</div><div class="col-lg-4 pe-0 ps-1"><select class="form-select" name="follow_min" id="follow_min" required><option value="">Minutes</option>	<option value="00" <? if($Follow_up_time[1] == '00' || $Follow_up_time[1]=='' ) { ?>selected <? } ?>>00</option><option value="15" <? if($Follow_up_time[1] == '15') { ?>selected <? } ?>>15</option><option value="30" <? if($Follow_up_time[1] == '30') { ?>selected <? } ?>>30</option><option value="45" <? if($Follow_up_time[1] == '45') { ?>selected <? } ?>>45</option></select>	</div><div class="col-lg-4 pe-2 ps-1"><select class="form-select" name="follow_meridiem"><option value="AM" <? if($Follow_up_time[2] == 'AM') { ?>selected <? } ?>>AM</option><option value="PM" <? if($Follow_up_time[2] == 'PM') { ?>selected <? } ?>>PM</option></select>	</div></div></div><div class="col-md-12" ><label for="inputFirstName" class="form-label">Remarks</label><textarea class="form-control" name="remarks"></textarea></div>');
}
}
function getremarks(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=remarks",
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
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

$update_commission=mysqli_query($conn,"update vehicle set remarks_type='$remarks_type', remarks='$remarks', follow_up='$follow_up', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' where id='$MainId' ");
if($update_commission)
{
$msg = 'Remarks Updated Successfully';
header('Location:upcoming-renewal.php?msg='.$msg);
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

<?
$select_policy=mysqli_query($conn, "select ip.*, v.vehicle_number, v.make, v.remarks, v.model, v.customer_name from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy on ip.insurance_id = latest_policy.insurance_id and ip.red = latest_policy.max_red where 1=1 and v.remarks_type='Lost' order by ip.red asc"); 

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
<th>Reason</th>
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
$remarks=$row_policy['remarks'];
$policy_number=$row_policy['policy_number'];
$rsd = date('Y-m-d', strtotime($row_policy['rsd']));
$red = date('Y-m-d', strtotime($row_policy['red']));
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
<td><a href="uploads/policy-documents/<?=$policy_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="40px"></a></td>
<td>
<?if($status==0){?>
<a href="renewal-policy.php?id=<?=$insurance_id ?>" class="btn btn-warning">Renewal</a>
<? }else{echo "-";} ?>
</td>
<td>
<?=$remarks;?>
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
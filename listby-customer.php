<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');  

//$currentDate = date('Y-m-d', strtotime("2025-05-04"));

// if($act=='delete' && $ID>0) 
// {
// $customer_DeleteValues = mysqli_query($conn,"delete from insurance_policy where id ='$ID' ");
// if($customer_DeleteValues)
// {
// $alert_msg = 'Policy Details Deleted Successfully';
// header('Location:existing-policy.php?alert_msg='.$alert_msg);
// }
// else
// {
// $alert_msg = 'Could not able to delete try once again!!!';
// header('Location:existing-policy.php?alert_msg='.$alert_msg);
// }
// }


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
<div class="d-flex gap-2">

<div class="col-md-4 mb-20">
<label for="inputLastName" class="form-label mt-20">Customer Name/ID</label>
<select class="single-search" data-placeholder="Choose anything" multiple="multiple" name="mobile" id="customer_id" >
<? 
$sql_customer=mysqli_query($conn,"select * from  customer where status='1' ORDER BY customer_name asc"); 
while($row_customer=mysqli_fetch_array($sql_customer))
{
?>
<option value="<?=$row_customer['mobile']?>" <? if($row_customer['mobile'] == $mobile) { ?>selected<? } ?> ><?=$row_customer['customer_name'];?> (<?=str_pad($row_customer['id'], 5, '0', STR_PAD_LEFT); ?>)</option>
<?
}
?>
</select>

</div>




<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<?
if($mobile!=''){
	$subquery.= " and mobile='$mobile'";

$select_policy=mysqli_query($conn, "select * from vehicle where 1=1 $subquery order by id "); 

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
<th>RSD</th>
<th>RED</th>
<th>Customer Details</th>
<th>Vehicle Details</th>
<th>Policy Details</th>
<th>Policy Copy</th>
<th>Status</th>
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

$make=$row_policy['make'];
$model=$row_policy['model'];
$mobile=$row_policy['mobile'];
$category=$row_policy['category'];
$vehicle_number=$row_policy['vehicle_number'];
$make=$row_policy['make'];
$model=$row_policy['model'];
$category=$row_policy['category'];
$total_amount=$row_policy['total_amount'];
$select_policy_copy=mysqli_query($conn, "select * from insurance_policy where insurance_id = '$id' and ((rsd <= '$currentDate' and red >= '$currentDate')or red <= '$currentDate') order by red desc, red desc limit 1");
$row_policy_copy=mysqli_fetch_array($select_policy_copy);
$policy_copy=$row_policy_copy['policy_copy'];
$company_name=$row_policy_copy['company_name'];
$policy_name=$row_policy_copy['policy_name'];
$policy_number=$row_policy_copy['policy_number'];
$rsd = date('Y-m-d', strtotime($row_policy_copy['rsd']));
$red = date('Y-m-d', strtotime($row_policy_copy['red']));
$email=$row_policy['email'];
$created_datetime=$row_policy['created_datetime'];
$status=$row_policy['status'];
if ($currentDate >= $rsd && $currentDate <= $red) {
    $policy_status = '<div class="d-inline-block p-2 rounded-2 btn-success">Active</div>';
} else {
    $policy_status = '<div class="d-inline-block p-2 rounded-2 btn-danger">Expired</div>';
}

?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($row_policy_copy['rsd'])); ?></td>
<td><?=date('d-m-Y', strtotime($row_policy_copy['red'])); ?></td>
<td><?=$customer_name; ?><br><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$vehicle_number; ?><br><?=$make;?><br><?=$model;?><br><?=$category;?></td>
<td><?=$company_name; ?><br><?=$policy_name; ?></td>
<td><a href="uploads/policy-documents/<?=$policy_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a></td>
<td><?=$policy_status;?></td>
<td>
<div class="d-flex gap-2 order-actions">
<a href="list-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="View"><i class="lni lni-eye"></i></a>
<!-- <a href="new-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a> -->
<!-- <a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='existing-policy.php?act=delete&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a> -->
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } }else{ echo "Please select a customer";} ?>


<?php
}
include 'template.php';
?>
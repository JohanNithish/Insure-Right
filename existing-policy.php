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
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");//date('Y-m-d', strtotime('-1 month'))
$endDate=date('Y-m-t');
$type='rsd';
$subquery=" and (date(".$type.") BETWEEN '".$fromDate."' and '".$endDate."')";
}else{
$subquery=" and (date(".$type.") BETWEEN '".$fromDate."' and '".$endDate."')";	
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
<div class="d-flex gap-2">
<div class="mt-1">
<label for="inputAddress" class="form-label width-100" >Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio1" value="rsd" <? if($type=='rsd'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio1">RSD</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="inlineRadio2" value="red" <? if($type=='red'){echo "checked";}?> >
<label class="form-check-label" for="inlineRadio2">RED</label>
</div>

</div>
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<?  

$select_policy=mysqli_query($conn,"select ip.*, (select max(id) from insurance_policy o2 WHERE o2.insurance_id = ip.insurance_id ) AS last_id from insurance_policy ip where 1=1 $subquery order by id desc");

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
<th>RSD / RED</th>
<th>Customer<br>Details</th>
<th>Vehicle<br>Details</th>
<th>Policy<br>Details</th>
<th>Premium<br>Amount</th>
<th>Policy<br>Copy</th>
<th>Renewal</th>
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
$insurance_id=$row_policy['insurance_id'];

$select_insurance=mysqli_query($conn,"select vehicle_number, customer_id, customer_name, make, model from vehicle where id='$insurance_id' ");
$row_insurance=mysqli_fetch_array($select_insurance);
$company_name=$row_policy['company_name'];
$vehicle_number=$row_insurance['vehicle_number'];
$make=$row_insurance['make'];
$model=$row_insurance['model'];

$last_id = $row_policy['last_id'];




$customer_name=$row_insurance['customer_name'];
$customer_id=$row_insurance['customer_id'];
$mobile=$row_policy['mobile'];

$policy_name=$row_policy['policy_name'];
$policy_number=$row_policy['policy_number'];
$rsd=$row_policy['rsd'];
$red=$row_policy['red'];

$total_amount=$row_policy['total_amount'];
$policy_copy=$row_policy['policy_copy'];
$created_datetime=$row_policy['created_datetime'];
$status=$row_policy['status'];


?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($rsd))?> to
<br><?=date('d-m-Y', strtotime($red))?></td>
<td><?=$customer_name; ?><br><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$vehicle_number; ?><br><?=$make; ?><br><?=$model; ?></td>
<td><?=wordwrap($company_name,15,"<br>\n"); ?><br><?=$policy_name; ?></td>
<td>₹<?=$total_amount; ?></td>
<td><a href="uploads/policy-documents/<?=$policy_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a></td>
<td>
<?if($id == $last_id){?>
<a href="renewal-policy.php?id=<?=$insurance_id ?>" class="btn btn-warning px-2">Renewal</a>
<? }else{
	echo "-";
} ?>
</td>
<td>
<div class="d-flex gap-2 ">
<div class="order-actions d-flex gap-2">
<a href="view-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="View"><i class="lni lni-eye"></i></a>
<a href="new-policy.php?id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a>
</div>

</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>


<?php
}
include 'template.php';
?>
<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$Usertype=$_SESSION['USERTYPE'];
if($Usertype!=0){
header('Location:home.php');
}
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');  


if(isset($_POST['Submit'])){
if($Submit=='Update IRDA'){

$update_commission=mysqli_query($conn,"update insurance_policy set irda='$irda', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' where id='$MainId' ");
if($update_commission)
{
$msg = 'IRDA Updated Successfully';
header('Location:list-commission.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

if($Submit=='Update Incentive'){

$update_commission=mysqli_query($conn,"update insurance_policy set incentive='$incentive', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' where id='$MainId' ");
if($update_commission)
{
$msg = 'Incentive Updated Successfully';
header('Location:list-commission.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}



if($Submit=='Update'){

$update_commission=mysqli_query($conn,"update insurance_policy set paid='$paid', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' where id='$MainId' ");
if($update_commission)
{
$msg = 'Reference Payment Updated Successfully';
header('Location:list-commission.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}


}

if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}



$select_tot=mysqli_query($conn,"select coalesce(sum(irda),0) as Total_irda, coalesce(sum(incentive),0) as Total_incentive, coalesce(sum(paid),0) as Total_paid from insurance_policy where irda!='' and incentive!='' and (date(rsd) BETWEEN '".$fromDate."' and '".$endDate."')");


$rows_total=mysqli_fetch_array($select_tot);
$Total_irda=$rows_total['Total_irda'];
$Total_incentive=$rows_total['Total_incentive'];
$Total_paid=$rows_total['Total_paid'];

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
<div class="pb-3 d-flex gap-4">
<h5>Total IRDA: <small class="text-theme ">₹ <? echo round($Total_irda, 2);?></small></h5>
<h5>Total Incentive: <small class="text-theme ">₹ <? echo round($Total_incentive, 2);?></small></h5>
<h5>Total Ref. Paid: <small class="text-theme ">₹ <? echo round($Total_paid, 2);?></small></h5>
<h5>Total Commission: <small class="text-theme ">₹ <? echo round($Total_irda+$Total_incentive, 2);?></small></h5>
<h5>Total Profit: <small class="text-theme fw-bold">₹ <? echo round($Total_irda+$Total_incentive-$Total_paid, 2);?></small></h5>
</div>
<?  


$select_policy=mysqli_query($conn,"select ip.*, v.vehicle_number, v.customer_id, v.customer_name, v.mobile, v.make, v.model  from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id where irda!='' and incentive!=''  and (date(rsd) BETWEEN '".$fromDate."' and '".$endDate."') order by ip.id desc");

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
<th>Commission</th>
<th>Ref. Paid</th>
<th>Profit</th>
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
$customer_name=$row_policy['customer_name'];
$mobile=$row_policy['mobile'];

$company_name=$row_policy['company_name'];
$customer_id=$row_policy['customer_id'];
$policy_name=$row_policy['policy_name'];
$rsd=$row_policy['rsd'];
$red=$row_policy['red'];
$reference=$row_policy['reference'];
$irda=$row_policy['irda'];

$vehicle_number=$row_policy['vehicle_number'];
$make=$row_policy['make'];
$model=$row_policy['model'];

$incentive=$row_policy['incentive'];
if($row_policy['paid']!=''){
$paid=$row_policy['paid'];
}else{
$paid=0;
}
$total_amount=$row_policy['total_amount'];
$policy_copy=$row_policy['policy_copy'];
$created_datetime=$row_policy['created_datetime'];
$status=$row_policy['status'];
if($irda!=''){
$Irda='<div class="d-flex gap-2 order-actions order-action-small align-items-center"><p class="mb-1">IRDA: <b class="text-theme"><br>₹'.$irda.'</b></p> <a type="button" class="ms-1 text-dark" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="editCommission('.$id.', \'irda\')"><i class="bx bx-edit"></i></a></div>';
}else{
$Irda='';
}
if($incentive!=''){
$Incentive='<div class="d-flex gap-2 order-actions order-action-small align-items-center"><p class="mb-1">Incentive: <b class="text-theme"><br>₹'.$incentive.'</b></p> <a type="button" class="ms-1 text-dark" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="editCommission('.$id.', \'incentive\')"><i class="bx bx-edit"></i></a></div>';
}else{
$Incentive='';
}
$profit=$irda+$incentive-$paid;
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($rsd))?> to
<br><?=date('d-m-Y', strtotime($red))?></td>
<td><?=$customer_name; ?><br><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$vehicle_number; ?><br><?=$make; ?><br><?=$model; ?></td>
<td><?=$company_name; ?><br><?=$policy_name; ?></td>
<td>₹<?=$total_amount; ?></td>
<td >
<?=$Irda.$Incentive;?>
</td>
<td>
<div class="d-flex gap-2 order-actions order-action-small align-items-center"><p class="text-theme mb-0 fw-bold"> ₹<?if($paid!=''){ echo $paid;}else{echo "0";}?></p> <a type="button" class="ms-1 text-dark" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="editCommission(<?=$id;?>, 'paid')"><i class="bx bx-edit"></i></a></div>

</td>
<td><?='<b class="text-theme">₹'.$profit.'</b>';?>
</td>

</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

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
function editCommission(val,act){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act="+act,
success: function(result){
$("#output").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>
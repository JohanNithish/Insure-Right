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
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}

$select_tot=mysqli_query($conn,"select coalesce(sum(irda),0) as Total_irda, coalesce(sum(incentive),0) as Total_incentive, coalesce(sum(paid),0) as Total_paid from insurance_policy where irda!='' and incentive!='' and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')");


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

// $select_policy=mysqli_query($conn, "select v.*, c.email from vehicle i inner join customer c on v.mobile = c.mobile where  order by v.id "); 

$select_policy=mysqli_query($conn,"select ip.*, v.vehicle_number, v.make, v.model, v.customer_name, v.mobile  from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id where ip.irda!='' and ip.incentive!='' and (date(ip.created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by ip.id desc");


if(mysqli_num_rows($select_policy)>>0){ 
?>

<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>RSD</th>
<th>RED</th>
<th>Customer<br>Details</th>
<th>Vehicle<br>Details</th>
<th>Policy<br>Details</th>
<th>Premium<br>Amount</th>
<th>Commission</th>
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
$company_name=$row_policy['company_name'];
$customer_id=$row_policy['customer_id'];
$customer_name=$row_policy['customer_name'];
$mobile=$row_policy['mobile'];
$policy_name=$row_policy['policy_name'];
$policy_number=$row_policy['policy_number'];
$rsd=$row_policy['rsd'];
$red=$row_policy['red'];
$reference=$row_policy['reference'];
$irda=$row_policy['irda'];

$vehicle_number=$row_policy['vehicle_number'];
$make=$row_policy['make'];
$model=$row_policy['model'];

$incentive=$row_policy['incentive'];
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
$Irda='₹'.$irda;
}else{
$Irda='-';
}
if($incentive!=''){
$Incentive='₹'.$incentive;
}else{
$Incentive='-';
}
if($paid!='0'){
$Paid='₹'.$paid;
}else{
$Paid='-';
}
if($irda!='' && $incentive!=''){
$tot_profit=($irda+$incentive)-$paid;
$profit='₹'.$tot_profit;
}else{
$profit="-";
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($rsd))?></td>
<td><?=date('d-m-Y', strtotime($red))?></td>
<td><?=$customer_name; ?><br><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$vehicle_number; ?><br><?=$make; ?><br><?=$model; ?></td>
<td><?=$company_name; ?><br><?=$policy_name; ?><br><?=$policy_number; ?></td>
<td>₹<?=$total_amount; ?></td>
<td >
<p class="mb-1">IRDA: <?=$Irda;?></p>
<p class="mb-1">Incentive: <?=$Incentive;?></p>
<p class="mb-1">Paid: <?=$Paid;?></p>
</td>
<td><?=$profit; ?></td>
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
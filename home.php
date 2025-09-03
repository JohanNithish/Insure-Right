<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$currentDate = date('Y-m-d'); 
$nextWeekDate = date('Y-m-d', strtotime('+1 week'));

$Usertype=$_SESSION['USERTYPE'];

$select_policy=mysqli_query($conn,"select * from insurance_policy"); 
$total_policy=mysqli_num_rows($select_policy);
$select_customer=mysqli_query($conn,"select * from customer "); 
$total_customer=mysqli_num_rows($select_customer);

$select_lost=mysqli_query($conn, "select id from vehicle where remarks_type = 'Lost' "); 
$total_lost=mysqli_num_rows($select_lost);


$select_expired=mysqli_query($conn, "select ip.* from insurance_policy ip inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest on ip.insurance_id = latest.insurance_id and ip.red = latest.max_red inner join vehicle v on ip.insurance_id = v.id where red <= '$currentDate' and v.remarks_type != 'Lost' "); 

$total_expired=mysqli_num_rows($select_expired);



$select_exp_policy10=mysqli_query($conn, "select ip.* from insurance_policy ip inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy  on ip.insurance_id = latest_policy.insurance_id  and ip.red = latest_policy.max_red inner join vehicle v on ip.insurance_id = v.id where datediff(ip.red, '$currentDate') between 0 and 10 and v.remarks_type != 'Lost' order by ip.red asc"); 
$total_policy10=mysqli_num_rows($select_exp_policy10);

$select_exp_policy15=mysqli_query($conn, "select ip.* from insurance_policy ip inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy  on ip.insurance_id = latest_policy.insurance_id and ip.red = latest_policy.max_red inner join vehicle v on ip.insurance_id = v.id where datediff(ip.red, '$currentDate') between 11 and 15 and v.remarks_type != 'Lost' order by ip.red asc"); 
$total_policy15=mysqli_num_rows($select_exp_policy15);

$select_exp_policy30=mysqli_query($conn, "select ip.* from insurance_policy ip inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy  on ip.insurance_id = latest_policy.insurance_id  and ip.red = latest_policy.max_red inner join vehicle v on ip.insurance_id = v.id where datediff(ip.red, '$currentDate') between 16 and 30 and v.remarks_type != 'Lost' order by ip.red asc"); 
$total_policy30=mysqli_num_rows($select_exp_policy30);
?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<div class="col">
<div class="card radius-10 bg-danger ">
<div class="card-body"><a href="upcoming-renewal.php?type=expired">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Expired </h6>
<h4 class="my-1 text-white"><?=$total_expired;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark lni lni-cross-circle"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-danger Shipped ">
<div class="card-body"><a href="upcoming-renewal.php?type=10">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Below 10 Days </h6>
<h4 class="my-1 text-white"><?=$total_policy10;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bxs-alarm-exclamation"></i>
</div>
</div></a>
</div>
</div>
</div>



<div class="col">
<div class="card radius-10 bg-success Packed ">
<div class="card-body"><a href="upcoming-renewal.php?type=15">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Below 15 Days </h6>
<h4 class="my-1 text-white"><?=$total_policy15;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bxs-calendar-exclamation"></i>
</div>
</div></a>
</div>
</div>
</div>




<div class="col">
<div class="card radius-10 bg-a7008e Cancelled">
<div class="card-body"><a href="upcoming-renewal.php?type=30">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Below 30 Days </h6>
<h4 class="my-1 text-white"><?=$total_policy30;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bx-calendar-exclamation"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-a7008e ">
<div class="card-body"><a href="existing-policy.php">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Active Policy </h6>
<h4 class="my-1 text-white"><?=$total_policy-$total_expired;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bx-file-blank"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-success Order">
<div class="card-body"><a href="existing-policy.php">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Total Policy </h6>
<h4 class="my-1 text-white"><?=$total_policy;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bx-file"></i>
</div>
</div></a>
</div>
</div>
</div>
<?if($Usertype=='0'){?>
<div class="col">
<div class="card radius-10 bg-primary ">
<div class="card-body"><a href="customer-report.php">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Total Customer </h6>
<h4 class="my-1 text-white"><?=$total_customer;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark lni lni-users"></i>
</div>
</div></a>
</div>
</div>
</div>
<?}?>
<div class="col">
<div class="card radius-10 bg-danger ">
<div class="card-body"><a href="lost-policy.php">
<div class="d-flex align-items-center">
<div>
<h6 class="mb-0 text-white">Lost Policy </h6>
<h4 class="my-1 text-white"><?=$total_lost;?> </h4>

</div>
<div class="widgets-icons bg-white ms-auto"><i class="fadeIn animated text-dark bx bxs-user-x"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>

<?
$select_policy=mysqli_query($conn, "select ip.*, v.vehicle_number, v.make, v.follow_up, v.follow_up_time, v.model, v.customer_name from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id inner join (select insurance_id, max(red) as max_red from insurance_policy group by insurance_id) latest_policy on ip.insurance_id = latest_policy.insurance_id and ip.red = latest_policy.max_red where 1=1 and v.remarks_type='Follow UP' and follow_up<='$nextWeekDate' order by v.follow_up asc"); 

if(mysqli_num_rows($select_policy)>>0){ 
?>
<hr>
<h5 class="text-center mt-4 mb-3">Follow-Up</h5>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Follow Up</th>
<th>RED</th>
<th>Customer Details</th>
<th>Vehicle Details</th>
<th>Policy Details</th>
<th>Policy Copy</th>
<th>Renewal</th>
<th>Remarks</th>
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
$insurance_id=$row_policy['insurance_id'];
$make=$row_policy['make'];
$model=$row_policy['model'];
$mobile=$row_policy['mobile'];
$customer_id=$row_policy['customer_id'];
$category=$row_policy['category'];
$vehicle_number=$row_policy['vehicle_number'];
$make=$row_policy['make'];
$model=$row_policy['model'];
$total_amount=$row_policy['total_amount'];
$policy_copy=$row_policy['policy_copy'];
$company_name=$row_policy['company_name'];
$policy_name=$row_policy['policy_name'];
$follow_up=$row_policy['follow_up'];
$follow_up_time=$row_policy['follow_up_time'];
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
<td><?=date('d-m-Y', strtotime($follow_up));?><br><?=$follow_up_time;?></td>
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
<a type="button"  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getremarks(<?=$insurance_id;?>)">Remarks</a>
</td>

</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>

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
<? }  ?>
   <?php
   
}

include 'template.php';

?>
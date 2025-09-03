<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_POST['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');  
$select_policy=mysqli_query($conn," select ip.* from insurance_policy ip inner join vehicle v where v.vehicle_number='$vehicle_number'  order by id desc");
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
<!-- list-policy.php 
<?=$_SERVER['PHP_SELF'];?>-->
<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
	<div class="d-flex flex-wrap gap-2 justify-content-between">
<div class="col-6 d-flex gap-2">

<div class="col-md-6 mb-20">
<label for="inputLastName" class="form-label  mt-20">Vechile Number</label>
<input type="text" name="vehicle_number" class="form-control" value="<?=$vehicle_number;?>" required>

</div>




<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div>
<?
if($vehicle_number!='' && mysqli_num_rows($select_policy)>>0){?>
<div class="text-end">
<a href="renewal-policy.php?id=<?=$ID ?>" class="btn btn-warning px-4">Renewal</a>
</div>
<?}?>

</div> 
</form>


<!-- Vechile Details starts -->
<?
if($vehicle_number!=''){

if($vehicle_number!='' && mysqli_num_rows($select_policy)>>0){

?>

<div class="d-flex gap-3 flex-wrap my-3 mb-4">
<?   
$SNo = 0;
while($row_policy=mysqli_fetch_array($select_policy))
{ 
$SNo = $SNo + 1; 
$id=$row_policy['id'];
$insurance_id=$row_policy['insurance_id'];
$company_name=$row_policy['company_name'];
$policy_name=$row_policy['policy_name'];
$policy_number=$row_policy['policy_number'];
$rsd=$row_policy['rsd'];
$red=$row_policy['red'];
$policy_copy=$row_policy['policy_copy'];
?>
<div class="">
	<div class="d-flex gap-2 align-items-center justify-content-end ">
<a  href="uploads/policy-documents/<?=$policy_copy;?>" class="text-white px-1 rounded-1 bg-green" download><i class="bx bx-download fs-6"></i></a>
</div>
	<a href="#"  data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getpolicy(<?=$id; ?>)">
<div class="card border-1 mb-2 border-secondary bg-theme">
<div class="card-body p-2 px-2">
<div class="d-flex align-items-center justify-content-center">
<h6 class="mb-0 lh-base px-3 text-white"><?=date('d-m-Y', strtotime($rsd))?><br><?=date('d-m-Y', strtotime($red))?></h6>

</div>

</div>
</div>
</a>
</div>





<? } ?>
</div>
<? 
$select_sales=mysqli_query($conn,"select v.id as Vid, v.*, c.* from vehicle v inner join customer c on v.mobile = c.mobile where v.vehicle_number = '$vehicle_number'");
$row_sales=mysqli_fetch_array($select_sales);
foreach($row_sales as $K1=>$V1) $$K1 = $V1;
$Insurance_id=$row_sales['Vid'];
?>


<div class="row form-label">
<div class="col-xl-6">
<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Customer Details</h5>
<div class="card-body p-5">
<div class="row g-3">
<?  if($customer_name!=''){?>
<div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label mb-0">Name </h6>
</div>

<div class="col-md-6 pb-2">
 <p for="client_name" class="client mb-0"><?=$customer_name;?></p>
</div> 
<? } if($customer_id!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0"> Customer Id</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></p>
</div>
<? } if($mobile!='' && $_SESSION['USERTYPE']=='0' ){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0"> Mobile</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$mobile;?></p>
</div>
<? } if($email!='' && $_SESSION['USERTYPE']=='0'){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Email</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$email;?> </p>
</div>
<? } if($aadhaar_number!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Aadhaar</h6>
</div>

<div class="col-md-6 bdr-tp-gray d-flex gap-2">
<p for="client_name" class="client mb-0"><?=$aadhaar_number;?> </p>
<? if($aadhaar_copy!=''){?>
<a href="uploads/customer-documents/<?=$aadhaar_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="20px"></a>
<? } ?>
</div>
<? } if($gst!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">GST</h6>
</div>

<div class="col-md-6 bdr-tp-gray d-flex gap-2">
<p for="client_name" class="client mb-0"><?=$gst;?> </p>
<? if($gst_copy!=''){?>
<a href="uploads/customer-documents/<?=$gst_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="20px"></a>
<? } ?>
</div>
<? } if($pan!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">PAN</h6>
</div>

<div class="col-md-6 bdr-tp-gray d-flex gap-2">
<p for="client_name" class="client mb-0"><?=$pan;?> </p>
<? if($pan_copy!=''){?>
<a href="uploads/customer-documents/<?=$pan_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="20px"></a>
<? } ?>
</div>
<? } if($street_1!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Address</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$street_1.', '.$street_2.', '.$city.', '.$state.$Pin_code; ?></p>
</div> 
<? } ?>
</div>
</div>
</div>


<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Inspection Image</h5>
<div class="card-body p-5 pt-0">
<div class="row g-2 mt-1" id="p_scents">
	<div class="col-md-6 col-ms-80">
		<h6 for="inputFirstName" class="form-label mb-0 fw-bold">Inspection Image</h6>
	</div>
	<div class="col-md-6 col-ms-80">
		<h6 for="inputFirstName" class="form-label mb-0 fw-bold">Remarks</h6>
	</div>
</div>
<? $sel_doc=mysqli_query($conn,"select * from inspection where policy_id='$Insurance_id' ORDER BY id asc");  
$num_inspection=mysqli_num_rows($sel_doc);
while($row_doc=mysqli_fetch_array($sel_doc))
{ 
$SNo = $SNo + 1; 
$radio_num = $SNo + 1;
$document_id=$row_doc['id'];
$inspection_image=$row_doc['inspection_image'];
$remarks=$row_doc['remarks'];
$update_list=$document_id.", ".$update_list
?>
<div class="row g-2 mt-1 bdr-tp-gray" id="p_scents">
	<div class="col-md-6 col-ms-80">
<div><? if($inspection_image!=''){echo '<a href="'.$inspection_image.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a>';}?></div>

</div>
<div class="col-md-6">
	<?=$remarks; ?>
</div>


</div>

<? }  ?></div>
</div>


  </div>


<div class="col-xl-6">
<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Vehicle Details</h5>
<div class="card-body p-5">
<div class="row g-3">
<?  if($make!=''){?>
<div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label mb-0">Make </h6>
</div>

<div class="col-md-6 pb-2">
 <p for="client_name" class="client mb-0"><?=$make;?></p>
</div> 
<? }  if($model!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Model </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$model;?></p>
</div> 
<? }  if($category!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Category </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$category;?></p>
</div> 
<? }  if($vehicle_number!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Vehicle Number </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$vehicle_number;?></p>
</div> 
<? } if($yom!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">YOM </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$yom;?></p>
</div> 
<? } if($cc!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">CC/GVW/Seats </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$cc;?></p>
</div> 
<? }  if($valuation_report_1!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Valuation Report 1</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$valuation_report_1;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($valuation_report_2!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Valuation Report 2</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$valuation_report_2;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($endorsement_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Endorsement Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$endorsement_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($neft_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">NEFT Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$neft_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($claim_status!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Claim Status</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$claim_status;?> </p>
</div>
<? } ?>
</div>
</div>
</div>




  </div>





  </div>

<?

 }else{ echo "Enter a valid vehicle number";}}else{ echo "Please select a vehicle number";} ?>

 <!-- Vechile Details starts -->

 
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-body">


<div id="output"></div>
</div>


</div>
</div>
</div>
<script>
function getpolicy(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=policy",
success: function(result){
$("#output").html(result);
}});
}
</script>

<?php
}
include 'template.php';
?>
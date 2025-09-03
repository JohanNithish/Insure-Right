<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$Usertype= $_SESSION['USERTYPE'];
$ID=$_GET['id'];
$Act=$_GET['act'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$select_sales=mysqli_query($conn,"select ip.*, v.*, c.* from insurance_policy ip inner join vehicle v on ip.insurance_id = v.id inner join customer c on v.mobile = c.mobile where ip.id = '$ID'");
$row_sales=mysqli_fetch_array($select_sales);
foreach($row_sales as $K1=>$V1) $$K1 = $V1;
if($pincode!=''){
$Pin_code=" - ".$pincode;
} 
?>
<div class="mb-3 text-end">
<a href="<?=$_SERVER["HTTP_REFERER"];?>" class="btn btn-primary">Back</a>
</div>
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
<? } if($mobile!='' && $_SESSION['USERTYPE']=='0'){?>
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
  <h5 class="p-2 text-center view-hdr fw-3">Policy Details</h5>
<div class="card-body p-5">
<div class="row g-3">
<? if($company_name!=''){?>
<div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label mb-0">Insurer </h6>
</div>

<div class="col-md-6 pb-2">
 <p for="client_name" class="client mb-0"><?=$company_name;?></p>
</div> 
<? } if($policy_name!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0"> Policy Number</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$policy_name;?></p>
</div>
<? } if($remarks_type!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Remarks Status</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$remarks_type;?> </p>
</div>
<? } if($follow_up!=''&&$follow_up!='0000-00-00'){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Follow Up</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=date('d-m-Y', strtotime($follow_up));?> </p>
</div>
<? } if($remarks!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Remarks</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$remarks;?> </p>
</div>
<? } if($policy_number!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0"> Previous Policy Number</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$policy_number;?></p>
</div>
<? } if($policy_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Policy Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$policy_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($rc_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">RC Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$rc_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($insurance_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Previous Insurance Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$insurance_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img-2"></a> </p>
</div>
<? } if($rsd!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">RSD</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=date('d-m-Y', strtotime($rsd))?></p>
</div>
<? } if($red!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">RED</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=date('d-m-Y', strtotime($red))?></p>
</div>
<? } if($net_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Net Amount</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$net_amount;?> </p>
</div>
<? } if($gst_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">GST Amount</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$gst_amount;?> </p>
</div>
<? } if($total_amount!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Premium Amount</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$total_amount;?> </p>
</div>
<? } if($irda!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">IRDA</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$irda;?> </p>
</div>
<? } if($incentive!='' && $Usertype=='0'){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Incentive</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$incentive;?> </p>
</div>
<? } if($paid!='' && $Usertype=='0'){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Paid</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0">₹<?=$paid;?> </p>
</div>
<? }else{$paid=0;} if($irda!='' && $incentive!='' && $Usertype=='0'){?>
<div class="col-md-6 bdr-tp-gray bg-gray bdr-rad-4">
<h6 for="inputFirstName" class="form-label mb-0">Profit</h6>
</div>

<div class="col-md-6 bdr-tp-gray bg-gray bdr-rad-3">
<p for="client_name" class="client mb-0">₹<?echo ($irda+$incentive)-$paid;?> </p>
</div>
<? } ?>
</div>
</div>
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
<? $sel_doc=mysqli_query($conn,"select * from inspection where policy_id='$insurance_id' ORDER BY id asc");  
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





  </div>


  </div> 
 
</div>



<?php
}
include 'template.php';
?>
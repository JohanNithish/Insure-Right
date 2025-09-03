<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$ID = $_POST['id'];

if($_POST['act']=='customer') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from customer where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($ID !=''){echo "Add";}else{echo "Update";}?> Customer</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data" onsubmit="return submitResult();">



<div class="col-md-3">
<label for="inputFirstName" class="form-label">Customer Name</label>
<input type="text" name="customer_name" id="customer_name" class="form-control" value="<?=$customer_name;?>" placeholder="Customer Name" required>
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Mobile</label>
<input type="text" name="mobile" id="mobile" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10" class="form-control" value="<?=$mobile;?>" placeholder="Mobile" required >
<input type="hidden" name="old_mobile" value="<?=$mobile;?>">
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Email</label>
<input type="email" name="email" id="email" class="form-control" value="<?=$email;?>" placeholder="Email" required>
</div>

<div class="col-md-3">
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Aadhaar Number</label>
<input type="number" name="aadhaar_number" id="aadhaar_number" class="form-control" value="<?=$aadhaar_number;?>" placeholder="Aadhaar Number" required>
</div>
<div class="col-md-3">
<label for="inputFirstName" class="form-label">Aadhaar Copy<small class="text-theme"> (Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="aadhaar_copy" id="aadhaar_copy" class="form-control" value="<?=$aadhaar_copy;?>" placeholder="Aadhaar Copy">
<div><? if($aadhaar_copy!=''){echo '<a href="uploads/customer-documents/'.$aadhaar_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">GST</label>
<input type="text" name="gst" id="gst" class="form-control" onchange="validatgst(this.value)" value="<?=$gst;?>" placeholder="GST">
<label id="gstalert" class="text-theme fs-14"></label>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">GST Copy<small class="text-theme"> (Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="gst_copy" id="gst_copy" class="form-control" value="<?=$gst_copy;?>" placeholder="GST Copy">
<div><? if($gst_copy!=''){echo '<a href="uploads/customer-documents/'.$gst_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>
</div>


<div class="col-md-3">
<label for="inputFirstName" class="form-label">PAN</label>
<input type="text" name="pan" id="pan" class="form-control" onchange="validatepan(this.value)" value="<?=$pan;?>" placeholder="PAN">
<label id="panalert" class="text-theme fs-14"></label>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">PAN Copy<small class="text-theme"> (Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="pan_copy" id="pan_copy" class="form-control" value="<?=$pan_copy;?>" placeholder="PAN Copy">
<div><? if($pan_copy!=''){echo '<a href="uploads/customer-documents/'.$pan_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Street 1</label>
<input type="text" name="street_1" id="street_1" class="form-control" value="<?=$street_1;?>" placeholder="Street 1" required>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Street 2</label>
<input type="text" name="street_2" id="street_2" class="form-control" value="<?=$street_2;?>" placeholder="Street 2" required>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">City</label>
<input type="text" name="city" id="city" class="form-control" value="<?=$city;?>" placeholder="City" required>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">State</label>
<select class="form-select" name="state" required>
<option value="">Select State</option>
<? 
$sql=mysqli_query($conn,"select * from  state ORDER BY state asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['state']?>" <? if($row['state'] == $state ) { ?>selected
<? }elseif($state=='' && $row['state']=='Tamil Nadu' && $ID=='0') {
echo "selected";} ?> ><?=$row['state'];?></option>
<?
}
?>
</select>
</div>

<div class="col-md-3">
<label for="inputFirstName" class="form-label">Pincode</label>
<input type="text" name="pincode" id="pincode" class="form-control" value="<?=$pincode;?>" placeholder="Pincode" required>
</div>

<div class="col-md-3">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div>

<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>


</form>

<? } if($_POST['act']=='user') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from user where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($ID !=''){echo "Add";}else{echo "Update";}?> User</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<label for="inputMenu" class="form-label">Employee Name</label>
<input type="text" class="form-control"  name="name" value="<?=$name; ?>" placeholder="Employee Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" required>
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label">Mobile</label>
<input type="text" class="form-control"  name="UserName" value="<?=$UserName; ?>" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10" placeholder="Mobile" required >
</div>
<div class="col-md-12">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>

</div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } 
if($_POST['act']=='irda') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select irda from insurance_policy where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Update Commission</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<label for="inputFirstName" class="form-label">IRDA</label>
<input type="text" name="irda" id="irda" class="form-control"  oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" value="<?=$irda;?>" placeholder="IRDA">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>



<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Update IRDA" >
</div>


</form>

<? }
if($_POST['act']=='incentive') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select incentive from insurance_policy where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Update Commission</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">
<label for="inputFirstName" class="form-label">Incentive</label>
<input type="text" name="incentive" id="incentive"  oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" class="form-control" value="<?=$incentive;?>" placeholder="Incentive">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>



<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Update Incentive" >
</div>


</form>

<? }
if($_POST['act']=='paid') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select paid from insurance_policy where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Reference Payment</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">
<label for="inputFirstName" class="form-label">Ref. Paid</label>
<input type="text" name="paid" id="paid"  oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" class="form-control" value="<?=$paid;?>" placeholder="Ref. Paid">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>



<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Update" >
</div>


</form>

<? }
if($_POST['act']=='policy') 
{ 
$select_sales=mysqli_query($conn,"select * from insurance_policy where id = '$ID'");
$row_sales=mysqli_fetch_array($select_sales);
foreach($row_sales as $K1=>$V1) $$K1 = $V1;

?>
<div class="card border-0 border-4 my-2 ">
<div class="view-hdr py-2 px-3 d-flex justify-content-between align-items-center">
<h5 class="text-white mb-0 fw-3">Policy Details</h5>
<button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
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
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$rc_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a> </p>
</div>
<? } if($insurance_copy!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Previous Insurance Copy</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><a href="uploads/policy-documents/<?=$insurance_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a> </p>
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
<? }  if($net_amount!=''){?>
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
<? }  ?>
</div>
</div>
</div>

<? } 
if($_POST['act']=='remarks') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from vehicle where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
$Follow_up_time=explode(':', str_replace(' ', ':', $follow_up_time));
}
?>
<div class="card-title d-flex align-items-center justify-content-between">
<div class="d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Remarks</h5>
</div>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<hr>
<form action="upcoming-renewal.php" method="post" class="row g-3" enctype="multipart/form-data" onsubmit="return confirm('Do you want to update?');">

<div class="col-md-12 mt-3">
<!-- <label for="inputAddress" class="form-label width-100" >Commission</label>
 --><div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="remarks_type" id="rem1" onclick="showcommission(this.value);" value="Lost" <?if($remarks_type=='Lost' || $remarks_type==''){echo "checked";}?> >
<label class="form-check-label" for="rem1">Lost</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="remarks_type" id="rem2" onclick="showcommission(this.value);" value="Follow Up" <?if($remarks_type=='Follow Up'){echo "checked";}?>>
<label class="form-check-label" for="rem2">Follow Up</label>
</div>
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>

<div class="row g-3 mt-1" id="output-box">
<?if($remarks_type=='Follow Up'){?>
<div class="col-md-12">
<label for="inputFirstName" class="form-label">Follow Up Date</label>
<input type="date" class="form-control" name="follow_up" value="<?=$follow_up;?>" required></div>

<div class="col-12">
<label for="inputFirstName" class="form-label">Follow Up Time</label>
<div class="row">
<div class="col-lg-4 pe-0 ps-8">
<select class="form-select" name="follow_hour" id="follow_hour" required>
<option value="">Hour</option>	
<? for($i=1; $i<=12; $i++){?>
<option value="<?=$i;?>" <? if($i == $Follow_up_time[0]) { ?>selected<? } ?>><?=$i;?></option>
<?}?>
</select>	
</div>
<div class="col-lg-4 pe-0 ps-1">
<select class="form-select" name="follow_min" id="follow_min" required>
<option value="">Minutes</option>	
<option value="00" <? if($Follow_up_time[1] == '00' || $Follow_up_time[1]=='' ) { ?>selected <? } ?>>00</option>
<option value="15" <? if($Follow_up_time[1] == '15') { ?>selected <? } ?>>15</option>
<option value="30" <? if($Follow_up_time[1] == '30') { ?>selected <? } ?>>30</option>
<option value="45" <? if($Follow_up_time[1] == '45') { ?>selected <? } ?>>45</option>
</select>	
</div>

<div class="col-lg-4 pe-2 ps-1">
<select class="form-select" name="follow_meridiem">
<option value="AM" <? if($Follow_up_time[2] == 'AM') { ?>selected <? } ?>>AM</option>
<option value="PM" <? if($Follow_up_time[2] == 'PM') { ?>selected <? } ?>>PM</option>
</select>	
</div>
</div>
</div>

<?}?>
<div class="col-md-12" ><label for="inputFirstName" class="form-label">Reason</label><textarea class="form-control" name="remarks"><?=$remarks;?></textarea></div>

</div>


<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Update Remarks" >
</div>


</form>

<? } ?>
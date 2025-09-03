<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$currentYear = date('Y');
if(isset($_POST['Submit'])){


$vehicle_number = addslashes($vehicle_number);

function compressImage($source, $destination, $quality) { 
$imgInfo = getimagesize($source); 
$mime = $imgInfo['mime']; 
switch($mime){ 
case 'image/jpeg': 
$image = imagecreatefromjpeg($source); 
break; 
case 'image/png': 
$image = imagecreatefrompng($source); 
break; 
case 'image/gif': 
$image = imagecreatefromgif($source); 
break; 
default: 
$image = imagecreatefromjpeg($source); 
} 
imagejpeg($image, $destination, $quality); 
return $destination; 
}

function convert_filesize($bytes, $decimals = 2) { 
$size = array('B','KB','MB','GB','TB','PB','EB','ZB','YB'); 
$factor = floor((strlen($bytes) - 1) / 3); 
return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$size[$factor]; 
}
$filename1 = $_FILES['policy_copy']['name'];
$filesize1 = $_FILES['policy_copy']['size'];
$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
$image_size1 = ($filesize1 / 1024);
if($filename1 != '')
{
if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'png' or $ext1 == 'webp' or $ext1 == 'pdf')
{
$path1 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename1);
$image_path1 = "uploads/policy-documents/".$path1;
if($ext1 == 'webp' || $ext1 == 'pdf'){
copy($_FILES['policy_copy']['tmp_name'],$image_path1);
}else{
$compressedImage1 = compressImage($_FILES["policy_copy"]["tmp_name"], $image_path1, 75); 
}
chmod($image_path1,0777);
$subQry_2 .= ", policy_copy = '".$path1."'";
}
}


$filename6 = $_FILES['rc_copy']['name'];
$filesize6 = $_FILES['rc_copy']['size'];
$ext6 = strtolower(substr(strrchr($filename6, "."), 1));
$image_size6 = ($filesize6 / 1024);
if($filename6 != '')
{
if($ext6 == 'jpg' or $ext6 == 'jpeg' or $ext6 == 'png' or $ext6 == 'webp' or $ext6 == 'pdf')
{
$path6 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename6);
$image_path6 = "uploads/policy-documents/".$path6;
if($ext6 == 'webp' || $ext6 == 'pdf'){
copy($_FILES['rc_copy']['tmp_name'],$image_path6);
}else{
$compressedImage6 = compressImage($_FILES["rc_copy"]["tmp_name"], $image_path6, 75); 
}
chmod($image_path6,0777);
$subQry_2 .= ", rc_copy = '".$path6."'";
}
}


$filename7 = $_FILES['insurance_copy']['name'];
$filesize7 = $_FILES['insurance_copy']['size'];
$ext7 = strtolower(substr(strrchr($filename7, "."), 1));
$image_size7 = ($filesize7 / 1024);
if($filename7 != '')
{
if($ext7 == 'jpg' or $ext7 == 'jpeg' or $ext7 == 'png' or $ext7 == 'webp' or $ext7 == 'pdf')
{
$path7 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename7);
$image_path7 = "uploads/policy-documents/".$path7;
if($ext7 == 'webp' || $ext7 == 'pdf'){
copy($_FILES['insurance_copy']['tmp_name'],$image_path7);
}else{
$compressedImage7 = compressImage($_FILES["insurance_copy"]["tmp_name"], $image_path7, 75); 
}
chmod($image_path7,0777);
$subQry_2 .= ", insurance_copy = '".$path7."'";
}
}



$select_info = mysqli_query($conn, "select c.id, c.email, c.mobile, c.customer_name, v.make, v.model from customer c inner join vehicle v on v.mobile = c.mobile inner join insurance_policy ip on ip.insurance_id = v.id where v.id = '$ID'");

$select_renewal_time = mysqli_query($conn, "select id from insurance_policy where insurance_id = '$ID'");
$total_policies= mysqli_num_rows($select_renewal_time);

$row_info=mysqli_fetch_array($select_info);
$customer_id = $row_info['id'];
$customer_name = $row_info['customer_name'];
$mobile = $row_info['mobile'];
$Email = $row_info['email'];
$make = $row_info['make'];
$model = $row_info['model'];

$Total=($od_premium+$idv+$net_od+$third_party+$paid_driver+$owner_driver+$personal_coverage)-($dtd+$ncb);
$net_amount = round($Total, 2);
$gst_amount = round($net_amount * ($gst / 100), 2);
$total_amount = round($net_amount + $gst_amount, 2);

if($Submit=='Renew Policy')
{

$insert_policy=mysqli_query($conn,"INSERT INTO insurance_policy set insurance_id='$ID', customer_id='$customer_id', mobile='$mobile', renewal_time='$total_policies', company_name='$company_name', policy_name='$policy_name', policy_number='$policy_number', rsd='$rsd', red='$red', reference='$reference', od_premium='$od_premium', idv='$idv', third_party='$third_party', paid_driver='$paid_driver', personal_coverage='$personal_coverage', net_od='$net_od', owner_driver='$owner_driver', dtd='$dtd', ncb='$ncb', gst='$gst', net_amount='$net_amount', gst_amount='$gst_amount', total_amount='$total_amount', status='1', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry_2 ");


if($insert_policy)
{
$update_old_policy = mysqli_query($conn, "UPDATE vehicle SET remarks_type='', follow_up='', remarks=''  WHERE id = '$ID'");

 $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
  <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#001233;"><strong>Insure Right</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#000;font-size:16px;font-weight:bold"><strong> Vehicle Policy for '.$vehicle_number.' </strong></td>
           </tr>

         
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name</strong></td>
             <td width="70%">'.$customer_name.'</td>
           </tr>
         
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Mobile Number </strong></td>
             <td width="70%">'.$mobile.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Vehicle Details </strong></td>
             <td width="70%">'.$make.' -'.$model.'</td>
           </tr>
           
    		<tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Validity Date </strong></td>
             <td width="70%">'.date('d-m-Y', strtotime($rsd)).' to '.date('d-m-Y', strtotime($red)).'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Policy Copy </strong></td>
             <td width="70%"><a href="https://insureright.mistcareer.com/uploads/policy-documents/'.$path1.'" download="download" style="color: #3e3e3e;"><strong> Download </strong></a></td>
           </tr>
              
           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="https://insureright.mistcareer.com" target="_blank" style="color: #3e3e3e;"><strong> Insure Right </strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
$subject="Policy ".date('d-m-Y', strtotime($rsd))." to ".date('d-m-Y', strtotime($red))." for Vehicle ".$vehicle_number;

// Additional headers
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@mistcareer.com>' . "\r\n";
$headers .= 'From: Insure Right <noreply@mistcareer.com>' . "\r\n";
$headers .= 'Reply-To: Insure Right <support@mistcareer.com>' . "\r\n";
    
$res1=mail($Email , $subject, $messages, $headers, '-fnoreply@mistcareer.com');
$msg = 'Policy Renewed Successfully';
header('Location:list-policy.php?id='.$ID.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}



}

if($ID !='') {
$select_insurance=mysqli_query($conn,"select * from vehicle where id='$ID' "); 
$row_insurance=mysqli_fetch_array($select_insurance);
foreach($row_insurance as $K1=>$V1) $$K1 = $V1;

$select_qry=mysqli_query($conn,"select * from insurance_policy where id='$ID' order by id desc limit 1 "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}

?>
<div class="preloader">
  <div class="scene">
    <div class="font-40 fw-normal btn text-white" > <span class="spinner-border spinner-border-sm me-4" role="status" aria-hidden="true"></span>                   Please Wait...</div>
</div>
</div>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="<?=$_SERVER["HTTP_REFERER"];?>" class="btn btn-primary" >Back</a>
<!-- Modal -->
</div>
</div>
</div>
<hr/>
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

<div class="col-5">
	<div class="card border-top border-0 border-4 border-primary p-3">
<h5 class="mb-0">Vechile Number: <b class="text-dark"><?=$vehicle_number; ?></b></h5>
<hr>
<div class="d-flex gap-3">
<div>
<p class="mb-2">Customer Name:</p>
<p class="mb-2">Customer Id:</p>
<p class="mb-2">Make:</p>
<p class="mb-2">Model:</p>
<p class="mb-2">Category:</p>
</div>
<div>
<p class="fw-bold mb-2"><?=$customer_name;?></p>
<p class="fw-bold mb-2"><?=str_pad($customer_id, 5, '0', STR_PAD_LEFT); ?></p>
<p class="fw-bold mb-2"><?=$make; ?></p>
<p class="fw-bold mb-2"><?=$model; ?></p>
<p class="fw-bold mb-2"><?=$category; ?></p>
</div>
</div>
</div>
</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1" onsubmit="return submitResult();">
<div class="row g-3">
<div class="col-12">
   <h5 class="heading-bg mt-2">Policy Details</h5>
</div>
<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Select Insurer</label>
<select class="single-select" data-placeholder="Choose anything" onchange="getpolicy(this.value);" name="company_name" id="company_name" required>
<option value="">Select Insurer</option>
<? 
$sql_company=mysqli_query($conn,"select * from company_name where status='1' ORDER BY company_name asc"); 
while($row_company=mysqli_fetch_array($sql_company))
{
?>
<option value="<?=$row_company['company_name']?>" <? if($row_company['company_name'] == $company_name) { ?>selected<? } ?> ><?=$row_company['company_name'];?></option>
<?
}
?>
</select>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Select Policy Number</label>
<div id="policy_area">
<select class="single-select" data-placeholder="Choose anything" name="policy_name" id="policy_name" required>
<? if($company_name==''){
?>
<option value="">Select Policy Number</option>
<?}else{
$sql_policy=mysqli_query($conn,"select * from  policy where status='1' and company_name='$company_name'  ORDER BY policy_name asc"); 
?>
<option value="">Select Policy</option>
<?
while($row_policy=mysqli_fetch_array($sql_policy))
{
?>
<option value="<?=$row_policy['policy_name']?>" <? if($row_policy['policy_name'] == $policy_name) { ?>selected<? } ?> ><?=$row_policy['policy_name'];?></option>
<?
} }
?>
</select>
</div>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Previous Policy Number</label>
<input type="text" name="policy_number" id="policy_number" class="form-control" value="<?=$policy_number;?>" placeholder="Previous Policy Number" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">RSD</label>
<input type="date" name="rsd" id="rsd" class="form-control" value="<?=$currentDate;?>" placeholder="RSD" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">RED</label>
<input type="date" name="red" id="red" class="form-control" value="" placeholder="RED" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Reference</label>
<input type="text" name="reference" id="reference" class="form-control" value="<?=$reference;?>" placeholder="Reference" >
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Upload Policy Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="policy_copy" id="policy_copy" class="form-control" required >
</div>
</div>

<div class="col-7">
<div class="d-flex gap-3">
<div>
<label for="inputAddress" class="form-label" >Other Copy's</label>
<div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="remarks_type" id="rem1" onclick="showcommission(this.value);" value="rc" <?if($rc_copy!='' || $insurance_copy==''){echo "checked";}?> >
<label class="form-check-label" for="rem1">RC Copy</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="remarks_type" id="rem2" onclick="showcommission(this.value);" value="insurance" <?if($insurance_copy!=''){echo "checked";}?>>
<label class="form-check-label" for="rem2">Previous Insurance Copy</label>
</div>
</div>
</div>
<div class="col-7" id="output-box">

<label for="inputLastName" class="form-label mt-20">RC Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="rc_copy" id="rc_copy" class="form-control" >
<div><? if($rc_copy!=''){echo '<a href="uploads/policy-documents/'.$rc_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>


</div>

</div>
</div>


<div class="col-12">
   <h5 class="heading-bg mt-2">Premium Amount</h5>
</div>


<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">IDV <div class="round-text"> A </div></label>
<input type="text" name="idv" id="idv" class="form-control" value="<?=$idv;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="IDV" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">OD Premium</label>
<input type="text" name="od_premium" id="od_premium" class="form-control" value="<?=$od_premium;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="OD Premium" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">DTD</label>
<input type="text" name="dtd" id="dtd" class="form-control" value="<?=$dtd;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="DTD" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">NCB</label>
<input type="text" name="ncb" id="ncb" class="form-control" value="<?=$ncb;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="NCB" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">Net OD</label>
<input type="text" name="net_od" id="net_od" class="form-control" value="<?=$net_od;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="Net OD" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">Third-Party Premium <div class="round-text"> B </div></label>
<input type="text" name="third_party" id="third_party" class="form-control" value="<?=$third_party;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="Third-Party Premium" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">Owner Driver Coverage</label>
<input type="text" name="owner_driver" id="owner_driver" class="form-control" value="<?=$owner_driver;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="Owner Driver Coverage" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">Paid Driver Coverage</label>
<input type="text" name="paid_driver" id="paid_driver" class="form-control" value="<?=$paid_driver;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="Paid Driver Coverage" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">Passenger or Police</label>
<input type="text" name="personal_coverage" id="personal_coverage" class="form-control" value="<?=$personal_coverage;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="Personal Accident Cover" required>
</div>


<div class="w-20">
<label for="inputFirstName" class="form-label">Select GST</label>
<select class="form-select" name="gst" onchange="getTotal();" id="gst" required>
<option value="0" <? if($gst=="0") { ?>selected<? } ?>>0%</option>
<option value="12" <? if($gst=="12") { ?>selected<? } ?>>12%</option>
<option value="18" <? if($gst=="18" || $gst=="") { ?>selected<? } ?>>18%</option>
<option value="28" <? if($gst=="28") { ?>selected<? } ?>>28%</option>
</select>

</div>

<div class="col-6 d-flex gap-3 align-self-end" >
<p for="inputLastName" class="form-label mb-0">Net: <span class="text-theme fw-bold" id="net">₹<?if($net_amount!=''){echo $net_amount;}else{echo "0";}?></span></p>
<p for="inputLastName" class="form-label mb-0 bdr-l-r">GST: <span class="text-theme fw-bold" id="gst_amount">₹<?if($gst_amount!=''){echo $gst_amount;}else{echo "0";}?></span></p>
<p for="inputLastName" class="form-label mb-0">GROSS: <span class="text-theme fw-bold" id="gross">₹<?if($total_amount!=''){echo $total_amount;}else{echo "0";}?></span></p>
</div>

<div class="col-12 mb-5">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="Renew Policy" >
</div>

</div>
</form>

<script>
function showcommission(val){
if (val == 'rc') {
$('#output-box').html('<label for="inputLastName" class="form-label mt-20">RC Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label><div class="d-flex gap-2"><input type="file" name="rc_copy" id="rc_copy" class="form-control" ><div><? if($rc_copy!=''){echo '<a href="uploads/policy-documents/'.$rc_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>');
} else if (val == 'insurance') {
$('#output-box').html('<label for="inputLastName" class="form-label mt-20">Previous Insurance Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label><div class="d-flex gap-2"><input type="file" name="insurance_copy" id="insurance_copy" class="form-control" ><div><? if($insurance_copy!=''){echo '<a href="uploads/policy-documents/'.$insurance_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>');
}
}

function getpolicy(val){
$.ajax({
url: "fetch-policy.php", 
type: "POST",
data: "company="+val,
success: function(result){
$("#policy_area").html(result);
}});
}
function submitResult() {
if (confirm("Are you sure you want to submit?")) {
$(".preloader").show();
}else{
event.preventDefault();
}
}


function getTotal(){
od_premium = $("#od_premium").val()||0;
idv = $("#idv").val()||0;
dtd = $("#dtd").val()||0;
ncb = $("#ncb").val()||0;
net_od = $("#net_od").val()||0;
third_party = $("#third_party").val()||0;
owner_driver = $("#owner_driver").val()||0;
paid_driver = $("#paid_driver").val()||0;
personal_coverage = $("#personal_coverage").val()||0;
gstPercentage = $("#gst").val()||0;
netAmount = parseFloat(od_premium) + parseFloat(idv) + parseFloat(third_party) + parseFloat(paid_driver) + parseFloat(personal_coverage)+ parseFloat(owner_driver)+parseFloat(net_od)-parseFloat(dtd)-parseFloat(ncb);
gstAmount = (parseFloat(netAmount) * parseFloat(gstPercentage)) / 100;
grossAmount = parseFloat(netAmount) + parseFloat(gstAmount);
$("#net").text("₹" + netAmount.toFixed(2));
$("#gst_amount").text("₹" + gstAmount.toFixed(2));
$("#gross").text("₹" + grossAmount.toFixed(2));
}


</script> 
<?php
}
include 'template.php';
?>
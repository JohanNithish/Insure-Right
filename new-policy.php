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

$check_select=mysqli_query($conn,"select * from vehicle where vehicle_number='$vehicle_number' and id!='$insurance_id' "); 
if(mysqli_num_rows($check_select)==0 ){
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
case 'image/webp':
$image = imagecreatefromwebp($source);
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


$filename2 = $_FILES['valuation_report_1']['name'];
$filesize2 = $_FILES['valuation_report_1']['size'];
$ext2 = strtolower(substr(strrchr($filename2, "."), 1));
$image_size2 = ($filesize2 / 1024);
if($filename2 != '')
{
if($ext2 == 'jpg' or $ext2 == 'jpeg' or $ext2 == 'png' or $ext2 == 'webp')
{
$path2 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename2);
$image_path2 = "uploads/policy-documents/".$path2;
if($ext2 == 'webp'){
copy($_FILES['valuation_report_1']['tmp_name'],$image_path2);
}else{
$compressedImage2 = compressImage($_FILES["valuation_report_1"]["tmp_name"], $image_path2, 75); 
}
chmod($image_path2,0777);
$subQry .= ", valuation_report_1 = '".$path2."'";
}
}


$filename3 = $_FILES['valuation_report_2']['name'];
$filesize3 = $_FILES['valuation_report_2']['size'];
$ext3 = strtolower(substr(strrchr($filename3, "."), 1));
$image_size3 = ($filesize3 / 1024);
if($filename3 != '')
{
if($ext3 == 'jpg' or $ext3 == 'jpeg' or $ext3 == 'png' or $ext3 == 'webp')
{
$path3 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename3);
$image_path3 = "uploads/policy-documents/".$path3;
if($ext3 == 'webp'){
copy($_FILES['valuation_report_2']['tmp_name'],$image_path3);
}else{
$compressedImage3 = compressImage($_FILES["valuation_report_2"]["tmp_name"], $image_path3, 75); 
}
chmod($image_path3,0777);
$subQry .= ", valuation_report_2 = '".$path3."'";
}
}

$filename4 = $_FILES['endorsement_copy']['name'];
$filesize4 = $_FILES['endorsement_copy']['size'];
$ext4 = strtolower(substr(strrchr($filename4, "."), 1));
$image_size4 = ($filesize4 / 1024);
if($filename4 != '')
{
if($ext4 == 'jpg' or $ext4 == 'jpeg' or $ext4 == 'png' or $ext4 == 'webp' or $ext4 == 'pdf')
{
$path4 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename4);
$image_path4 = "uploads/policy-documents/".$path4;
if($ext4 == 'webp' || $ext4 == 'pdf'){
copy($_FILES['endorsement_copy']['tmp_name'],$image_path4);
}else{
$compressedImage4 = compressImage($_FILES["endorsement_copy"]["tmp_name"], $image_path4, 75); 
}
chmod($image_path4,0777);
$subQry .= ", endorsement_copy = '".$path4."'";
}
}

$filename5 = $_FILES['neft_copy']['name'];
$filesize5 = $_FILES['neft_copy']['size'];
$ext5 = strtolower(substr(strrchr($filename5, "."), 1));
$image_size5 = ($filesize5 / 1024);
if($filename5 != '')
{
if($ext5 == 'jpg' or $ext5 == 'jpeg' or $ext5 == 'png' or $ext5 == 'webp' or $ext5 == 'pdf')
{
$path5 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename5);
$image_path5 = "uploads/policy-documents/".$path5;
if($ext5 == 'webp' || $ext5 == 'pdf'){
copy($_FILES['neft_copy']['tmp_name'],$image_path5);
}else{
$compressedImage5 = compressImage($_FILES["neft_copy"]["tmp_name"], $image_path5, 75); 
}
chmod($image_path5,0777);
$subQry .= ", neft_copy = '".$path5."'";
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


$files_count=count($_FILES['imagepath']['name']);

$select_customer=mysqli_query($conn,"select id, customer_name, email from customer where mobile='$mobile' "); 
$row_customer=mysqli_fetch_array($select_customer);
$customer_id=$row_customer['id'];
$customer_name=$row_customer['customer_name'];
$Email=$row_customer['email'];

$uploadPath = "uploads/inception-images/"; 
$Total=($od_premium+$idv+$net_od+$third_party+$paid_driver+$owner_driver+$personal_coverage)-($dtd+$ncb);
$net_amount = round($Total, 2);
$gst_amount = round($net_amount * ($gst / 100), 2);
$total_amount = round($net_amount + $gst_amount, 2);

if($Submit=='Add Policy')
{

$insert_insurance=mysqli_query($conn,"INSERT INTO vehicle set customer_id='$customer_id', customer_name='$customer_name', mobile='$mobile', make='$make', model='$model', category='$category', vehicle_number='$vehicle_number', claim_status='$claim_status', yom='$yom', cc='$cc', status='1', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry ");
$insurance_id = $conn->insert_id;

$insert_policy=mysqli_query($conn,"INSERT INTO insurance_policy set customer_id='$customer_id', insurance_id='$insurance_id', mobile='$mobile', company_name='$company_name', policy_name='$policy_name', policy_number='$policy_number', rsd='$rsd', red='$red', reference='$reference', od_premium='$od_premium', idv='$idv', third_party='$third_party', paid_driver='$paid_driver', personal_coverage='$personal_coverage', net_od='$net_od', owner_driver='$owner_driver', dtd='$dtd', ncb='$ncb', gst='$gst', net_amount='$net_amount', gst_amount='$gst_amount', total_amount='$total_amount', status='1', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry_2 ");


for($i=0; $i<$files_count; $i++)
{

$Remarks = addslashes($remarks[$i]);
if(!empty($_FILES["imagepath"]["name"][$i])) { 
$fileName = basename($_FILES["imagepath"]["name"][$i]); 
$imageUploadPath = $uploadPath . time().$fileName; 
$imageUploadPath1 = time().$fileName.$i;
$fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 
$allowTypes = array('jpg','png','jpeg','webp','gif'); 
if(in_array($fileType, $allowTypes)){ 
$imageTemp = $_FILES["imagepath"]["tmp_name"][$i]; 
$imageSize = convert_filesize($_FILES["imagepath"]["size"][$i]); 
$compressedImage = compressImage($imageTemp, $imageUploadPath, 75); 
if($compressedImage){ 
$compressedImageSize = filesize($compressedImage); 
$compressedImageSize = convert_filesize($compressedImageSize); 
}
$insert_inspection=mysqli_query($conn,"INSERT INTO inspection set policy_id='$insurance_id', inspection_image='$imageUploadPath',  remarks='$Remarks', created_datetime = '$currentTime' ");
}
}

}

if($insert_policy)
{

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



$msg = 'Policy Added Successfully';
header('Location:existing-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update Policy')
{
$select_insurance_copy=mysqli_query($conn,"select valuation_report_1, valuation_report_2, endorsement_copy, neft_copy from vehicle where id='$insurance_id' "); 
$row_insurance_copy=mysqli_fetch_array($select_insurance_copy);

$select_policy_copy=mysqli_query($conn,"select policy_copy, rc_copy, insurance_copy  from insurance_policy where id='$ID' "); 
$row_policy_copy=mysqli_fetch_array($select_policy_copy);

   if($path1 !='' && $row_policy_copy['policy_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_policy_copy['policy_copy']);
   }
   if($path2 !='' && $row_insurance_copy['valuation_report_1'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_insurance_copy['valuation_report_1']);
   }
   if($path3 !='' && $row_insurance_copy['valuation_report_2'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_insurance_copy['valuation_report_2']);
   }
   if($path4 !='' && $row_insurance_copy['endorsement_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_insurance_copy['endorsement_copy']);
   }
   if($path5 !='' && $row_insurance_copy['neft_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_insurance_copy['neft_copy']);
   }
   if($path6 !='' && $row_policy_copy['rc_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_policy_copy['rc_copy']);
   }
   if($path6 !='' && $row_policy_copy['insurance_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_policy_copy['insurance_copy']);
   $subQry_2 .= ", insurance_copy = ''";
   }
   if($path7 !='' && $row_policy_copy['insurance_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_policy_copy['insurance_copy']);
   }
   if($path7 !='' && $row_policy_copy['rc_copy'] !='')
   { 
   unlink('uploads/policy-documents/'.$row_policy_copy['rc_copy']);
   $subQry_2 .= ", rc_copy = ''";
   }

$update_insurance=mysqli_query($conn,"update vehicle set customer_id='$customer_id', customer_name='$customer_name', mobile='$mobile', make='$make', model='$model', category='$category', vehicle_number='$vehicle_number', yom='$yom', cc='$cc', claim_status='$claim_status', status='1', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' $subQry where id='$insurance_id' ");


$update_policy=mysqli_query($conn,"update insurance_policy set customer_id='$customer_id', company_name='$company_name', policy_name='$policy_name', policy_number='$policy_number', rsd='$rsd', red='$red', reference='$reference', od_premium='$od_premium', idv='$idv', third_party='$third_party', paid_driver='$paid_driver', personal_coverage='$personal_coverage', net_od='$net_od', owner_driver='$owner_driver', dtd='$dtd', ncb='$ncb', gst='$gst', net_amount='$net_amount', gst_amount='$gst_amount', total_amount='$total_amount', status='1', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' $subQry_2 where id='$ID' ");



for($i=0; $i<$files_count; $i++)
{
$Update_id=$update_id[$i];
$Remarks = addslashes($remarks[$i]);
$update_list[]=$update_id[$i];

if(!empty($_FILES["imagepath"]["name"][$i])) { 
$fileName = basename($_FILES["imagepath"]["name"][$i]); 
$imageUploadPath = $uploadPath . time().$fileName; 
$imageUploadPath1 = time().$fileName.$i;
$fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION); 
$allowTypes = array('jpg','png','jpeg','webp','gif'); 
if(in_array($fileType, $allowTypes)){ 
$subquery = ", inspection_image='$imageUploadPath' ";
$imageTemp = $_FILES["imagepath"]["tmp_name"][$i]; 
$imageSize = convert_filesize($_FILES["imagepath"]["size"][$i]); 
$compressedImage = compressImage($imageTemp, $imageUploadPath, 75); 
if($compressedImage){ 
$compressedImageSize = filesize($compressedImage); 
$compressedImageSize = convert_filesize($compressedImageSize); 
}
}
}else{
$subquery='';
}
if($Update_id!=''){
$sel_unlink_img=mysqli_query($conn,"select inspection_image from inspection where id='$Update_id'"); 
$row_unlink_img=mysqli_fetch_array($sel_unlink_img);
$unlink_path= $row_unlink_img['inspection_image'];
if($subquery !='' && $unlink_path !='')
   { 
   unlink($unlink_path);
   }
$update_inspection=mysqli_query($conn,"update inspection set remarks='$Remarks' $subquery where id='$Update_id'  ");
}
elseif($subquery!=''){
$insert_inspection=mysqli_query($conn,"INSERT INTO inspection set policy_id='$insurance_id',  remarks='$Remarks', created_datetime = '$currentTime' $subquery ");	
$update_list[] = $conn->insert_id;
}
}
$delete_list = implode(',', array_filter($update_list));
if($delete_list!=''){
$sel_file_unlink=mysqli_query($conn,"select inspection_image from inspection where policy_id='$insurance_id' and id NOT IN ($delete_list)"); 
while ($row_file_unlink = mysqli_fetch_array($sel_file_unlink)) {
$unlink_path_2= $row_file_unlink['inspection_image'];
unlink($unlink_path_2);
}
$document_deleteValues = mysqli_query($conn,"delete from inspection where policy_id='$insurance_id' and id NOT IN ($delete_list)");
}

if($update_policy)
{
$msg = 'Policy Updated Successfully';
header('Location:existing-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
}else{
$alert_msg = 'Vehicle number already exists!!!';
//header('Location:new-policy.php?alert_msg='.$alert_msg);
}

}


if($ID !='') {
$select_qry=mysqli_query($conn,"select * from insurance_policy where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
$select_insurance=mysqli_query($conn,"select * from vehicle where id='$insurance_id' "); 
$row_insurance=mysqli_fetch_array($select_insurance);
foreach($row_insurance as $K1=>$V1) $$K1 = $V1;
}
if($rsd=='' || $rsd=='0000-00-00'){
$rsd=$currentDate;
}
?>
<div class="preloader">
  <div class="scene">
    <div class="font-40 fw-normal btn text-white" > <span class="spinner-border spinner-border-sm me-4" role="status" aria-hidden="true"></span>                   Please Wait...</div>
</div>
</div>
<? if($ID!=''){?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="<?=$_SERVER["HTTP_REFERER"];?>" class="btn btn-primary" >Back</a>
<!-- Modal -->
</div>
</div>
</div>
<hr/><? }?>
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
<form action="#" method="post" enctype="multipart/form-data" name="form1" onsubmit="return submitResult();">
<div class="row g-3">
<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Select Customer</label>
<select class="single-select" data-placeholder="Choose anything" name="mobile" id="customer_id" required>
<option value="">Select Customer</option>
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
<input type="hidden" name="insurance_id"  value="<?=$insurance_id;?>">
</div>
<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Select Make</label>
<select class="single-select" data-placeholder="Choose anything" onchange="getmodel(this.value);" name="make" id="make" required>
<option value="">Select Make</option>
<? 
$sql_make=mysqli_query($conn,"select * from  make where status='1' ORDER BY make asc"); 
while($row_make=mysqli_fetch_array($sql_make))
{
?>
<option value="<?=$row_make['make']?>" <? if($row_make['make'] == $make) { ?>selected<? } ?> ><?=$row_make['make'];?></option>
<?
}
?>
</select>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Select Model</label>
<div id="model_area">
<select class="single-select" data-placeholder="Choose anything" name="model" onchange="gettype(this.value);" id="model" required>
<? if($make==''){
?>
<option value="">Select Model</option>
<?}else{
$sql_model=mysqli_query($conn,"select * from  model where status='1' and make='$make'  ORDER BY model asc"); 
?>
<option value="">Select Model</option>
<?
while($row_model=mysqli_fetch_array($sql_model))
{
?>
<option value="<?=$row_model['model']?>" <? if($row_model['model'] == $model) { ?>selected<? } ?> ><?=$row_model['model'];?></option>
<?
} }
?>
</select>
</div>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Category</label>
<div id="type_area">
<input type="text" name="category" id="category" class="form-control bg-white" value="<?=$category;?>" placeholder="Category" required readonly>
</div>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Vehicle Number</label>
<input type="text" name="vehicle_number" id="vehicle_number" class="form-control" value="<?=$vehicle_number;?>" placeholder="TN12AB3456" oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10);" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">YOM</label>
<input type="text" max="<?=$currentYear;?>" name="yom" id="yom" class="form-control" value="<?=$yom;?>" placeholder="YOM" >
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">CC/GVW/Seats</label>
<input type="text" name="cc" id="cc" class="form-control" value="<?=$cc;?>" placeholder="CC/GVW/Seats" >
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Valuation Report 1 <small class="text-theme fs-14 fw-bold">(Images only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="valuation_report_1" id="valuation_report_1" class="form-control" <? if($ID==''){echo "required";}?>>
<div><? if($valuation_report_1!=''){echo '<a href="uploads/policy-documents/'.$valuation_report_1.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
</div>


<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Valuation Report 2 <small class="text-theme fs-14 fw-bold">(Images only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="valuation_report_2" id="valuation_report_2" class="form-control" <? if($ID==''){echo "required";}?>>
<div><? if($valuation_report_2!=''){echo '<a href="uploads/policy-documents/'.$valuation_report_2.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Endorsement Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="endorsement_copy" id="endorsement_copy" class="form-control" >
<div><? if($endorsement_copy!=''){echo '<a href="uploads/policy-documents/'.$endorsement_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">NEFT Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="neft_copy" id="neft_copy" class="form-control" >
<div><? if($neft_copy!=''){echo '<a href="uploads/policy-documents/'.$neft_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
</div>



<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Claim Status</label>
<textarea class="form-control" name="claim_status"><?=$claim_status;?></textarea>
</div>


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
<option value="">Select Policy Number</option>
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
<input type="text" name="policy_number" id="policy_number" class="form-control" value="<?=$policy_number;?>" placeholder="Previous Policy Number">
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">RSD</label>
<input type="date" name="rsd" id="rsd" class="form-control" value="<?=$rsd;?>" placeholder="RSD" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">RED</label>
<input type="date" name="red" id="red" class="form-control" value="<?=$red;?>" placeholder="RED" required>
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Reference</label>
<input type="text" name="reference" id="reference" class="form-control" value="<?=$reference;?>" placeholder="Reference" >
</div>

<div class="col-4" >
<label for="inputLastName" class="form-label mt-20">Upload Policy Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="policy_copy" id="policy_copy" class="form-control" <? if($ID==''){echo "required";}?> >
<div><? if($policy_copy!=''){echo '<a href="uploads/policy-documents/'.$policy_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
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
<?if($insurance_copy!=''){?>
<label for="inputLastName" class="form-label mt-20">Previous Insurance Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2"><input type="file" name="insurance_copy" id="insurance_copy" class="form-control" ><div><? if($insurance_copy!=''){echo '<a href="uploads/policy-documents/'.$insurance_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>
<?}else{?>
<label for="inputLastName" class="form-label mt-20">RC Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label>
<div class="d-flex gap-2">
<input type="file" name="rc_copy" id="rc_copy" class="form-control" >
<div><? if($rc_copy!=''){echo '<a href="uploads/policy-documents/'.$rc_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>
<?}?>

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
<label for="inputLastName" class="form-label mt-20">DTD <small class="text-theme fs-14 fw-bold">(-)</small></label>
<input type="text" name="dtd" id="dtd" class="form-control" value="<?=$dtd;?>" onchange="getTotal();" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" placeholder="DTD" required>
</div>

<div class="w-20" >
<label for="inputLastName" class="form-label mt-20">NCB <small class="text-theme fs-14 fw-bold">(-)</small></label>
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

<div class="col-12 mt-4 d-flex gap-3 align-self-end" >
<p for="inputLastName" class="form-label mb-0">Net Premium: <span class="text-theme fw-bold" id="net">₹<?if($net_amount!=''){echo $net_amount;}else{echo "0";}?></span></p>
<p for="inputLastName" class="form-label mb-0 bdr-l-r">GST: <span class="text-theme fw-bold" id="gst_amount">₹<?if($gst_amount!=''){echo $gst_amount;}else{echo "0";}?></span></p>
<p for="inputLastName" class="form-label mb-0">GROSS: <span class="text-theme fw-bold" id="gross">₹<?if($total_amount!=''){echo $total_amount;}else{echo "0";}?></span></p>
</div>


<div class="col-7">
	<h5 class="heading-bg mt-2">Inspection Images</h5>
</div>

<div class="col-7 mt-0">
<div class="row g-2 mt-1">
<div class="col-md-5 col-ms-80">
<label for="inputLastName" class="form-label fw-bold mt-20 mb-0">Files <small class="text-theme fs-14 fw-bold">(Images only)</small></label>
</div>
<div class="col-md-5 col-ms-80">
<label for="inputLastName" class="form-label fw-bold mt-20 mb-0">Remarks</label>
</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label fw-bold mt-20 mb-0">Action</label>
</div>
</div>
<div id="frm_scents">
<? $sel_doc=mysqli_query($conn,"select * from inspection where policy_id='$insurance_id' ORDER BY id asc");  
$num_inspection=mysqli_num_rows($sel_doc);
if($num_inspection == 0){
?>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-md-5 col-ms-80">
<input type="file" class="form-control" id="files1" name="imagepath[]" placeholder="Files">
</div>
<div class="col-md-5 col-ms-80">
<textarea class="form-control" id="remarks1" name="remarks[]" rows="1"></textarea>
</div>

<div class="col-lg-2">
<div class="d-flex flex-wrap gap-2">
<div class="">
<a type="button" onclick="addBtn();"  ><img src="assets/images/Our/plus2.png" width="28px;"> </a>
</div>
</div>
</div>
</div>


<? }else{

$SNo = 0;
$update_list="";
while($row_doc=mysqli_fetch_array($sel_doc))
{ 
$SNo = $SNo + 1; 
$radio_num = $SNo + 1;
$document_id=$row_doc['id'];
$inspection_image=$row_doc['inspection_image'];
$remarks=$row_doc['remarks'];
$update_list=$document_id.", ".$update_list;

?>
<div class="row g-2 mt-1" id="p_scents">
	<div class="col-md-5 col-ms-80">
		<div class="d-flex gap-2 align-items-end">
<input type="file" class="form-control" id="files1" name="imagepath[]" placeholder="Files" >
<div><? if($inspection_image!=''){echo '<a href="'.$inspection_image.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div>
</div>


<input type="hidden" name="update_id[]" value="<?=$document_id;?>">

</div>
<div class="col-md-5 col-ms-80">
<textarea class="form-control" id="remarks1" name="remarks[]" rows="1"><?=$remarks; ?></textarea>
</div>

<div class="col-lg-2">
<div class="d-flex flex-wrap gap-2">

<?if($SNo>>1){?>
<div class="spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="28px;"></a></div>
<?}else{
	?>
<div class="">
<a type="button" onclick="addBtn();"><img src="assets/images/Our/plus2.png" width="28px;"> </a>
</div>
<? } ?>
</div>
</div>
</div>

<? } } ?>
</div>
</div>
<div class="col-12 mb-5">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="<? if($ID !='') {   echo  "Update Policy"; } else echo "Add Policy";?>" >
</div>

</div>
</form>
<script src="assets/js/addmore.js"></script>
<script>
function showcommission(val){
if (val == 'rc') {
$('#output-box').html('<label for="inputLastName" class="form-label mt-20">RC Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label><div class="d-flex gap-2"><input type="file" name="rc_copy" id="rc_copy" class="form-control" ><div><? if($rc_copy!=''){echo '<a href="uploads/policy-documents/'.$rc_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>');
} else if (val == 'insurance') {
$('#output-box').html('<label for="inputLastName" class="form-label mt-20">Previous Insurance Copy <small class="text-theme fs-14 fw-bold">(Image or PDF only)</small></label><div class="d-flex gap-2"><input type="file" name="insurance_copy" id="insurance_copy" class="form-control" ><div><? if($insurance_copy!=''){echo '<a href="uploads/policy-documents/'.$insurance_copy.'" target="_blank"><img src="assets/images/Our/dox.png" class="dox-img"></a>';}?></div></div>');
}
}

var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length+1;

function addBtn() {

$('<div class="row g-2 mt-1" id="p_scents"><div class="col-md-5 col-ms-80"><input type="file" class="form-control" id="files1" name="imagepath[]" placeholder="Files" required></div><div class="col-md-5 col-ms-80"><textarea class="form-control" id="remarks1" name="remarks[]" rows="1"></textarea></div><div class="col-lg-2"><div class="d-flex flex-wrap gap-2"><div class="spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/images/Our/minus.png" width="28px;"></a></div></div></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}
function removeCont(_this) {
if (i > 1) {
$(_this).parent().parent().parent().remove();
}
}

</script>  
<script>
function getmodel(val){
$.ajax({
url: "fetch-model.php", 
type: "POST",
data: "make="+val,
success: function(result){
$("#model_area").html(result);
}});
}

function gettype(val){
$.ajax({
url: "fetch-type.php", 
type: "POST",
data: "model="+val,
success: function(result){
$("#category").val(result);
}});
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
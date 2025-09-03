<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if(isset($_POST['Submit'])){

$check_select=mysqli_query($conn,"select * from customer where mobile='$mobile' and id!='$MainId' "); 
if(mysqli_num_rows($check_select)==0 ){

$filename1 = $_FILES['aadhaar_copy']['name'];
$filesize1 = $_FILES['aadhaar_copy']['size'];
$ext1 = strtolower(substr(strrchr($filename1, "."), 1));
$image_size1 = ($filesize1 / 1024);
if($filename1 != '')
{
if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'png' or $ext1 == 'webp' or $ext1 == 'pdf')
{
$path1 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename1);
$image_path1 = "uploads/customer-documents/".$path1;
copy($_FILES['aadhaar_copy']['tmp_name'],$image_path1);
chmod($image_path1,0777);
$subQry .= ", aadhaar_copy = '".$path1."'";
}
}


$filename2 = $_FILES['gst_copy']['name'];
$filesize2 = $_FILES['gst_copy']['size'];
$ext2 = strtolower(substr(strrchr($filename2, "."), 1));
$image_size2 = ($filesize2 / 1024);
if($filename2 != '')
{
if($ext2 == 'jpg' or $ext2 == 'jpeg' or $ext2 == 'png' or $ext2 == 'webp' or $ext2 == 'pdf')
{
$path2 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename2);
$image_path2 = "uploads/customer-documents/".$path2;
copy($_FILES['gst_copy']['tmp_name'],$image_path2);
chmod($image_path2,0777);
$subQry .= ", gst_copy = '".$path2."'";
}
}

$filename3 = $_FILES['pan_copy']['name'];
$filesize3 = $_FILES['pan_copy']['size'];
$ext3 = strtolower(substr(strrchr($filename3, "."), 1));
$image_size3 = ($filesize3 / 1024);
if($filename3 != '')
{
if($ext3 == 'jpg' or $ext3 == 'jpeg' or $ext3 == 'png' or $ext3 == 'webp' or $ext3 == 'pdf')
{
$path3 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename3);
$image_path3 = "uploads/customer-documents/".$path3;
copy($_FILES['pan_copy']['tmp_name'],$image_path3);
chmod($image_path3,0777);
$subQry .= ", pan_copy = '".$path3."'";
}
}

if($Submit=='Add')
{
$insert_customer=mysqli_query($conn,"INSERT INTO customer set customer_name = '$customer_name', gst = '$gst', mobile = '$mobile', email = '$email', pan = '$pan', aadhaar_number='$aadhaar_number', street_1='$street_1', street_2='$street_2', city='$city', state='$state', pincode='$pincode', status = '$status', created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime' $subQry ");
if($insert_customer)
{
$msg = 'Customer Details Added Successfully';
header('Location:manage-customer.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}



}
if($Submit=='Update')
{

$select_copys=mysqli_query($conn,"select * from customer where id='$MainId' "); 
$row_copys=mysqli_fetch_array($select_copys);
if($path1 !='' && $row_copys['aadhaar_copy'] !='')
{
unlink('uploads/customer-documents/'.$row_copys['aadhaar_copy']);
}
if($path2 !='' && $row_copys['gst_copy'] !='')
{
unlink('uploads/customer-documents/'.$row_copys['gst_copy']);
}
if($path3 !='' && $row_copys['pan_copy'] !='')
{
unlink('uploads/customer-documents/'.$row_copys['pan_copy']);
}
$update_customer=mysqli_query($conn,"update customer set customer_name = '$customer_name', gst = '$gst', mobile = '$mobile', email = '$email', pan = '$pan', aadhaar_number='$aadhaar_number', street_1='$street_1', street_2='$street_2', city='$city', state='$state', pincode='$pincode', status = '$status', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime' $subQry   where id='$MainId' "); 
if($update_customer)
{
$msg = 'Customer Details Updated Successfully';
header('Location:manage-customer.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}

}

}else{
$alert_msg = 'Mobile number already exists!!!';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}

}
if($act=='delete' && $ID>0) 
{
$sel_customer_img=mysqli_query($conn,"select * from customer where id ='$ID' "); 
$row_customer_img=mysqli_fetch_array($sel_customer_img);
if($row_customer_img['aadhaar_copy']!='')
{
unlink('uploads/customer-documents/'.$row_customer_img['aadhaar_copy']);
}
if($row_customer_img['gst_copy']!='')
{
unlink('uploads/customer-documents/'.$row_customer_img['gst_copy']);
}
if($row_customer_img['pan_copy']!='')
{
unlink('uploads/customer-documents/'.$row_customer_img['pan_copy']);
}
$customer_DeleteValues = mysqli_query($conn,"delete from customer where id ='$ID' ");

if($customer_DeleteValues)
{
$alert_msg = 'Customer Details Deleted Successfully';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}


if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update customer set status = '$status' where id = '$id'");
   }
   exit();
}
?>
<script language="javascript">

function chStatus(id,st){
            $.ajax({
            url:'manage-customer.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){  
            drwStatus(id, st)
            }        
         });
}</script>
 <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success px-2 py-1 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger px-2 py-1 radius-30">Inactive</span>';
     
   }
}
 </script>
 <div class="preloader">
  <div class="scene">
    <div class="font-40 fw-normal btn text-white" > <span class="spinner-border spinner-border-sm me-4" role="status" aria-hidden="true"></span>                   Please Wait...</div>
</div>
</div>


<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Customer</button>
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
<?  $select_customer=mysqli_query($conn,"select * from customer order by id desc "); 
if(mysqli_num_rows($select_customer)>>0){ 
?>
  
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Cus. Id</th>
<th>Customer Details</th>
<th>Aadhaar/GST/PAN</th>
<th>Address</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_customer=mysqli_fetch_array($select_customer))
{ 
$SNo = $SNo + 1; 
$id=$row_customer['id'];
$customer_name=$row_customer['customer_name'];
$gst=$row_customer['gst'];
$mobile=$row_customer['mobile'];
$aadhaar_number=$row_customer['aadhaar_number'];
$street_1=$row_customer['street_1'];
$street_2=$row_customer['street_2'];
$city=$row_customer['city'];
$aadhaar_copy=$row_customer['aadhaar_copy'];
$gst_copy=$row_customer['gst_copy'];
$pan_copy=$row_customer['pan_copy'];
$state=$row_customer['state'];
$pincode=$row_customer['pincode'];
$email=$row_customer['email'];
if($row_customer['pan']!=''){
$pan=$row_customer['pan'];
}else{
$pan="-";
}
if($row_customer['gst']!=''){
$gst=$row_customer['gst'];
}else{
$gst="-";
}
$created_datetime=$row_customer['created_datetime'];
$status=$row_customer['status'];
if($pincode!=''){
  $Pin_code=" - ".$pincode;
}  
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=str_pad($id, 5, '0', STR_PAD_LEFT); ?></td>
<td><?=$customer_name;?><br><?=$mobile; ?><br><?=$email; ?></td>
<td><?=$aadhaar_number; if($aadhaar_copy!=''){?>
<a href="uploads/customer-documents/<?=$aadhaar_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="15px" class="ms-2"></a>
<? } ?><br><?=$gst; if($pan_copy!=''){?>
<a href="uploads/customer-documents/<?=$pan_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="15px" class="ms-2"></a>
<? } ?><br><?=$pan; if($gst_copy!=''){?>
<a href="uploads/customer-documents/<?=$gst_copy;?>" target="_blank"><img src="assets/images/Our/dox.png" width="15px" class="ms-2"></a>
<? } ?></td>
<td><?=wordwrap($street_1.', '.$street_2.', '.$state.$Pin_code, 30, "<br/>\n"); ?></td>
<td><div id="spSt<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions">
<a href="#" class="btn btn-add btn-sm" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$id; ?>)"><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-customer.php?act=delete&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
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

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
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
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=customer",
success: function(result){
$("#output").html(result);
}});
}
function submitResult() {
$(".preloader").show();
}
function validatgst(gst) {
const gstPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/;
if (gst && !gstPattern.test(gst)) {
$("#gstalert").html("Invalid GST number. Please enter a valid GSTIN.");
}else{
$("#gstalert").html("");
}
}
function validatepan(pan) {
    const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
    if (pan && !panPattern.test(pan.toUpperCase())) {
        $("#panalert").html("Invalid PAN number. Please enter a valid PAN.");
    } else {
        $("#panalert").html("");
    }
}
</script>   
<?php
}
include 'template.php';
?>
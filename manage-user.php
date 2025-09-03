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
if(isset($_POST['Submit'])){
$check_select=mysqli_query($conn,"select * from user where mobile='$UserName' and id!='$MenuId' "); 
if(mysqli_num_rows($check_select)==0 ){
if($Submit=='Add')
{

   $Password_encode = encrypt_decrypt('encrypt', $UserName);
$insert_user=mysqli_query($conn,"INSERT INTO user set name = '$name', UserName = '$UserName', Password = '$Password_encode' , mobile = '$UserName', status = '$status',  master_admin = 'No', user_type='1', AddedDate = '$currentTime' ");
if($insert_user)
{
$msg = 'User Added Successfully';
header('Location:manage-user.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit=='Update')
{
   $Password_encode = encrypt_decrypt('encrypt', $UserName);
$update_user=mysqli_query($conn,"update user set  name = '$name',  UserName = '$UserName', Password = '$Password_encode', status ='$status',  mobile = '$UserName', UpdatedDate ='$currentTime' where id='$MenuId' ");
if($update_user)
{
$msg = 'User Updated Successfully';
header('Location:manage-user.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}
}else{
$alert_msg = 'Mobile number already exists!!!';
header('Location:manage-user.php?alert_msg='.$alert_msg);
}

}

if($act=='delete' && $ID>0) 
{
$DeleteValues = mysqli_query($conn,"delete from user where id ='$ID' ");
if($DeleteValues)
{
$alert_msg = 'User Deleted Successfully';
header('Location:manage-user.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-user.php?alert_msg='.$alert_msg);
}
}
if($ID!=''){
	$select_qry=mysqli_query($conn,"select * from user where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}

if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update user set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from user where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}
?>
<script language="javascript">

function chStatus(id,st){
            $.ajax({
            url:'manage-user.php',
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

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add User</button>
<!-- Modal -->
</div>
</div>

</div>
<hr>
<div class="row form-label">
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

</div>

<?  $select_user=mysqli_query($conn,"select * from user where user_type='1' order by id desc "); 
if(mysqli_num_rows($select_user)>>0){ 
?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Employee Name</th>
<th>Mobile</th>
<th>Credentials</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row=mysqli_fetch_array($select_user))
{ 
$SNo = $SNo + 1; 
$industry_id=$row['Id'];
$name=$row['name'];
$mobile=$row['mobile'];
$status=$row['status'];
$password=$row['Password'];
?>
<tr>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>
<td class="d-none"><?=$SNo; ?></td>
<td><?=$name; ?></td>
<td><?=$mobile; ?></td>
<td><b>Username: </b><?=$mobile; ?><br>
<b>Password: </b><?=encrypt_decrypt('decrypt', $password); ?></td>

<td><div id="spSt<?=$industry_id?>"></div>
            <script>drwStatus('<?=$industry_id?>', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions">
<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$industry_id; ?>)"><i class="bx bxs-edit"></i></a>

<a href="#" class="ms-3" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-user.php?act=delete&id=<?=$industry_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
function getedit(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=user",
success: function(result){
$("#output").html(result);
}});
}
</script>	
<?php
}
include 'template.php';
?>
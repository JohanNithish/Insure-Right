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
$Act=$_GET['act'];
$Table=$_GET['table'];
if(isset($_POST['Submit'])){
$company_name = addslashes($company_name);
if($Submit=='Add Insurer')
{
   $check_select=mysqli_query($conn,"select * from company_name where company_name='$company_name' "); 
  if(mysqli_num_rows($check_select)==0){
$insert_company_name=mysqli_query($conn,"INSERT INTO company_name set company_name = '$company_name', status = '1',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
if($insert_company_name)
{
$msg = 'Insurer Added Successfully';
header('Location:manage-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}}else{
   $alert_msg = 'Insurer already exists!!!';
}

}
if($Submit=='Update Insurer')
{
$check_select=mysqli_query($conn,"select * from company_name where company_name='$company_name' and id!='$ID' ");
 if(mysqli_num_rows($check_select)==0){ 
$update_company_name=mysqli_query($conn,"update company_name set company_name = '$company_name', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$ID' ");
if($update_company_name)
{
$msg = 'Insurer Updated Successfully';
header('Location:manage-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}}else{
   $alert_msg = 'Insurer already exists!!!';
}
}
}
if(isset($_POST['Submit2'])){
$company_name = addslashes($company_name);
$policy_name = addslashes($policy_name);
if($Submit2=='Create Policy')
{

$insert_policy=mysqli_query($conn,"INSERT INTO policy set company_name = '$company_name', policy_name = '$policy_name', status = '1',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");

if($insert_policy)
{
$msg = 'Policy Added Successfully';
header('Location:manage-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit2=='Update Policy')
{
 
$update_policy=mysqli_query($conn,"update policy set company_name = '$company_name', policy_name = '$policy_name', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$ID' ");
if($update_policy)
{
$msg = 'Policy Updated Successfully';
header('Location:manage-policy.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

}

if($act=='delete' && $ID>0) 
{
if($table=="Insurer"){
$DeleteValues = mysqli_query($conn,"delete from company_name where id ='$ID' ");
}elseif($table=="Policy"){
$DeleteValues = mysqli_query($conn,"delete from policy where id ='$ID' ");
}
if($DeleteValues)
{
$alert_msg = $table.' Details Successfully';
header('Location:manage-policy.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-policy.php?alert_msg='.$alert_msg);
}
}

if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '' && $_POST['table'] == 'company')
   {
      $rs_UpdReg = mysqli_query($conn,"update company_name set status = '$status' where id = '$id'");
   }elseif($id != '' && $status != '' && $_POST['table'] == 'policy'){
      $rs_UpdReg = mysqli_query($conn,"update policy set status = '$status' where id = '$id'");
   }
   exit();
}

?>
<script language="javascript">

function chStatus(id,table,st){
            $.ajax({
            url:'manage-policy.php',
            data:'act=ust&id='+id+"&status="+st+'&table='+table,      
            type:'POST',
            success:function(data){  
            drwStatus(id,table,st)
            }        
         });
}</script>
 <script>
function drwStatus(id,table,St){


   if(St=='1'){
     
      document.getElementById("spSt-"+table+'-'+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\''+table+'\',\'0\')" title="Click To Change Active" class="btn btn-success px-2 py-1 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt-"+table+'-'+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\''+table+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger px-2 py-1 radius-30">Inactive</span>';
     
   }
}
 </script>

<? if($Act=='editcompany' && $ID!=''){
$select_qry=mysqli_query($conn,"select company_name from company_name where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
$Company_name=$row_R['company_name'];
}elseif($Act=='editpolicy' && $ID!=''){
$select_qry=mysqli_query($conn,"select * from policy where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}?>
<?if($Act!=''){?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="manage-policy.php" class="btn btn-danger" >Back</a>
<!-- Modal -->
</div>
</div>
</div>
<hr/><?}?>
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
<div class="row ">
<div class="wid-45  pe-0">
<div class="card border-top border-0 border-4 border-primary p-3">
<h5 class="mb-0">Insurer</h5>
<hr>
<form action="#" method="post" class="row g-3 align-items-end" enctype="multipart/form-data">

<div class="col-md-8">
<label for="inputFirstName" class="form-label">Insurer</label>
<input type="text" name="company_name" id="company_name" class="form-control" value="<?=$Company_name;?>" placeholder="Insurer" required>
</div>

<!-- <div class="col-md-4">
<label for="inputAddress" class="form-label width-100">Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" checked="">
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0">
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div> -->

<div class="col-2">
<input type="submit" name="Submit" class="btn btn-primary px-3" value="<? if($Act=='editcompany' && $ID!=''){echo "Update Insurer";}else{echo "Add Insurer";}?>">
</div>


</form>
</div>
<?  $select_company=mysqli_query($conn,"select * from company_name order by id desc "); 
if(mysqli_num_rows($select_company)>>0){ 
?>

<div class="card">
<div class="card-body">
<h5 class="mb-0">List Insurer</h5>
<hr>
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Insurer</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_company=mysqli_fetch_array($select_company))
{ 
$SNo = $SNo + 1; 
$id=$row_company['id'];
$Company_name=$row_company['company_name'];
$status=$row_company['status'];
$created_datetime=$row_company['created_datetime'];   
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=wordwrap($Company_name,15,"<br>\n"); ?></td>
<td><div id="spSt-company-<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', 'company', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions gap-2">
<a href="manage-policy.php?act=editcompany&id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a>
<a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-policy.php?act=delete&table=Insurer&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } //else { echo "No Records Found";  } ?>


</div>
<div class="wid-55">
<div class="card border-top border-0 border-4 border-primary p-3">
<h5 class="mb-0">Policy</h5>
<hr>
<form action="#" method="post" class="row g-3 align-items-end" enctype="multipart/form-data">

<div class="col-md-7">
<label for="inputFirstName" class="form-label">Select Insurer</label>
<select class="form-select" name="company_name" required>
<option value="">Select Insurer</option>
<? 
$sql=mysqli_query($conn,"select * from company_name where status='1' ORDER BY company_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['company_name']?>" <? if($row['company_name'] == $company_name) { ?>selected<? } ?> ><?=$row['company_name'];?></option>
<?
}
?>
</select>

</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Policy Number</label>
<input type="text" name="policy_name" id="policy_name" class="form-control" value="<?=$policy_name;?>" placeholder="Policy Number" required="">
</div>



<div class="col-4">
<input type="submit" name="Submit2" class="btn btn-primary px-3" value="<? if($Act=='editpolicy' && $ID!=''){echo "Update Policy";}else{echo "Create Policy";}?>">
</div>


</form>
</div>
<div class="col-12 mt-3">
   <?  $select_policy=mysqli_query($conn,"select * from policy order by id desc "); 
if(mysqli_num_rows($select_policy)>>0){ 
?>

<div class="card">
<div class="card-body">
<h5 class="mb-0">List Policy</h5>
<hr>
<div class="table-responsive">
<table id="example1" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Insurer</th>
<th>Policy Number</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_policy=mysqli_fetch_array($select_policy))
{ 
$SNo = $SNo + 1; 
$id=$row_policy['id'];
$company_name=$row_policy['company_name'];
$policy=$row_policy['policy_name'];
$status=$row_policy['status'];
$created_datetime=$row_policy['created_datetime'];

?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=wordwrap($company_name,15,"<br>\n"); ?></td>
<td><?=wordwrap($policy,15,"<br>\n"); ?></td>

<td><div id="spSt-policy-<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', 'policy', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions gap-2">
<a href="manage-policy.php?act=editpolicy&id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a>
<a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-policy.php?act=delete&table=Policy&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } //else { echo "No Records Found";  } ?>
</div>

</div>



</div>





<?php
}
include 'template.php';
?>
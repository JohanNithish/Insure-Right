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
$make = addslashes($make);
if($Submit=='Add Make')
{
   $check_select=mysqli_query($conn,"select * from make where make='$make' "); 
  if(mysqli_num_rows($check_select)==0){
$insert_make=mysqli_query($conn,"INSERT INTO make set make = '$make', status = '1',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");
if($insert_make)
{
$msg = 'Make Added Successfully';
header('Location:manage-make.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}}else{
   $alert_msg = 'Make already exists!!!';
}

}
if($Submit=='Update Make')
{
$check_select=mysqli_query($conn,"select * from make where make='$make' and id!='$ID' ");
 if(mysqli_num_rows($check_select)==0){ 
$update_make=mysqli_query($conn,"update make set make = '$make', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$ID' ");
if($update_make)
{
$msg = 'Make Updated Successfully';
header('Location:manage-make.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}}else{
   $alert_msg = 'Make already exists!!!';
}
}
}
if(isset($_POST['Submit2'])){
$make = addslashes($make);
$model = addslashes($model);
$type = addslashes($type);
if($Submit2=='Create Model')
{

$insert_model=mysqli_query($conn,"INSERT INTO model set make = '$make', model = '$model', type = '$type', status = '1',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'  ");

if($insert_model)
{
$msg = 'Model Added Successfully';
header('Location:manage-make.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
if($Submit2=='Update Model')
{
 
$update_model=mysqli_query($conn,"update model set make = '$make', model = '$model', type = '$type', modified_by = ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$ID' ");
if($update_model)
{
$msg = 'Model Updated Successfully';
header('Location:manage-make.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

}

if($act=='delete' && $ID>0) 
{
if($table=="Make"){
$make_DeleteValues = mysqli_query($conn,"delete from make where id ='$ID' ");
}elseif($table=="Model"){
$make_DeleteValues = mysqli_query($conn,"delete from model where id ='$ID' ");
}
if($make_DeleteValues)
{
$alert_msg = $table.' Details Successfully';
header('Location:manage-make.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-make.php?alert_msg='.$alert_msg);
}
}

if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '' && $_POST['table'] == 'make')
   {
      $rs_UpdReg = mysqli_query($conn,"update make set status = '$status' where id = '$id'");
   }elseif($id != '' && $status != '' && $_POST['table'] == 'model'){
      $rs_UpdReg = mysqli_query($conn,"update model set status = '$status' where id = '$id'");
   }
   exit();
}

?>
<script language="javascript">

function chStatus(id,table,st){
            $.ajax({
            url:'manage-make.php',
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

<? if($Act=='editmake' && $ID!=''){
$select_qry=mysqli_query($conn,"select make from make where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
$Make=$row_R['make'];
}elseif($Act=='editmodel' && $ID!=''){
$select_qry=mysqli_query($conn,"select * from model where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}

?>
<?if($Act!=''){?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="manage-make.php" class="btn btn-danger" >Back</a>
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
<div class="col-5 pe-0">
<div class="card border-top border-0 border-4 border-primary p-3">
<h5 class="mb-0">Add Make</h5>
<hr>
<form action="#" method="post" class="row g-3 align-items-end" enctype="multipart/form-data">

<div class="col-md-5">
<label for="inputFirstName" class="form-label">Make</label>
<input type="text" name="make" id="make" class="form-control" value="<?=$Make;?>" placeholder="New Make" required="">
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
<input type="submit" name="Submit" class="btn btn-primary px-3" value="<? if($Act=='editmake' && $ID!=''){echo "Update Make";}else{echo "Add Make";}?>">
</div>


</form>
</div>


<div class="col-12">
    <?  $select_make=mysqli_query($conn,"select * from make order by id desc "); 
if(mysqli_num_rows($select_make)>>0){ 
?>

<div class="card">
<div class="card-body">
<h5 class="mb-0">List Make</h5>
<hr>
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Make</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_make=mysqli_fetch_array($select_make))
{ 
$SNo = $SNo + 1; 
$id=$row_make['id'];
$Make=$row_make['make'];
$status=$row_make['status'];
$created_datetime=$row_make['created_datetime'];   
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=wordwrap($Make,15,"<br>\n"); ?></td>
<td><div id="spSt-make-<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', 'make', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions gap-2">
<a href="manage-make.php?act=editmake&id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a>
<a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-make.php?act=delete&table=Make&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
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
<div class="col-7">
   <div class="card border-top border-0 border-4 border-primary p-3">
<h5 class="mb-0">Add Model</h5>
<hr>
<form action="#" method="post" class="row g-3 align-items-end" enctype="multipart/form-data">

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Make</label>
<select class="form-select" name="make" required>
<option value="">Select Make</option>
<? 
$sql=mysqli_query($conn,"select * from  make where status='1' ORDER BY make asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['make']?>" <? if($row['make'] == $make) { ?>selected<? } ?> ><?=$row['make'];?></option>
<?
}
?>
</select>
</div>
   <div class="col-md-4">
<label for="inputFirstName" class="form-label">Model</label>
<input type="text" name="model" id="model" class="form-control" value="<?=$model;?>" placeholder="Model" required="">
</div>

<div class="col-md-4">
<label for="inputFirstName" class="form-label">Select Category</label>
<select class="form-select" name="type" required>
<option value="">Select Category</option>
<option value="Two Wheeler" <? if($type=="Two Wheeler") { ?>selected<? } ?>>Two Wheeler</option>
<option value="Private Car" <? if($type=="Private Car") { ?>selected<? } ?>>Private Car</option>
<option value="Below 6 Seater" <? if($type=="Below 6 Seater") { ?>selected<? } ?>>Below 6 Seater</option>
<option value="Above 6 Seater" <? if($type=="Above 6 Seater") { ?>selected<? } ?>>Above 6 Seater</option>
<option value="Passenger Carrier" <? if($type=="Passenger Carrier") { ?>selected<? } ?>>Passenger Carrier</option>
<option value="Goods Carrier" <? if($type=="Goods Carrier") { ?>selected<? } ?>>Goods Carrier</option>
<option value="School Bus" <? if($type=="School Bus") { ?>selected<? } ?>>School Bus</option>
<option value="Staff Bus" <? if($type=="Staff Bus") { ?>selected<? } ?>>Staff Bus</option>
<option value="Miscellaneous" <? if($type=="Miscellaneous") { ?>selected<? } ?>>Miscellaneous</option>
<option value="Non-Motor" <? if($type=="Non-Motor") { ?>selected<? } ?>>Non-Motor</option>
</select>

</div>


<div class="col-12">
<input type="submit" name="Submit2" class="btn btn-primary px-3" value="<? if($Act=='editmodel' && $ID!=''){echo "Update Model";}else{echo "Create Model";}?>">
</div>


</form>
</div>

<div class="col-12 mt-3">
   <?  $select_model=mysqli_query($conn,"select * from model order by id desc "); 
if(mysqli_num_rows($select_model)>>0){ 
?>

<div class="card">
<div class="card-body">
<h5 class="mb-0">List Model</h5>
<hr>
<div class="table-responsive">
<table id="example1" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Make</th>
<th>Model</th>
<th>Category</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_model=mysqli_fetch_array($select_model))
{ 
$SNo = $SNo + 1; 
$id=$row_model['id'];
$make=$row_model['make'];
$model=$row_model['model'];
$type=$row_model['type'];
$status=$row_model['status'];
$created_datetime=$row_model['created_datetime'];

?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=wordwrap($make,15,"<br>\n"); ?></td>
<td><?=wordwrap($model,15,"<br>\n"); ?></td>
<td><?=$type; ?></td>

<td><div id="spSt-model-<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', 'model', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions gap-2">
<a href="manage-make.php?act=editmodel&id=<?=$id ?>" class="btn btn-add btn-sm" tooltip="Edit"><i class="bx bxs-edit"></i></a>
<a href="#" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-make.php?act=delete&table=Model&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? }// else { echo "No Records Found";  } ?>
</div>
</div>



</div>





<?php
}
include 'template.php';
?>
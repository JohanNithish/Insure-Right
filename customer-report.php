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
$Usertype=$_SESSION['USERTYPE'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}
?>




<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="d-flex gap-2">

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>


<?  $select_customer=mysqli_query($conn,"select * from customer where (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') order by id desc "); 
if(mysqli_num_rows($select_customer)>>0){ 
?>
  
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Customer Name</th>
<th>Customer Id</th>
<?if($Usertype=='0'){?>
<th>Mobile</th><?}?>
<th>Email</th>
<th>Aadhaar</th>
<th>GST</th>
<th>PAN</th>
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
$email=$row_customer['email'];
$pan=$row_customer['pan'];
$aadhaar_number=$row_customer['aadhaar_number'];
$created_datetime=$row_customer['created_datetime'];
$status=$row_customer['status'];

?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$customer_name; ?></td>
<td><?=str_pad($id, 5, '0', STR_PAD_LEFT); ?></td>
<?if($Usertype=='0'){?><td><?=$mobile; ?></td><?}?>
<td><?=$email; ?></td>
<td><?=$aadhaar_number; ?></td>
<td><?=$gst; ?></td>
<td><?=$pan; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<?php
}
include 'template.php';
?>
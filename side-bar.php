<?
$Usertype=$_SESSION['USERTYPE'];
$Pagename=basename($_SERVER['PHP_SELF']); 
?>
<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="width: 100%;text-align: center;">
<a href="home.php" class="logo-title">	<img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" style="margin: 0px auto;display: block;" ></a>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>


<?if($Usertype=='0'){?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="bx bx-repeat"></i>
</div>
<div class="menu-title">Manage Master</div>
</a>
<ul>
<li class="<? if($Pagename=='manage-make.php') { ?>mm-active<? } ?>"> <a href="manage-make.php"><i class="bx bx-right-arrow-alt"></i>Manage Make/Model</a>
</li>
<li class="<? if($Pagename=='manage-policy.php') { ?>mm-active<? } ?>"> <a href="manage-policy.php"><i class="bx bx-right-arrow-alt"></i>Manage Policy</a>
</li>
<li class="<? if($Pagename=='manage-customer.php') { ?>mm-active<? } ?>"> <a href="manage-customer.php"><i class="bx bx-right-arrow-alt"></i>Manage Customer</a>
</li>
<li class="<? if($Pagename=='manage-user.php') { ?>mm-active<? } ?>"> <a href="manage-user.php"><i class="bx bx-right-arrow-alt"></i>Manage User</a>
</li>
</ul>
</li>
<?}else{?>
<li class="<? if($Pagename=='manage-customer.php') { ?>mm-active<? } ?>">
<a href="manage-customer.php">
<div class="parent-icon"><i class="lni lni-users"></i>
</div>
<div class="menu-title">Manage Customer</div>
</a>
</li>
<?}?>
<li class="<? if($Pagename=='new-policy.php') { ?>mm-active<? } ?>">
<a href="new-policy.php">
<div class="parent-icon"><i class="bx bxs-add-to-queue"></i>
</div>
<div class="menu-title">New Policy</div>
</a>
</li>





<li class="<? if($Pagename=='existing-policy.php' || $Pagename=='renewal-policy.php' || $Pagename=='update-commission.php' || $Pagename=='view-policy.php') { ?>mm-active<? } ?>">
<a href="existing-policy.php">
<div class="parent-icon"><i class="bx bxs-data"></i>
</div>
<div class="menu-title">List Policy</div>
</a>
</li>
<?if($Usertype=='0'){?>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-money-protection"></i>
</div>
<div class="menu-title">Commission</div>
</a>
<ul>
<li class="<? if($Pagename=='add-commission.php') { ?>mm-active<? } ?>"> <a href="add-commission.php"><i class="bx bx-right-arrow-alt"></i>Add Commission</a>
</li>
<li class="<? if($Pagename=='list-commission.php') { ?>mm-active<? } ?>"> <a href="list-commission.php"><i class="bx bx-right-arrow-alt"></i>List Profit</a>
</li>
</ul>
</li>
<?}else{?>
<li class="<? if($Pagename=='add-commission.php') { ?>mm-active<? } ?>">
<a href="add-commission.php">
<div class="parent-icon"><i class="lni lni-money-protection"></i>
</div>
<div class="menu-title">Commission</div>
</a>
</li>
<?}?>
<li class="<? if($Pagename=='listby-customer.php' || $Pagename=='list-policy.php') { ?>mm-active<? } ?>">
<a href="listby-customer.php">
<div class="parent-icon"><i class="lni lni-target-customer"></i>
</div>
<div class="menu-title">View by Customer</div>
</a>
</li>

<li class="<? if($Pagename=='listby-vehicle.php') { ?>mm-active<? } ?>">
<a href="listby-vehicle.php">
<div class="parent-icon"><i class="bx bxs-car"></i>
</div>
<div class="menu-title">View by Vehicle</div>
</a>
</li>


<li class="<? if($Pagename=='upcoming-renewal.php') { ?>mm-active<? } ?>">
<a href="upcoming-renewal.php">
<div class="parent-icon"><i class="lni lni-reload"></i>
</div>
<div class="menu-title">Upcoming Renewal</div>
</a>
</li>

<li class="<? if($Pagename=='list-followup.php') { ?>mm-active<? } ?>">
<a href="list-followup.php">
<div class="parent-icon"><i class="bx bxs-user-voice"></i>
</div>
<div class="menu-title">Follow Up</div>
</a>
</li>

<li class="<? if($Pagename=='lost-policy.php') { ?>mm-active<? } ?>">
<a href="lost-policy.php">
<div class="parent-icon"><i class="lni lni-cross-circle"></i>
</div>
<div class="menu-title">Lost Policy</div>
</a>
</li>



<?if($Usertype=='0'){?>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-graph"></i>
</div>
<div class="menu-title">Reports</div>
</a>
<ul>
<li class="<? if($Pagename=='customer-report.php') { ?>mm-active<? } ?>"> <a href="customer-report.php"><i class="bx bx-right-arrow-alt"></i>Customer Report</a>
</li>
<li class="<? if($Pagename=='policy-report.php') { ?>mm-active<? } ?>"> <a href="policy-report.php"><i class="bx bx-right-arrow-alt"></i>Policy Report</a>
</li>
<li class="<? if($Pagename=='commission-report.php') { ?>mm-active<? } ?>"> <a href="commission-report.php"><i class="bx bx-right-arrow-alt"></i>Commission Report</a>
</li>

</li>

</ul>
</li>
<?}?>


<li>
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>
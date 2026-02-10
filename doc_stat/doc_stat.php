<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC | Upload File</title>       
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />     
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />      
<link rel="stylesheet"  href="../css/lower_nav.css" />       

<!--Date Picker-->
<link rel="stylesheet" href="../plug_ins/jquery/development-bundle/themes/base/jquery.ui.all.css">
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.core.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.widget.js"></script>
<script src="../plug_ins/jquery/development-bundle/ui/jquery.ui.datepicker.js"></script>    

<script type="text/javascript">
$(document).ready(function(){

    $("#datesubmit").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#dccdate").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" }); 
    $("#qmr").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });        
    //$("#pscdateg").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    //$("#pscdater").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#rtodateg").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#rtodater").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#approval").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" }); 
    $("#approvalr").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#masterlist").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#controlled").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#distributed").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });
    $("#datedccmem").datepicker({ changeMonth:true, changeYear:true, dateFormat:"yy-mm-dd" });

    
    $('#btn_save').on("click", function(){
        
        var stat = $('#docStat option:selected').data("stat");
        var docCode = $("#docCode").val().toUpperCase();
        var doctitle = $("#doctitle").val();
        var noOfRev = $("#noOfRev").val();
        var datesubmit = $("#datesubmit").val();
        var dccdate = $("#dccdate").val();
        var qmr = $("#qmr").val();
        //var pscdateg = $("#pscdateg").val();
        //var pscdater = $("#pscdater").val();
        var rtodateg = $("#rtodateg").val();
        var rtodater = $("#rtodater").val();
        var approval = $("#approval").val();
        var approvalr = $("#approvalr").val();
        var masterlist = $("#masterlist").val();
        var controlled = $("#controlled").val();
        var distributed = $("#distributed").val();


        var dccMember  = $("#dccMember").val();
        var datedccmem = $("#datedccmem").val();
        
        if(isWhitespaceOrEmpty(docCode)){
            alert('Document Code is required!');
            $("#docCode").focus();
        }else if(stat == 'S'){
            alert('Select Documetn Status!');
            $('#docStat').focus();
        }else{
            $.ajax({
                type: "POST",
                cache : false,
                url: 'addDoc.php',
                data: { docCode:docCode, doctitle:doctitle, stat:stat, noOfRev:noOfRev, datesubmit:datesubmit, dccdate:dccdate, qmr:qmr, /*pscdateg:pscdateg, 
                       pscdater:pscdater,*/ rtodateg:rtodateg, rtodater:rtodater, approval:approval, approvalr:approvalr, masterlist:masterlist, controlled:controlled,
                       distributed:distributed, dccMember:dccMember, datedccmem:datedccmem},
                dataType:"html"
            }).done(function(response){
                //alert(response);
                alert('Document Status has been succesfully added!');
                window.open('../doc_stat/','_self');
                //alert(response);    
            });
        }
        
    });
    
    $("#docCode").on("keydown", function(e){
        //e.preventDefault();
        
        if(e.keyCode == 13){
            e.preventDefault();
            var docode = $(this).val();
            $.ajax({
                type: "POST",
                cache : false,
                url: 'searchDocode.php',
                data: { docode:docode },
                dataType:"html"
            }).done(function(response){
                $('#doctitle').val(response);
                
            });            

        }
        //$("#docCode").val(touppercase($("#docCode").val()));

        
    });

    
    $('#btn_back').on("click", function(){
        window.open('../doc_stat/','_self');
    }); 
    

});
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}   
  
</script>      
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header3.php'; 
        include '../connect.php';

        ?>
        <div style="width:70%; margin:0 auto; " >
        
        <div class="contentPanel" style="margin-top:5px; padding:30px; border:1px solid #ccc; background:#fff; ">
            <div style="color:#444; font-size:18px; " >
                <div style="float:left;" >Document Status</div>
                <div style="float:left; margin-left:3px; " >
                    <div style="float:left; margin-left:5px; " id="loadhere" ></div>
                </div>
                <div style="clear:both;" ></div>
            </div>
            <form id="frm_uploadFile" enctype="multipart/form-data" method="post" >
            <div style="border-top:1px solid #CCC; border-bottom:1px solid #CCC; padding:20px 0px; " >
                <div style="width:70%;" >
                <div style="" >
                    <div><strong>Document Code</strong><label style="color:red" >*</label></div>
                    <div><input type="text" id="docCode" value="MMMHMC-" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; text-transform:uppercase; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Document Title</strong></div>
                    <div><input type="text" id="doctitle" value="" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>                     
                <div style="margin-top:10px;" >
                    <div><strong>Document Status</strong></div>
                    <div>
                        <select id="docStat" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px;" >
                            <option data-stat="S" >--Select Status--</option>
                            <option data-stat="N">New</option>
                            <option data-stat="R" >Revision</option>
                            <option data-stat="D" >Deletion</option>
                            <option data-stat="C" >Cancellation</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>No. of Revision</strong> <i style="color:orange" >(If document status is revision)</i></div>
                    <div><input type="text" id="noOfRev" value="" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; text-transform:uppercase; " /></div>
                </div>                     
                <div style="margin-top:10px;" >
                    <div><strong>Date of Submission</strong></div>
                    <div><input type="text" id="datesubmit" placeholder="yyyy-mm-dd"  style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; "  /></div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>DCC Member</strong></div>
                    <div>
                        <select id="dccMember" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px;" >
                            <option value="0" >--Select DCC Member--</option>
                            <?php
                            $qdccmem = mysqli_query($db," SELECT `dccmemid`, CONCAT(`lname`, ', ', `fname`, ' ', `mname`) as `fullname` FROM `tbl_dccmembers` ORDER BY `lname` ASC ");
                            while($rowdccmem = mysqli_fetch_array($qdccmem, MYSQLI_ASSOC)){
                            ?>
                                <option value="<?php print $rowdccmem['dccmemid']; ?>" ><?php print $rowdccmem['fullname']; ?></option>
                            <?php
                            }
                            ?>
                        </select>                        
                    </div>
                    <div style="margin-top: 5px;" >
                        <input type="text" id="datedccmem" placeholder="yyyy-mm-dd"  style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; "  />
                    </div>
                </div>

                <div style="margin-top:10px;" >
                    <div><strong>DCC Chair</strong></div>
                    <div><input type="text" id="dccdate" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>


                <div style="margin-top:10px;" >
                    <div><strong>QMR</strong></div>
                    <div><input type="text" id="qmr" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <!--    
                <div style="margin-top:10px;" >
                    <div><strong>PSC Date Given</strong></div>
                    <div><input type="text" id="pscdateg" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>PSC Date Returned</strong></div>
                    <div><input type="text" id="pscdater" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>-->                
                <div style="margin-top:10px;" >
                    <div><strong>RTO Date Given</strong></div>
                    <div><input type="text" id="rtodateg" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>RTO Date Returned</strong></div>
                    <div><input type="text" id="rtodater" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Approval Date Given</strong></div>
                    <div><input type="text" id="approval" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <div style="margin-top:10px;" >
                    <div><strong>Approval Date Returned</strong></div>
                    <div><input type="text" id="approvalr" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>                     
                <div style="margin-top:10px;" >
                    <div><strong>Masterlist</strong></div>
                    <div><input type="text" id="masterlist" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div> 
                <div style="margin-top:10px;" >
                    <div><strong>Controlled</strong></div>
                    <div><input type="text" id="controlled" placeholder="yyyy-mm-dd" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                </div>
                <!--    
                <div style="margin-top:10px;" >
                    <div><strong>Distributed</strong></div>
                    <div><input type="text" id="distributed" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " readonly /></div>
                </div>-->  
                 <!--    
                <div style="margin-top:10px;" >
                    <div><strong>Author(s)</strong><label style="color:red;" >*</label></div>
                    <form id="frm_aut" enctype="application/x-www-form-urlencoded" method="post">
                    <div id="authors" >
                    </div>
                    </form>
                    <div><input type="text" id="aut" name="aut" style="border:1px solid #ccc; width:99%; padding:5px; border-radius:2px; " /></div>
                   
                    <div align="right" style="margin-top:5px;" ><button id="btn_addaut" >Add Author</button></div
                </div>
                >-->
                </div>    
            </div>
            </form>     
            <div style="margin-top:10px;" >
                <button class="btn btn-default btn-sm" id="btn_back" ><span class="glyphicon glyphicon-menu-left" ></span> Back</button>&nbsp;&nbsp;<button class="btn btn-primary btn-sm" id="btn_save" ><span class="glyphicon glyphicon-floppy-disk" ></span> Save</button>
            </div>
        </div>
        <?php include '../footer.php'; ?>    
        </div>    
        
    </div>    
</body>
</html>

<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>e-DCC</title>
<link rel="icon" href="../icons/mmmh.png">
    
<link rel="stylesheet"  href="../css/navigation_header.css" />    
<script type="text/javascript" src="../js/jquery-1.11.3.min.js"></script>
    
<script type="text/javascript"  src="../bootstrap/js/bootstrap.js"></script>
<link rel="stylesheet"  href="../bootstrap/css/bootstrap.css" />    
<link rel="stylesheet"  href="../css/pagination.css" />   
<link rel="stylesheet"  href="../css/list_table.css" /> 
<link rel="stylesheet"  href="../css/lower_nav.css" />     
    
<script type="text/javascript" >
$(document).ready(function(){
    
    $("#search").on("keydown", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
    
            if(isWhitespaceOrEmpty($(this).val())){
              
            }else{   
                //window.open('index.php?search=true&selectOpt='+selectOpt+'&searchval='+encodeURIComponent($(this).val()),'_self');
                //alert('asd');
                $.ajax({
                    type: "GET",
                    cache : false,
                    url: '../admin/list_pagination.php',
                    data: { search:'true', searchval:$(this).val() },                    
                    dataType:"html",
                       beforeSend: function(){
                          //setting a timeout
                          $('.contentPanel').html('<div style="height:200px;" >Loading...</div>');  
                        }                     
                }).done(function(response){
                    //alert(response);
                    //clearTimeout(setTimeout(loader, 10000));
                    
                    $(".contentPanel").animate({ scrollTop: 0 }, 0);
                    $('html, body').animate({ scrollTop: 0 }, 0);
                    $(".contentPanel").html(response);//.fadeIn('slow');            
                });                
            }
            
        }
    }); 


    $('#btnAddPolicy').on("click", function(){
        $("#myModal").modal({ backdrop: 'static', keyboard: false });
    });


    $('#btn_searchpol').on("click", function(){
        var srchval = $('#inpt_search').val().replace(/[-[\]{}()*+?'.,\\^$|#\s\n/]/g, '');
        

            $.ajax({
                type: "POST",
                url: 'searchpolicy.php',
                cache:false,
                data: {pol:srchval},
                dataType:"html"
            }).done( function(data){
                //alert(data);
                var listseacrh = $('#divlistofpolicy');
                listseacrh.html('');
                listseacrh.append(data);

                var clckli = listseacrh.find('li.liitemlist');
                clckli.off();
                clckli.on('click', function(){
                    //alert('asd');

                    if($(this).find('input.chkbxitem').prop('checked') == true){
                        $(this).find('input.chkbxitem').prop('checked', false);
                        $(this).css({'background-color':'#fff'});
                    }else{
                        $(this).find('input.chkbxitem').prop('checked', true);
                        $(this).css({'background-color':'#f8eab4'});                               
                    }

                });

            });
        
    });

    $('#inpt_search').on("keyup", function(e){
        if(e.keyCode == 13){
            e.preventDefault();
            $('#btn_searchpol').click();
        }
    });

    $('#btnmodAdd').on('click', function(){

        $('input.chkbxitem').each(function(){

            if($(this). prop('checked') == true){

                var locitmdesc = $(this).parent().parent().parent();

                var doctitle  = locitmdesc.find('input.doctitle').val();
                var doccode   = locitmdesc.find('input.doccode').val();
                var docid     = locitmdesc.find('input.docid').val();
                
                $.ajax({
                    type: "POST",
                    url: 'addtrendpolicyexec.php',
                    cache:false,
                    data: {docid:docid},
                    dataType:"html"
                }).done( function(data){
                        $('#tbodPolicy').append('<tr class="trcl"><td valign="top">'+doccode+'</td><td>'+doctitle+'</td><td valign="top"><input type="hidden" class="inptdocid" value="'+docid+'" /><button type="button" class="btn btn-danger btn-sm btndelpol" title="remove" ><span class="glyphicon glyphicon-trash"  ></span></button></td></tr>');

                         remPol();
                });            


            }

        });

    });  

    remPol();

});

function remPol(){

    var tbodpolicy = $('#tbodPolicy');

    var btndelpol = tbodpolicy.find('button.btndelpol');
    btndelpol.off();
    btndelpol.on('click', function(){
        var docidlocate = $(this).parent();
        var docuid = docidlocate.find('input.inptdocid').val();
        //alert(docuid);
        var condeltrend = confirm('Are you sure you want to remove this policy?');
        if(condeltrend == true){
             $.ajax({
                type: "POST",
                url: 'removetrendpolicyexec.php',
                cache:false,
                data: {docid:docuid},
                dataType:"html"
            }).done( function(data){
                window.open(window.location.href,'_self');
                //window.location.reload();
                //console.log('asd');
            });
        }
    });

}

function btn_details(id){
	window.open('../view/view.php?docid='+id, '_self');
}
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}
function btn_forms(formid){
    window.open('../edit/formview.php?formid='+formid, '_self');
}    
</script>  
    
<style>
    ul.list-group li:hover{
    background:#f8eab4;
    cursor:pointer;
    }
    #alink-approval{
        cursor: pointer;
    }    
    #alink-approval:hover{
        color:brown;
    }       
</style>    
</head>

    
<body style="margin:0; padding:0; font-family:Arial; font-size:12px; background:#F5F5F5; " >
    <div class="mainPanel" style="width:100%;" >
        <?php 
        include '../header2.php'; 
        include '../connect.php';
        ?>
        <div style="width:70%; margin:0 auto; " >
        <div class="contentPanel" style="margin-top:3px; padding:10px; border:1px solid #ccc; background:#fff; ">
            <div  class="row">
              
               <div class="col-md-8" ><span style="font-size: 16px; font-weight: bold; ">Trending Policy</span></div>
               <div class="col-md-4" align="right" ><button class="btn btn-primary btn-md" id="btnAddPolicy" ><span class="glyphicon glyphicon-plus" ></span> Add</button></div>
               
               <div style="clear: both;" ></div>
                <hr />        

               <div class="col-md-12" >

                    <table class="table table-condensed">
                        <thead>
                          <tr>
                            <th width="30%" >Code</th>
                            <th width="50%" >Title</th>
                            <th width="20%" >Action</th>
                          </tr>
                        </thead>
                        <tbody id="tbodPolicy">
                            <?php
                            $qpolicytrend = mysqli_query($db ,"

                                    SELECT
                                        `tbl_document`.`docid`,
                                        `tbl_document`.`code`,
                                        `tbl_document`.`title`
                                    FROM `tbl_document`
                                    WHERE
                                        `tbl_document`.`status` = 'A'
                                        AND `tbl_document`.`admstatus` = 'A'
                                        AND `tbl_document`.`pstat` = 'T'
                                    ORDER BY `admupdate` DESC

                                ");
                            if(mysqli_num_rows($qpolicytrend) != 0){
                                while($rpoltrend = mysqli_fetch_array($qpolicytrend, MYSQLI_ASSOC)){
                                ?>

                                        <tr>
                                            <td><?php print $rpoltrend['code']; ?></td>
                                            <td><?php print $rpoltrend['title']; ?></td>
                                            <td><input type="hidden" class="inptdocid" value="<?php print $rpoltrend['docid']; ?>" /><button type="button" class="btn btn-danger btn-sm btndelpol" title="remove" ><span class="glyphicon glyphicon-trash"  ></span></button></td>
                                        </tr>

                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
               </div>
                  
                                                 
            </div>

        </div>
        <?php include '../footer.php'; ?>    
        </div>      
    </div> 


<!-- Modal -->
     
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->  
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add Trending Policy</h4>
        </div>
        <div class="modal-body" id="modContent" >
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search Policy"
                    name="" id="inpt_search" onClick="this.select();" autocomplete="off" >

                <span class="input-group-btn">
                    
                    <button type="button" class="btn btn-default" id="btn_searchpol"><span class="glyphicon glyphicon-search"></span>&nbsp;</button> 
                </span>

            </div><!-- /input-group --> <br />
            
            <ul class="list-group" id="divlistofpolicy">
            </ul>    
            

        </div>
        <div class="modal-footer">
            <button type="button" id="btnmodAdd" class="btn btn-primary" data-dismiss="modal"><span class="glyphicon glyphicon-plus" ></span> Add</button>
            <button type="button" id="btn_close" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove" ></span> Close</button>
        </div>
      </div>
     
    </div>
  </div>

<!--End Modal-->

</body>
</html>

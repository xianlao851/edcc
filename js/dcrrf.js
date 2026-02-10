$(document).ready(function(){

    // $('.selectpicker show-tick form-control').selectpicker();

    var divID = 0;  

    //$('tr#tr_docno').hide();

    $('input.chkstat').on('click', function(){

        $('input.chkstat').not(this).prop('checked', false); 
        officeid = $('input#officeid').val();
        docstat = $(this).val();

        $('input#docstatus').val(docstat);

        //$('input#yes_piacount').val('0');
        //$('input#no_piacount').val('8');

        $.ajax({
            type: "POST",
            url: 'dcrrf_tbl.php',
            cache:false,
            data: {officeid:officeid, docstat:docstat, docstat:docstat},
            dataType:"html"
        }).done( function(data){

            $('td#tddoc').html(data);
            //$('tr#tr_pia_init_q').hide();

                if(docstat == 'R' || docstat == 'D'){

                    docid      = $('select#scltdoc').val();
                    doccode    = $('select#scltdoc option:selected').attr("doccode");
                    doctitle   = $('select#scltdoc option:selected').attr("doctitle");
                    doccatid   = $('select#scltdoc option:selected').attr("doccatid");
                    doccat     = $('select#scltdoc option:selected').attr("doccat");
                    doctypeid  = $('select#scltdoc option:selected').attr("doctypeid");
                    doctypename = $('select#scltdoc option:selected').attr("doctypename");
                    docauthor   = $('select#scltdoc option:selected').attr("docauthor");

                    if(docstat == 'R'){
                        docrevno = $('select#scltdoc option:selected').attr("docrevno");
                        $('input#revno').val(docrevno);
                    }

                    $('td#tdcat').text(doccat);
                    $('td#tddoctype').text(doctypename);
                    $('td#tddocno').text(doccode);
                    $('td#tdauthor').text(docauthor);

                    $('textarea#doctitle').val(doctitle);
                    $('input#doccat').val(doccat);
                    $('input#scltdoccat').val(doccatid);
                    $('input#doctypeid').val(doctypeid);
                    $('input#doccode').val(doccode);
                    $('textarea#docauthors').val(docauthor);

                    //alert(doctypeid);

                    if(doctypeid == '3'){
                        
                        $.ajax({
                            type: "POST",
                            url: 'office_interface_list.php',
                            cache:false,
                            data: {docid:docid },
                            dataType:"html"
                        }).done( function(data){
                            //alert(data);
                            $('td#td_interface_office_list').html(data);
                            $('tr#tr_interface_office_list').show();
                        });                     
                    }else{
                        $('tr#tr_interface_office_list').hide();
                    }                
                
                }else if(docstat == 'N'){
                    $('tr#tr_interface').hide();
                    $('input#revno').val('');  
                    $('input#doccat').val('Guidelines'); 
                    $('input#doctypeid').val('4'); 
                    
                }

                /*
                if(docstat != 'C' && docstat != 'D'){

                    if(doccatid == '2' || doccatid == '4')
                        $('tr#tr_pia_init_q').show();
                    else
                        $('tr#tr_pia_init_q').hide();   

                }*/


            $('select#scltdoc').on('change', function(){

                docid      = $(this).val();
                doccode    = $('select#scltdoc option:selected').attr("doccode");
                doctitle   = $('select#scltdoc option:selected').attr("doctitle");
                doccatid   = $('select#scltdoc option:selected').attr("doccatid");
                doccat     = $('select#scltdoc option:selected').attr("doccat");
                doctypeid  = $('select#scltdoc option:selected').attr("doctypeid");
                doctypename = $('select#scltdoc option:selected').attr("doctypename");
                docauthor   = $('select#scltdoc option:selected').attr("docauthor");

                //alert(doccatid);

                if(docstat == 'R'){
                    docrevno = $('select#scltdoc option:selected').attr("docrevno");
                    $('input#revno').val(docrevno);
                }else if(docstat == 'N'){
                    $('input#revno').val('');    
                }               
                //alert(docauthor);
                $('td#tdcat').text(doccat);
                $('td#tddoctype').text(doctypename);
                $('td#tddocno').text(doccode);
                $('td#tdauthor').text(docauthor);

                $('textarea#doctitle').val(doctitle);
                $('input#doccat').val(doccat);
                $('input#scltdoccat').val(doccatid);
                $('input#doctypeid').val(doctypeid);
                $('input#doccode').val(doccode);
                $('textarea#docauthors').val(docauthor);
                //$('input#revno').val(docrevno);

                if(doctypeid == '3'){
                    
                    $.ajax({
                        type: "POST",
                        url: 'office_interface_list.php',
                        cache:false,
                        data: {docid:docid },
                        dataType:"html"
                    }).done( function(data){
                        //alert(data);
                        $('td#td_interface_office_list').html(data);
                        $('tr#tr_interface_office_list').show();
                    });  

                }else{
                    $('tr#tr_interface_office_list').hide();
                }

                /*
                if(docstat != 'C' && docstat != 'D'){

                    if(doccatid == '2' || doccatid == '4')
                        $('tr#tr_pia_init_q').show();
                    else
                        $('tr#tr_pia_init_q').hide();   

                }*/    
                
            });


            //n_doccatname = $('select#scltdoccat option:selected').attr("doccatname");
            //$('input#doccat').val(n_doccatname);

            /*
            $('select#scltdoccat').on('change', function(){
                n_doccatname = $('select#scltdoccat option:selected').attr("doccatname");
                $('input#doccat').val(n_doccatname);

                if($(this).val() == '2' || $(this).val() == '4')
                $('tr#tr_pia_init_q').show();
                else
                $('tr#tr_pia_init_q').hide();

            });*/
            
            //$('input#doctypeid').val(4);
            $(document).on('change', 'select#scltdoctype', function(){
                n_doctypeid = $(this).val();
                $('input#doctypeid').val(n_doctypeid);  

                if(parseInt($(this).val()) == 3){
                    $('tr#tr_interface').show();
                }else{
                    $('tr#tr_interface').hide();
                }

            }); 



        });

        
    });

    
    n_doccatname = $('select#scltdoccat option:selected').attr("doccatname");
    $('input#doccat').val(n_doccatname);

    /*
    $('select#scltdoccat').on('change', function(){
        n_doccatname = $('select#scltdoccat option:selected').attr("doccatname");
        $('input#doccat').val(n_doccatname);
   

        if($(this).val() == '2' || $(this).val() == '4')
        $('tr#tr_pia_init_q').show();
        else
        $('tr#tr_pia_init_q').hide();
            
    });*/
    
    //$('tr#tr_interface').hide();
    $('input#doctypeid').val(4);
    $(document).on('change', 'select#scltdoctype', function(){
        n_doctypeid = $(this).val();
        $('input#doctypeid').val(n_doctypeid); 
        $('input#doc_type_id').val(n_doctypeid); 

        if(parseInt($(this).val()) == 3){
            $('tr#tr_interface').show();
        }else{
            $('tr#tr_interface').hide();
        }

    }); 


    $('button#btn_save').on('click', function(){
        var docstat = $('input#docstatus').val();

        //alert(docstat);

        var docman   = $('textarea#docman').val();
        var doctitle = $('textarea#doctitle').val();
        var doccode  = $('input#doccode').val(); 
        var docauthors = $('textarea#docauthors').val(); 
        var detreq   = $('textarea#detreq').val();
        var justify  = $('textarea#justify').val();

        if(isWhitespaceOrEmpty(docman)){
            alert('Manual Title is required!');
            $('textarea#docman').focus(); 
        }else if(isWhitespaceOrEmpty(doctitle)){
            alert('Document Title is required!');
            $('textarea#doctitle').focus();               
        }else if(isWhitespaceOrEmpty(doccode)){
            alert('Document number is required!');
            $('input#doccode').focus();  
        }else if(isWhitespaceOrEmpty(docauthors)){
            alert('Author(s) is required!');
            $('textarea#docauthors').focus();  
        }else if(isWhitespaceOrEmpty(detreq)){
            alert('Details of Request is required!');
            $('textarea#detreq').focus();
        }else if(isWhitespaceOrEmpty(justify)){
            alert('Justification is required!');
            $('textarea#justify').focus();
        }else{

            //var  dcrrffrm = $('form#frm_dcrrf').serialize();
            //window.open('dcrrfsave.php?'+dcrrffrm,'_blank');

            var scltdoccat = $('select#scltdoccat').val();

             /*
            var counter_yes = 0;
            var counter_no = 0;

            if( (docstat == 'N' || docstat == 'R') && (scltdoccat == '2' || scltdoccat == '4')){

               
                $('input.chkbx_yes').each(function(){
                //$('input[name^="chkbx_yes"]').each(function(){
                    if($(this).prop('checked') == true){
                        alert('yes');
                        counter_yes++;
                    }

                });

                $('input.chkbx_no').each(function(){
                //$('input[name^="chkbx_no"]').each(function(){
                    if($(this).prop('checked') == true){
                        alert('no');
                        counter_no++;
                    }

                });
            }
            */


            if(docstat == 'R' || docstat == 'D'){
        
                if(docstat == 'R'){
                     var file_name  = $('input#attachment')[0].files.length;
                     var file_hl    = $('input#attach_hl')[0].files.length;
                     var revno = $('input#revno').val();
                    if(isWhitespaceOrEmpty(revno) || isWhitespaceOrEmpty(revno) < 0){
                        alert('Revision is required!');
                        $('input#revno').focus();
                    }else if(file_name === 0){
                        alert('No file seleted!');
                    }else if(file_hl === 0){
                        alert('Revision History File is required!');
                    }else{
                        /*
                        if(scltdoccat == '2' || scltdoccat == '4'){

                            var counter_yes = 0;
                            var yes_piacount = parseInt($('input#yes_piacount').val());

                            if(yes_piacount > 0){
                                var pia_form  = $('input#attachpiaform')[0].files.length; 
                                if(pia_form === 0){
                                    counter_yes++;
                                }
                            }

                            if(counter_yes > 0){

                                alert('No PIA Form seleted!');

                            }else{

                                var form_file_upload = new FormData($('form#frm_dcrrf')[0]);

                                $.ajax({
                                    type: "POST",
                                    url: 'dcrrfsave.php',
                                    cache:false,
                                    contentType: false,
                                    processData: false, 
                                    data: form_file_upload,
                                            beforeSend: function() {
                                                $('div#modal_spinner').modal('show');
                                    },      
                                    dataType:"html",
                                    complete: function() {
                                      $("div#modal_spinner").modal('hide');
                                    },
                                    success: function(data){

                                            //alert(data);

                                          if(data == ''){
                                            alert('DCRRF successfully saved!');
                                            window.open('index.php','_self');                                  
                                          }else{
                                            alert(data);
                                          }

                                    },  
                                    error: function(xhr, status, error) {
                                        alert(error);
                                    }       
                                    
                                });

                            } 

                        }else{
                        */
                            var form_file_upload = new FormData($('form#frm_dcrrf')[0]);

                            $.ajax({
                                type: "POST",
                                url: 'dcrrfsave.php',
                                cache:false,
                                contentType: false,
                                processData: false, 
                                data: form_file_upload,
                                        beforeSend: function() {
                                            $('div#modal_spinner').modal('show');
                                },      
                                dataType:"html",
                                complete: function() {
                                  $("div#modal_spinner").modal('hide');
                                },
                                success: function(data){

                                    //alert(data);

                                      if(data == ''){
                                        alert('DCRRF successfully saved!');
                                        window.open('index.php','_self');                                  
                                      }else{
                                        alert(data);
                                      }

                                },  
                                error: function(xhr, status, error) {
                                    alert(error);
                                }       
                                
                            }); 


                        //}


                    }                   
                }else{

                    var form_file_upload = new FormData($('form#frm_dcrrf')[0]);

                    $.ajax({
                        type: "POST",
                        url: 'dcrrfsave.php',
                        cache:false,
                        contentType: false,
                        processData: false, 
                        data: form_file_upload,
                                beforeSend: function() {
                                    $('div#modal_spinner').modal('show');
                        },      
                        dataType:"html",
                        complete: function() {
                          $("div#modal_spinner").modal('hide');
                        },
                        success: function(data){

                                //alert(data);

                              if(data == ''){
                                alert('DCRRF successfully saved!');
                                window.open('index.php','_self');                                  
                              }else{
                                alert(data);
                              }

                        },  
                        error: function(xhr, status, error) {
                            alert(error);
                        }       
                        
                    });                     
                }

            
            }else if(docstat == 'N'){ 
                
                
                $.ajax({
                    type: "POST",
                    url: 'check_duplicate.php',
                    cache:false,
                    data: {doccode:doccode},
                    dataType:"html"
                }).done( function(data){
                    //alert(data);
                    if(parseInt(data) == 1){
                        alert('Cannot save! Document No. already exists!');
                        $('input#doccode').focus(); 
                    }else{
                
                            var file_name  = $('input#attachment')[0].files.length;

                            if(file_name === 0){
                                alert('No file seleted!');
                            }else{
                                /*
                                if(scltdoccat == '2' || scltdoccat == '4'){

                                            var counter_yes = 0;
                                            var yes_piacount = parseInt($('input#yes_piacount').val());

                                            if(yes_piacount > 0){
                                                var pia_form  = $('input#attachpiaform')[0].files.length; 
                                                if(pia_form === 0){
                                                    counter_yes++;
                                                }
                                            }

                                            if(counter_yes > 0){

                                                alert('No PIA Form seleted!');

                                            }else{

                                                var form_file_upload = new FormData($('form#frm_dcrrf')[0]);

                                                $.ajax({
                                                    type: "POST",
                                                    url: 'dcrrfsave.php',
                                                    cache:false,
                                                    contentType: false,
                                                    processData: false, 
                                                    data: form_file_upload,
                                                            beforeSend: function() {
                                                                $('div#modal_spinner').modal('show');
                                                    },      
                                                    dataType:"html",
                                                    complete: function() {
                                                      $("div#modal_spinner").modal('hide');
                                                    },
                                                    success: function(data){

                                                            //alert(data);

                                                          if(data == ''){
                                                            alert('DCRRF successfully saved!');
                                                            window.open('index.php','_self');                                  
                                                          }else{
                                                            alert(data);
                                                          }

                                                    },  
                                                    error: function(xhr, status, error) {
                                                        alert(error);
                                                    }       
                                                    
                                                });

                                            } 


                                }else{
                                */
                                    var form_file_upload = new FormData($('form#frm_dcrrf')[0]);

                                    $.ajax({
                                        type: "POST",
                                        url: 'dcrrfsave.php',
                                        cache:false,
                                        contentType: false,
                                        processData: false, 
                                        data: form_file_upload,
                                                beforeSend: function() {
                                                    $('div#modal_spinner').modal('show');
                                        },      
                                        dataType:"html",
                                        complete: function() {
                                          $("div#modal_spinner").modal('hide');
                                        },
                                        success: function(data){

                                              if(data == ''){
                                                alert('DCRRF successfully saved!');
                                                window.open('index.php','_self');                                  
                                              }else{
                                                alert(data);
                                              }

                                        },  
                                        error: function(xhr, status, error) {
                                            alert(error);
                                        }       
                                        
                                    }); 

                                //}

                            }
                            
                    } 
                       
                    
               }); 
                

            }


        }

    });

    
    
    $('button#btn_cancel').hide();
    $('button#btn_cancel_w_notif').hide();
    
    $('button#btn_saveedit').hide();
    $('button#btn_edit').on('click', function(){
        $('input#initiator').prop('disabled',false);
        $('input#datereq').prop('disabled',false);
        $('textarea#docman').prop('disabled',false);
        $('textarea#doctitle').prop('disabled',false);
        $('input#doccode').prop('disabled',false);
        $('input#revno').prop('disabled',false);
        $('select#scltdoccat').prop('disabled',false);
        $('select#scltdoctype').prop('disabled',false);
        $('input.chkstat').prop('disabled',false);
        $('textarea#docauthors').prop('disabled',false);
        $('textarea#detreq').prop('disabled',false);
        $('textarea#justify').prop('disabled',false);
        $('button#btn_cancel').show();
        $('button#btn_cancel_w_notif').show();
        $('button#btn_saveedit').show();
        $(this).hide();

        $('input#attachment').prop('disabled',false);
        $('input#filetitle').prop('disabled',false);
        $('button#btn_replace_file').prop('disabled',false);

        $('input#attachform').prop('disabled',false);
        $('input#formtitle').prop('disabled',false);
        $('button#btn_replace_form').prop('disabled',false);

        $('input#attach_hl').prop('disabled',false);
        $('input#hltitle').prop('disabled',false);
        $('button#btn_replace_hl').prop('disabled',false);

        $('select#slctoff').prop('disabled',false);
        $('button#btn_slctoff').prop('disabled',false);

        // $('input.chkbx_yes').prop('disabled',false);
        // $('input.chkbx_no').prop('disabled',false);

        //$('input#attachpiaform').prop('disabled',false);
        //$('button#btn_rep_piaform').prop('disabled',false);


        var tbodlist = $('tbody#tbodlist');
        tbodlist.find('button.rmvoff').prop('disabled',false);

    });  
    

    
    $('button#btn_saveedit').on('click', function(){

        docstat = $('input#docstatus').val();

        var detreq = $('textarea#detreq').val();
        var justify = $('textarea#justify').val();

        if(isWhitespaceOrEmpty(detreq)){
            alert('Details of Request is required!');
            $('textarea#detreq').focus();
        }else if(isWhitespaceOrEmpty(justify)){
            alert('Justification is required!');
            $('textarea#justify').focus();
        }else{

            // var  dcrrffrm = $('form#frm_dcrrf').serialize();
            
            //window.open('dcrrfsave.php?'+dcrrffrm,'_blank');
            /*
            if($('select#scltdoctype').val() == '3'){
                $("input[name^='offid']").each(function(){
                    dcrrffrm.append('offid[]', $(this).val());
                });        
            }*/

            var scltdoccat = $('#scltdoccat').val();

            /*
            var counter_yes = 0;
            var counter_no = 0;

            if( (docstat == 'N' || docstat == 'R') && (scltdoccat == '2' || scltdoccat == '4')){

                if($('input').hasClass('chkbx_yes')){

                    $('input.chkbx_yes').each(function(){

                        if($(this).prop('checked') == true){
                            counter_yes++;
                        }

                    });

                }else{
                    counter_yes = 4;
                }

                if($('input').hasClass('chkbx_no')){

                    $('input.chkbx_no').each(function(){

                        if($(this).prop('checked') == true){
                            counter_no++;
                        }

                    });

                }else{

                    counter_no = 4;
                }

            }*/

            //console.log(counter_yes+'-'+counter_no);

            if(docstat == 'R'){

                var revno = $('input#revno').val();

                if(isWhitespaceOrEmpty(revno) || parseInt(revno) < 0){
                    alert('Revision is required!');
                    $('input#revno').focus();
                }else if(parseInt(revno) > 0){

                    /*
                    if(scltdoccat == '2' || scltdoccat == '4'){

                        var counter_yes = 0;
                        var yes_piacount = parseInt($('input#yes_piacount').val());

                        if(yes_piacount > 0){
                            var pia_form  = $('input#attachpiaform')[0].files.length; 
                            if(pia_form === 0){
                                counter_yes++;
                            }
                        }

                        if ($("tr#tr_pia_form").is(':visible')){
                            if($("div#div_pia").is(':visible'))
                            counter_yes = 0;
                        }
                       
                        if($('div#div_pia')){
                            counter_yes = 0;
                        }

                        if(counter_yes > 0){

                            alert('No PIA Form seleted!');

                        }else{

                            var dcrrffrm = new FormData($('form#frm_edit_dcrrf')[0]);
                            $.ajax({
                                type: "POST",
                                url: 'dcrrfsaveedit.php',
                                cache:false,
                                contentType: false,
                                processData: false, 
                                data: dcrrffrm,
                                        beforeSend: function() {
                                            $('div#modal_spinner').modal('show');
                                },      
                                dataType:"html",
                                complete: function() {
                                  $("div#modal_spinner").modal('hide');
                                },
                                success: function(data){


                                  if(data == ''){
                                    alert('DCRRF successfully saved!');
                                    window.open(window.location.href,'_self');                                
                                  }else{
                                    alert(data);
                                  }


                                },  
                                error: function(xhr, status, error) {
                                    alert(error);
                                }       
                                
                            }); 


                        }
                    }else{
                    */
                            var dcrrffrm = new FormData($('form#frm_edit_dcrrf')[0]);
                            $.ajax({
                                type: "POST",
                                url: 'dcrrfsaveedit.php',
                                cache:false,
                                contentType: false,
                                processData: false, 
                                data: dcrrffrm,
                                        beforeSend: function() {
                                            $('div#modal_spinner').modal('show');
                                },      
                                dataType:"html",
                                complete: function() {
                                  $("div#modal_spinner").modal('hide');
                                },
                                success: function(data){


                                  if(data == ''){
                                    alert('DCRRF successfully saved!');
                                    window.open(window.location.href,'_self');                                
                                  }else{
                                    alert(data);
                                  }


                                },  
                                error: function(xhr, status, error) {
                                    alert(error);
                                }       
                                
                            }); 

                    //}


                }

            }else if(docstat == 'N'){

                /*
                if(scltdoccat == '2' || scltdoccat == '4'){

                    var counter_yes = 0;
                    var yes_piacount = parseInt($('input#yes_piacount').val());

                    if(yes_piacount > 0){
                        var pia_form  = $('input#attachpiaform')[0].files.length; 
                        if(pia_form === 0){
                            counter_yes++;
                        }
                    }

                    if ($("tr#tr_pia_form").is(':visible')){
                        if($("div#div_pia").is(':visible'))
                        counter_yes = 0;
                    }

                    if(counter_yes > 0){

                        alert('No PIA Form seleted!');

                    }else{

                        var dcrrffrm = new FormData($('form#frm_edit_dcrrf')[0]);

                        $.ajax({
                            type: "POST",
                            url: 'dcrrfsaveedit.php',
                            cache:false,
                            contentType: false,
                            processData: false, 
                            data: dcrrffrm,
                                    beforeSend: function() {
                                        $('div#modal_spinner').modal('show');
                            },      
                            dataType:"html",
                            complete: function() {
                              $("div#modal_spinner").modal('hide');
                            },
                            success: function(data){

                                  if(data == ''){
                                    alert('DCRRF successfully saved!');
                                    window.open(window.location.href,'_self');                                
                                  }else{
                                    alert(data);
                                  }

                            },  
                            error: function(xhr, status, error) {
                                alert(error);
                            }       
                            
                        });


                    }                    


                }else{
                */
                        var dcrrffrm = new FormData($('form#frm_edit_dcrrf')[0]);

                        $.ajax({
                            type: "POST",
                            url: 'dcrrfsaveedit.php',
                            cache:false,
                            contentType: false,
                            processData: false, 
                            data: dcrrffrm,
                                    beforeSend: function() {
                                        $('div#modal_spinner').modal('show');
                            },      
                            dataType:"html",
                            complete: function() {
                              $("div#modal_spinner").modal('hide');
                            },
                            success: function(data){

                                  if(data == ''){
                                    alert('DCRRF successfully saved!');
                                    window.open(window.location.href,'_self');                                
                                  }else{
                                    alert(data);
                                  }

                            },  
                            error: function(xhr, status, error) {
                                alert(error);
                            }       
                            
                        });


                //}


            }else if(docstat == 'D'){ 

                //window.open('dcrrfsaveedit.php?'+dcrrffrm,'_blank');
                
                var dcrrffrm = new FormData($('form#frm_edit_dcrrf')[0]);

                $.ajax({
                    type: "POST",
                    url: 'dcrrfsaveedit.php',
                    cache:false,
                    contentType: false,
                    processData: false, 
                    data: dcrrffrm,
                            beforeSend: function() {
                                $('div#modal_spinner').modal('show');
                    },      
                    dataType:"html",
                    complete: function() {
                      $("div#modal_spinner").modal('hide');
                    },
                    success: function(data){

                          if(data == ''){
                            alert('DCRRF successfully saved!');
                            window.open(window.location.href,'_self');                                
                          }else{
                            alert(data);
                          }

                    },  
                    error: function(xhr, status, error) {
                        alert(error);
                    }       
                    
                }); 
                
            }
        }

    });


    /*
    $(document).on("click","input.chkbx_yes",function(){

        var yes_piacount = parseInt($('input#yes_piacount').val());
        var no_piacount  = parseInt($('input#no_piacount').val());

        if($('input#yes_'+$(this).val()).prop('checked') == true){

            $('input#yes_piacount').val(yes_piacount+1);
            $('input#no_piacount').val(no_piacount-1);

            $('input#no_'+$(this).val()).prop('checked',false);

            $('tr#tr_pia_form').show();

        }else{

            $('input#yes_'+$(this).val()).prop('checked',true);

            //$('tr#tr_pia_form').hide();
        }

    });
    */

    /*
    $(document).on("click","input.chkbx_no",function(){

        var counter_yes = 0;

        var yes_piacount = parseInt($('input#yes_piacount').val());
        var no_piacount  = parseInt($('input#no_piacount').val());

        if($('input#no_'+$(this).val()).prop('checked') == true){

            $('input#yes_piacount').val(yes_piacount-1);
            $('input#no_piacount').val(no_piacount+1);

            $('input#yes_'+$(this).val()).prop('checked',false);

                
                //$('input.chkbx_yes').each(function(){

                    //if($(this).prop('checked') == true){
                        //counter_yes++;
                    //}

                //});
        }else{

            $('input#no_'+$(this).val()).prop('checked',true);

        }  

        if(parseInt($('input#yes_piacount').val()) > 0)  
        $('tr#tr_pia_form').show();
        else
        $('tr#tr_pia_form').hide();
    
    });
    */

    $(document).on('click', 'button#btn_slctoff', function(){

        var offid = parseInt($('select#slctoff').val());
        var offname = $('option:selected', 'select#slctoff').attr('offname');
        //alert(offname);
        var checkdup = 0;

        if($('select#slctoff').val() == '0'){
            alert('Select Office!');
        }else{

            $(".offlist").each(function(){
                if(parseInt($(this).val()) == offid){
                    checkdup++;
                }
            });
            
            if(checkdup != 0){
                alert("Office already on the list. Please select another.");
            }else{
                divID++;
                $('#tbodlist').append('<tr class="diccl'+divID+'" ><td width="85%" ><input type="hidden" class="offlist" name="offid[]" value="'+offid+'" />'+offname+'</td><td align="center"><button type="button" class="btn btn-danger btn-xs" onclick="deloff('+divID+')" > <span class="glyphicon glyphicon-trash" ></span></button></td></tr>');
            }            
        }
        

    });


    $('div#div_newfile').hide();
    $('button#btn_replace_file').on('click', function(){
        $('div#div_file').hide();
        $('div#div_newfile').show();

    });   

    $('button#btn_cancel_file').on('click', function(){
        $('input#attachment').val(null);
        $('div#div_newfile').hide();
        $('div#div_file').show();

    });   
     
    $('div#div_newform').hide();
    $('button#btn_replace_form').on('click', function(){
        $('div#div_form').hide();
        $('div#div_newform').show();

    });   

    $('button#btn_cancel_form').on('click', function(){
        $('input#attachform').val(null);
        $('div#div_newform').hide();
        $('div#div_form').show();

    }); 

    $('div#div_new_hl').hide();
    $('button#btn_replace_hl').on('click', function(){
        $('div#div_hl').hide();
        $('div#div_new_hl').show();

    });   

    $('button#btn_cancel_hl').on('click', function(){
        $('input#attachhisto').val(null);
        $('div#div_new_hl').hide();
        $('div#div_hl').show();

    }); 

    /*
    $('div#div_new_pia').hide();
    $('button#btn_rep_piaform').on('click', function(){
        $('div#div_pia').hide();
        $('div#div_new_pia').show();

    });   

    
    $(document).on("click","button#btn_dl_piaform",function(){

        var con_dl_piaform = confirm("Download PIA Form?");

        if(con_dl_piaform == true){
            window.open('pia_dl.php','_self');
        }
        
    });*/

    
});
    
    
function isWhitespaceOrEmpty(text) {
   return !/[^\s]/.test(text);
}  

function btneditback(docstatid){
    var loc = $('input#loc').val();
    window.open('viewdcrrf.php?docstatid='+docstatid+'&loc='+encodeURIComponent(loc),'_self');

}

/*
function pia(check_yes, check_no){

    var counter_yes = 0;
    var counter_no = 0;

    $('input.chkbx_yes').each(function(){
   
        if($(this).prop('checked') == true){
            //alert('yes');
            counter_yes++;
        }

    });

    $('input.chkbx_no').each(function(){
        if($(this).prop('checked') == true){
            //alert('no');
            counter_no++;
        }

    });

    var check_total = 0;
    check_total = parseInt(counter_yes)+parseInt(counter_no)

    return check_total;
}
*/

function btn_delete(docstatid){
    var confirm_cancel = confirm('Are you sure you want to delete?');
    if(confirm_cancel == true){

            $.ajax({
                type: "POST",
                url: 'dcrrfcancel.php',
                cache:false,
                data: {docstatid:docstatid} ,
                dataType:"html"
            }).done( function(data){
                alert('DCRRF cancelled!');
                window.open('index.php','_self');

            }); 

    }


}

function btn_delete_w_notif(docstatid){
    var confirm_delete = confirm('Are you sure you want to delete?');
    if(confirm_delete == true){

            $.ajax({
                type: "POST",
                url: 'dcrrfcancel_wnotif.php',
                cache:false,
                data: {docstatid:docstatid} ,
                dataType:"html"
            }).done( function(data){
                alert('DCRRF cancelled!');
                window.open('index.php','_self');

            }); 

    }


}



function deloff(idval){
    $('.diccl'+idval).hide();
    $('.diccl'+idval).html('');
    var condel = confirm('Are you sure you want to delete office?');

} 


function delofflist(deloffid){
    
    var condeloff = confirm("Are you sure you want to delete office?\nThis will be permanently deleted.");
    if(condeloff == true){
        
        $.ajax({
           url: '../edit/deloffice.php',
           dataType : "html",
           cache : false,        
           type: "POST",
           data: {audid:deloffid},  
        }).done(function(response){
            //alert(response);
            alert("Office successfully deleted!");
            $('.trofflist'+deloffid).hide('');
            $('.trofflist'+deloffid).html('');
            
        });        
        

    }

}      

<?php
session_start();
if(!isset($_SESSION['userid']))
header("Location: ../ ");

include '../connect.php';

extract($_POST);

if($docstat == 'R' || $docstat == 'D'){?>
    <table style="border-collapse: collapse;" border="1" width="100%">
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;" width="20%"><strong>Document Title</strong></td>
            <td>
                <select style="width:100%; padding:3px; " id="scltdoc" name="scltdoc" >
                    <?php
                    $qdoc = mysqli_query($db," 
                                SELECT 
                                    `docid`,
                                    `title`,
                                    `tbl_document`.`doctypeid`, 
                                    `catid`,
                                    `category`,
                                    `code`, 
                                    `author`,
                                    `doctypename`,
                                    IFNULL((SELECT `noOfRev`+1 FROM `tbl_doc_stat` WHERE `tbl_doc_stat`.`docid` = `tbl_document`.`docid` AND `tbl_doc_stat`.`stat` = 'R' AND `tbl_doc_stat`.`status` = 'A' ORDER BY `datesubmit` DESC LIMIT 1),1) AS `revno`
                                FROM 
                                    `tbl_document` 
                                INNER JOIN 
                                    `tbl_doctype` ON `tbl_doctype`.`doctypeid` = `tbl_document`.`doctypeid`
                                WHERE 
                                    `officeid` = '$officeid' 
                                    AND `status` = 'A' 
                                ORDER BY `code` ASC ");
                    
                    while($rdoc = mysqli_fetch_array($qdoc, MYSQLI_ASSOC)){?>
                        <option value="<?php print $rdoc['docid']; ?>" doccatid="<?php print $rdoc['catid']; ?>" doccat="<?php print $rdoc['category']; ?>" doctypename="<?php print $rdoc['doctypename']; ?>" doctypeid = "<?php print $rdoc['doctypeid']; ?>" doctitle="<?php print $rdoc['title']; ?>" doccode="<?php print $rdoc['code']; ?>" docauthor = "<?php print $rdoc['author']; ?>" docrevno = "<?php print $rdoc['revno']; ?>" ><?php print $rdoc['code'].' - '.$rdoc['title']; ?></option>
                    <?php
                    $rowcount++;
                    }?>
                </select>
                <textarea style="width:100%; display:none;"  name="doctitle" id="doctitle"></textarea>
                <input type="hidden" name="scltdoccat" id="scltdoccat" />
                <input type="hidden" name="doccat" id="doccat" value="" />
                <input type="hidden" name="doctypeid" id="doctypeid" />
                <input type="hidden" name="doccode" id="doccode" value="" />
                <textarea style="display:none;" name="docauthors"  id="docauthors" ></textarea>
            </td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
            <td id="tdcat"><?php #print $category; ?></td>
        </tr> 
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
            <td id="tddoctype" ><?php #print $doctypename; ?></td>              
        </tr> 

        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No</strong></td>
            <td id="tddocno" ><?php #print $docno; ?></td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
            <td id="tdauthor"><?php #print $author; ?></td>
        </tr>   
        
        <?php
        if($docstat == 'R'){?>  
            <tr>
                <td style="background-color:#e3e3e3; padding: 2px;"><strong>Revision No</strong></td>
                <td><input type="text" id="revno" name="revno" id="revno" style="width:100%;" /></td>
            </tr>


            <tr>
                <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>File</strong></td>
                <td>
                    <!-- <input type="text" id="filetitle" name="filetitle" placeholder="File Title" style="width:100%;" /><br /> -->
                    <input type="file" id="attachment" name="attachment" style="width:100%;" >
                </td>
            </tr> 
            <tr>
                <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Form(s)</strong></td>
                <td>
                    <!-- <input type="text" id="formtitle" name="formtitle" placeholder="Form Title" style="width:100%;" /><br /> -->
                    <input type="file" name="attachform[]" multiple style="width:100%;" >
                </td>
            </tr> 
            <tr>
                <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Revision History Log</strong></td>
                <td>
                    <input type="file" id="attach_hl" name="attach_hl" style="width:100%;" >
                </td>
            </tr>  
            <!--
            <tr id="tr_interface_office_list" style="display:none;" >
                <td style="background-color:#e3e3e3; padding: 2px;"><strong>Office Interface</strong></td>
                <td id="td_interface_office_list"></td>
            </tr> 

            <tr id="tr_pia_init_q" >
                <td colspan="2" style="padding: 5px;" >
                    <table style="border-collapse: collapse;" border="1" width="100%" >
                        <tr>
                            <td colspan="3" >
                                <strong>INITIAL SCREENING QUESTIONS</strong> <br />
                                <i>(Answering “Yes” to any of the screening questions below means the process will undergo PIA and must fill in Form 2 – Single Process/Project Privacy Impact Assessment. No need to attach Form 2 if all answers are “No.”)</i>
                            </td>
                        </tr>

                        <?php
                        /*
                        $qpiaq = mysqli_query($db," 
                                    SELECT 
                                        `pia_id`,
                                        `question_text`,
                                        `sorting` 
                                    FROM 
                                        `tbl_pia_question` 
                                    WHERE
                                        `status` = 'A'
                                    ORDER BY `sorting` ASC ");
                        
                        while($rpiaq = mysqli_fetch_array($qpiaq, MYSQLI_ASSOC)){
                        */?>                                            

                        <tr>
                            <td width="5%"><?php #print $rpiaq['sorting']; ?>.</td>
                            <td width="80%" ><?php #print $rpiaq['question_text']; ?></td>
                            <td width="15%" >
                                <label><input type="checkbox" name="chkbx_yes[]" class="chkbx_yes" value="<?php #print $rpiaq['pia_id']; ?>" id="yes_<?php #print $rpiaq['pia_id']; ?>" /> Yes</label> 
                                <label><input type="checkbox" name="chkbx_no[]" class="chkbx_no" value="<?php #print $rpiaq['pia_id']; ?>" id="no_<?php #print $rpiaq['pia_id']; ?>" checked /> No</label> 
                        </tr>

                        <?php
                        #}?>

                    </table>
                </td> 
            </tr>
            
            <tr id="tr_pia_form" style="display:none;" >
                <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong>&nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
                <td>
                    <input type="file" name="attachpiaform" style="width:100%;" >
                </td>
            </tr>-->

        <?php
        }else{?>

            <tr id="tr_interface_office_list" style="display:none;" >
                <td style="background-color:#e3e3e3; padding: 2px;"><strong>Office Interface</strong></td>
                <td id="td_interface_office_list"></td>
            </tr> 

        <?php
        }?>

    </table> 

<?php
}else if($docstat = 'N'){?>

    <table style="border-collapse: collapse;" border="1" width="100%">
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;" width="20%" ><strong>Document Title</strong></td>
            <td><textarea style="width:100%;" name="doctitle"  id="doctitle" rows="1"></textarea></td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Category</strong></td>
            <td>
                <select style="width:100%; padding:3px;" id="scltdoccat" name="scltdoccat" >
                    <?php
                    $qdoccat = mysqli_query($db," 
                                SELECT 
                                    `catid`,
                                    `catname` 
                                FROM 
                                    `tbl_category` 
                                ORDER BY `catname` ASC ");
                    
                    while($rdoccat = mysqli_fetch_array($qdoccat, MYSQLI_ASSOC)){
                    ?>
                        <option value="<?php print $rdoccat['catid']; ?>" doccatname="<?php print $rdoccat['catname']; ?>"  ><?php print $rdoccat['catname']; ?></option>
                    <?php
                    }?>
                </select>    
                <input type="hidden" name="doccat" id="doccat" />            
            </td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document Type</strong></td>
            <td>
                <select style="width:100%; padding:3px;" id="scltdoctype" name="scltdoctype" >
                    <?php
                    $qdoctype = mysqli_query($db," 
                                SELECT 
                                    `doctypeid`,
                                    `doctypename` 
                                FROM 
                                    `tbl_doctype` 
                                ORDER BY `doctypename` ASC ");
                    
                    while($rdoctype = mysqli_fetch_array($qdoctype, MYSQLI_ASSOC)){
                    ?>
                        <option value="<?php print $rdoctype['doctypeid']; ?>" <?php $rdoctype['doctypeid'] == '4' ? print 'selected' : ''; ?> ><?php print $rdoctype['doctypename']; ?></option>
                    <?php
                    }?>
                </select>  
                <input type="hidden" name="doctypeid" id="doctypeid" value="4" />              
            </td>
        </tr> 
                      
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Document No</strong></td>
            <td><input type="text" style="width:100%;" name="doccode" id="doccode" /></td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;"><strong>Author(s)</strong></td>
            <td><textarea style="width:100%;" name="docauthors"  id="docauthors" rows="1"></textarea></td>
        </tr>
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;" valign="top"><strong>File</strong></td>
            <td>
                <!-- <input type="text" id="filetitle" name="filetitle" placeholder="File Title" style="width:100%;" /><br /> -->
                <input type="file" id="attachment" name="attachment" style="width:100%;" >
            </td>
        </tr> 
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Form(s)</strong></td>
            <td>
                <!-- <input type="text" id="formtitle" name="formtitle" placeholder="Form Title" style="width:100%;" /><br /> -->
                <input type="file" name="attachform[]" multiple style="width:100%;" >
            </td>
        </tr> 
        <tr>
            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Revision History Log</strong></td>
            <td>
                <input type="file" id="attach_hl" name="attach_hl" style="width:100%;" >
            </td>
        </tr> 
        <tr id="tr_interface" >
            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Office Interface</strong></td>
            <td>
                <div>
                    <table style="width: 100%; border-collapse: collapse;"  border="1" >
                        <tr>
                            <td width="85%" >
                                <select id="slctoff" name="slctoff" style="width:100%; padding: 3px;" >
                                    <option value="0" >--Select Office--</option>
                                    <?php 
                                    $offid = $_SESSION['officeid'];
                                    $queryoffice = mysqli_query($db," SELECT `officeID`, `officeName` FROM `tbl_office` WHERE `officeID` <> '$offid' ORDER BY `officeName` ASC ");
                                    while($rowoffice = mysqli_fetch_array($queryoffice, MYSQLI_ASSOC)){?>
                                        <option value="<?php print $rowoffice['officeID'] ?>" offname = "<?php print $rowoffice['officeName']; ?>" ><?php print $rowoffice['officeName'] ?></option>
                                    <?php
                                    }?>
                                </select>                                                        
                            </td>
                            <td align="right" ><button type="button" class="btn btn-primary btn-xs" id="btn_slctoff" ><span class="glyphicon glyphicon-plus" ></span> Add</button></td>
                        </tr>
                    </table>                                            
                </div>
                <div id="divofflist" style="margin-top:10px;" >
                    <table width="100%" border="1" style="border-collapse: collapse;" cellpadding="0" cellspacing="0" >
                        <tbody id="tbodlist" >
                        </tbody>
                    </table>                                            
                </div>
            </td>
        </tr>

        <!--
        <tr id="tr_pia_init_q" >
            <td colspan="2" style="padding: 5px;" >
                <table style="border-collapse: collapse;" border="1" width="100%" >
                    <tr>
                        <td colspan="3" >
                            <strong>INITIAL SCREENING QUESTIONS</strong> <br />
                            <i>(Answering “Yes” to any of the screening questions below means the process will undergo PIA and must fill in Form 2 – Single Process/Project Privacy Impact Assessment. No need to attach Form 2 if all answers are “No.”)</i>
                        </td>
                    </tr>

                    <?php
                    /*
                    $qpiaq = mysqli_query($db," 
                                SELECT 
                                    `pia_id`,
                                    `question_text`,
                                    `sorting` 
                                FROM 
                                    `tbl_pia_question` 
                                WHERE
                                    `status` = 'A'
                                ORDER BY `sorting` ASC ");
                    
                    while($rpiaq = mysqli_fetch_array($qpiaq, MYSQLI_ASSOC)){*/?>                                            

                    <tr>
                        <td width="5%"><?php #print $rpiaq['sorting']; ?>.</td>
                        <td width="80%" ><?php #print $rpiaq['question_text']; ?></td>
                        <td width="15%" >
                            <label><input type="checkbox" name="chkbx_yes[]" class="chkbx_yes" value="<?php #print $rpiaq['pia_id']; ?>" id="yes_<?php #print $rpiaq['pia_id']; ?>" /> Yes</label> 
                            <label><input type="checkbox" name="chkbx_no[]" class="chkbx_no" value="<?php #print $rpiaq['pia_id']; ?>" id="no_<?php #print $rpiaq['pia_id']; ?>" checked /> No</label> 
                    </tr>

                    <?php
                    #}?>
                </table>
            </td> 
        </tr>
        
        <tr id="tr_pia_form" style="display:none;" >
            <td style="background-color:#e3e3e3; padding: 2px;" valign="top" ><strong>Attach PIA Form</strong> &nbsp;&nbsp;<button type="button" id="btn_dl_piaform" class="btn btn-success btn-xs" title="Download PIA Form" ><span class="glyphicon glyphicon-arrow-down" ></span></button></td>
            <td>
                <input type="file" name="attachpiaform" style="width:100%;" >
            </td>
        </tr>-->

    </table>

<?php
}?>
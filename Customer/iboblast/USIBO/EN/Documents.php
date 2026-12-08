
<!--J S O N   S T A R T-->

<?php 
    require('CR_community.php');
    require('KR_community.php');
   $documents_json_file = 'iboblast/USIBO/EN/documents.json';
   $documents = file_get_contents($documents_json_file);
   $datadoc = json_decode($documents);
   $countidcard = 0;
   $text_link_card = array();
   $uagent = $_SERVER['HTTP_USER_AGENT'];

    function os_info($uagent)
    {
        // the order of this array is important
        global $uagent;
        $oses   = array(
            'Win311' => 'Win16',
            'Win95' => '(Windows 95)|(Win95)|(Windows_95)',
            'WinME' => '(Windows 98)|(Win 9x 4.90)|(Windows ME)',
            'Win98' => '(Windows 98)|(Win98)',
            'Win2000' => '(Windows NT 5.0)|(Windows 2000)',
            'WinXP' => '(Windows NT 5.1)|(Windows XP)',
            'WinServer2003' => '(Windows NT 5.2)',
            'WinVista' => '(Windows NT 6.0)',
            'Windows 7' => '(Windows NT 6.1)',
            'Windows 8' => '(Windows NT 6.2)',
            'WinNT' => '(Windows NT 4.0)|(WinNT4.0)|(WinNT)|(Windows NT)',
            'OpenBSD' => 'OpenBSD',
            'SunOS' => 'SunOS',
            'Ubuntu' => 'Ubuntu',
            'Android' => 'Android',
            'Linux' => '(Linux)|(X11)',
            'iPhone' => 'iPhone',
            'iPad' => 'iPad',
            'MacOS' => '(Mac_PowerPC)|(Macintosh)',
            'QNX' => 'QNX',
            'BeOS' => 'BeOS',
            'OS2' => 'OS/2',
            'SearchBot' => '(nuhk)|(Googlebot)|(Yammybot)|(Openbot)|(Slurp)|(MSNBot)|(Ask Jeeves/Teoma)|(ia_archiver)'
        );
        $uagent = strtolower($uagent ? $uagent : $_SERVER['HTTP_USER_AGENT']);
        foreach ($oses as $os => $pattern)
            if (preg_match('/' . $pattern . '/i', $uagent))
                return $os;
        return 'Unknown';
    }
    
    $uagent = os_info($uagent);
    
 ?>

<!--J S O N   E N D-->

<!--L I N K S  S T A R T-->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <link rel="stylesheet" href="iboblast/USIBO/EN/css/documents.css">

<!--L I N K S  E N D-->

<!--H T M L  S T A R T-->

    <!--H E A D E R  S T A R T-->
<!--<style>
.container {
    max-width: 1320px;
}
div.category {
    padding-top: 0;
}    
div#line1 {
    margin-left: 90px;
}    
</style>-->
        <div id="line1" class="row section">
            <div class="col text-center">
                <h1 class="title">Documents</h1>
            </div><!-- .col -->
        </div><!-- .row -->
        <div class="row section">
            <div class="col text-center">
                <p>Here you will find all the relevant documents that you may need for your business! Document topics that you will find in this section are categorized by: Forms, Brochures and Business Tools. The materials offered in this section are offered in many languages to assist you in growing your business. <i>To download any document, click on the language flag button of your choice.</i></p>
            </div><!-- .col -->
        </div><!-- .row -->
        
    <!--H E A D E R  E N D-->

    <!--S E A R C H  S T A R T-->

        <div class="row section">
            <div class="col text-center">
                <div class="search-group">
                    <input id="docsearch" type="text" placeholder="Search document">
                    <div class="input-group-append">
                        <span><i class="fas fa-search"></i></span>
                    </div><!-- .input-group-append -->
                </div><!-- .input-group -->
            </div><!-- .col -->
        </div><!-- .row -->

    <!--S E A R C H  E N D-->

    <!--C A T E G O R I E  S T A R T-->

        <div class="row section spacer">
            <div class="col">
                <!-- ?php if ( $ibo_id == 17 ) { echo '<div style="display: none;" class="categories">'; } else { echo '<div class="categories">'; } ? -->
                <div class="categories">
                    <div id="jsbforms" class="category active initial">
                        <p>Forms</p>
                    </div><!-- .category -->
<!--                    <div id="jsbnfr" class="category">
                        <p>NFR Forms</p>
                    </div>-->
                    <!-- .category -->
                    <div id="jsbrochures" class="category">
                        <p>Brochures</p>
                    </div><!-- .category -->
                    <div id="jsbtools" class="category last">
                        <p>Business Tools</p>
                    </div><!-- .category -->
                </div><!-- .categories -->
            </div><!-- .col -->
        </div><!-- .row -->
        <div class="row">
            <div class="col">
                <div id="result"></div>
            </div>
        </div>

    <!--C A T E G O R I E  E N D-->

<!--C A R D S  S T A R T-->

<div class="container-fluid">
    <div id="docssec">
        <div id="line1" class="row section spacer">
            <?php 

            //echo $ibo_id;

            if( $ibo_id == 17 ) {
                documentsManager( "US,KR" );
            }
            
            else if( $ibo_id == 27 ) {

                documentsManager( "US,CR" );

            } else {

                documentsManager( "US" );

            }

			
            function documentsManager( $which_commnubity = "US,CR" ) { 

                global $documents, $datadoc, $countidcard, $text_link_card, $uagent;


                foreach ($datadoc as $datadocs) { 


                    $avail_languages = $datadocs->languages;
                    $docs_languages = explode(',', $avail_languages);
                    $date_divider = "/";

                    if( $which_commnubity == $datadocs->community || $datadocs->category == 'brochures' || $datadocs->category == 'bustools' || $datadocs->category == 'nfr' ) {

                        echo '
                        <div class="col-md card '.$datadocs->category.'">
                        <div class="title doctitle">
                            <p>'.$datadocs->name.'</p>
                        </div>
                        <div style="display: none;">
                            <p>'.$datadocs->tags.'</p>
                        </div>
                        <div class="separator"></div>
                        <div class="docdesc">
                            <p>'.$datadocs->description.'</p>
                        </div>         
                        <div class="docdown">
                            <p class="title download-txt">'.$datadocs->downloadtext.'</p>
                            <div class="dropdown">
                                <a class="btn btn-default dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i>Language</i>
                                </a>
                                <div class="dropdown-menu">
                          '; 
                        foreach ($docs_languages as $docs_language) {
                            switch ($docs_language) {
                                case 'EN':
                                    $flag = "US";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->en_doc_url, $en_matches);
                                    $file_date = $en_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider,2,0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->en_doc_url;
                                    break;
                                case 'SP':
                                    $flag = "ES";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->sp_doc_url, $sp_matches);
                                    $file_date = $sp_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->sp_doc_url;
                                    break;
                                case 'KR':
                                    $flag = "KO";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->kr_doc_url, $kr_matches);
                                    $file_date = $kr_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->kr_doc_url;
                                    break;
                                case 'ZHT':
                                    $flag = "CN";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->zht_doc_url, $zht_matches);
                                    $file_date = $zht_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->zht_doc_url;
                                    break;
                                case 'ZHS':
                                    $flag = "CN";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->zhs_doc_url, $zhs_matches);
                                    $file_date = $zhs_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->zhs_doc_url;
                                    break;
                                case 'FR':
                                    $flag = "FR";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->fr_doc_url, $fr_matches);
                                    $file_date = $fr_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->fr_doc_url;
                                    break;      
                                default:
                                    $flag = "US";
                                    $file_date_arr = preg_match_all("/\d\d\d\d\d\d/D", $datadocs->en_doc_url, $en_matches);
                                    $file_date = $en_matches[0][0];
                                    $final_date = substr_replace(substr_replace($file_date, $date_divider, 2, 0), $date_divider, 5, 0);
                                    $date = $final_date;
                                    $url = $datadocs->en_doc_url;
                                    break;
                            }
                            echo '
                            <span data-toggle="tooltip" data-placement="top" data-html="true" title="Last update<br>YY/MM/DD">
                                <a class="dropdown-item" href="'.$url.'" target="_blank">
                                    <table style="width:100%">
                                        <tr>
                                            <td>
                                                <img src="iboblast/USIBO/EN/img/flag_'.$flag.'.svg" alt="">'.$docs_language.'-'.$date.'
                                            </td>
                                            <td style="text-align:right;">
                                                <div class="downico">
                                                    <i class="fas fa-arrow-down"></i>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </a>
                            </span>

                            ';
                        }
                          echo '
                          </div><!-- dropdown-item -->
                          </div><!-- dropdown-menu -->
                          </div><!-- .docdown -->
                          <div class="separator_new"></div>
                          <div class="sm-do-share-cointainer">
                          <p>Share it:</p>
                          ';  
                            if($uagent == "MacOS" || $uagent == "iPhone" || $uagent == "iPad")
                            {
                                 echo'
                                <div class="boton-container-multishare'.$countidcard.'">
                                    <a href="'.$datadocs->share_mailto_links.'">
                                    <div class="sm-do-share-icon-cont share-tooltip">
                                    <img src="iboblast/USIBO/EN/img/email_2.svg" alt="">
                                    <span class="share-tooltiptext">Share by Email</span>
                                    </div>
                                    </a>
                                    <a href="'.$datadocs->share_sms_links.'">
                                    <div class="sm-do-share-icon-cont share-tooltip">
                                    <img src="iboblast/USIBO/EN/img/sms_2.svg" alt="">
                                    <span class="share-tooltiptext">Share by SMS</span>
                                    </div>
                                    </a>
                                    <a href="'.$datadocs->share_whatsapp_links.'">
                                    <div class="sm-do-share-icon-cont share-tooltip">
                                    <img src="iboblast/USIBO/EN/img/whatsapp_2.svg" alt="">
                                    <span class="share-tooltiptext">Share by Whatsapp</span>
                                    </div>
                                    </a>
                                </div>
                                ';
                            }
                            else
                            {
                                echo'
                                <div class="boton-container-multishare'.$countidcard.'">
                                    <a href="'.$datadocs->share_mailto_links.'">
                                    <div class="sm-do-share-icon-cont share-tooltip">
                                    <img src="iboblast/USIBO/EN/img/email_2.svg" alt="">
                                    <span class="share-tooltiptext">Share by Email</span>
                                    </div>
                                    </a>
                                    <a href="'.$datadocs->share_whatsapp_links.'">
                                    <div class="sm-do-share-icon-cont share-tooltip">
                                    <img src="iboblast/USIBO/EN/img/whatsapp_2.svg" alt="">
                                    <span class="share-tooltiptext">Share by Whatsapp</span>
                                    </div>
                                    </a>
                                </div>
                                ';
                            }
                            
                            echo'
                                <div class="boton-container-unishare'.$countidcard.'">
                                <span class="cf"></span>
                                <button class="boton-share-newstyle">OPTIONS</button>
                                </div>

                             </div>

                              
                              </div><!-- .card -->
                            ';
                            $temporal_link_string = $datadocs->share_mobile_links;
                            array_push($text_link_card, $temporal_link_string);
                            $countidcard++;

                    } 


                }
            }
               
            ?>
        </div><!-- .row -->
    </div><!-- #docsec -->
</div><!-- .container-fluid -->
<script>
    <?php 
        for ($i=0; $i < $countidcard; $i++) 
        {
            echo'
            var shareButton'.$i.' = document.querySelector(".boton-container-unishare'.$i.'");
            var containerButton'.$i.' = document.querySelector(".boton-container-multishare'.$i.'");
            if ("share" in navigator) {
                
                shareButton'.$i.'.style.display = "initial";
                containerButton'.$i.'.style.display = "none";
                shareButton'.$i.'.addEventListener("click", share'.$i.')
                    function share'.$i.'() {
                    navigator.share({
                    text: "'.$text_link_card[$i].'",
                    })
              }
            }
            else
            {
                containerButton'.$i.'.style.display = "initial";
                shareButton'.$i.'.style.display = "none";
            }
            ';
        }
    ?>

</script>

<!--C A R D S  E N D-->

<!--J S  S C R I P T S  S T A R T-->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
<script src="iboblast/USIBO/EN/js/docs.js"></script>

<!--J S  S C R I P T S  E N D-->

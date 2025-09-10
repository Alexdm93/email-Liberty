<?php

$client = $_GET['c'];
$initiative = $_GET['i'];

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://email.templet.io/admin/include/getEmailsList.php?client='.$client.'&initiative='.$initiative,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
));

$emails = curl_exec($curl);

curl_close($curl);

$emails = json_decode($emails, true);
$emailList = "";


foreach ($emails as $key => $email) {
    $_client     = $email['client'];
    $_initiative = $email['initiative'];
    $_email      = $email['email'];
    $content = 'https://email.templet.io/emails/'.$_client.'/'.$_initiative.'/'.$_email;
    $data = @get_meta_tags($content);
    
    $_thumbnail = empty($data['thumbnail']) ? 'https://email.templet.io/admin/assets/images/launch_example.png' : $data['thumbnail'];
    $editEmail = $_client.'_'.$_initiative.'__'.$_email;
    $previewEmail = $_client.'/'.$_initiative.'/'.$_email;

    $title = isset($data['title']) ? $data['title'] : $_email;
    $shortTitle = isset($data['title']) ? $data['title'] : $_email;
    if(strlen($title) > 25){
        $shortTitle = substr($shortTitle, 0, 22).'...';
    }

    $emailList .='<div class="email-item item mb-3" data-client="'.$_client.'" data-initiative="'.$_initiative.'" data-email="'.$_email.'">';
    $emailList .='    <div class="row align-items-center">';
    $emailList .='        <div class="col-12">';
    $emailList .='            <div class="card">';
    $emailList .='                <div class="card-body">';
    $emailList .='                    <div class="row align-items-center justify-content-between">';
    $emailList .='                        <div class="col px-0">';
    $emailList .='                            <p class="m-0" title="'.$title.'" data-title="'.$title.'" data-tooltip="tooltip">';
    $emailList .='                                <span class="me-2"><img src="'.$_thumbnail.'" class="border rounded" alt=""></span>';
    $emailList .='                                '.$shortTitle;
    $emailList .='                            </p>';
    $emailList .='                        </div>';
    $emailList .='                        <div class="col-2 d-grid d-md-flex justify-content-md-end">';
    $emailList .='                            <div class="dropdown">';
    $emailList .='                                <a class="btn" style="padding: 0.4rem 0.5rem;">';
    $emailList .='                                    <span>';
    $emailList .='                                        <svg xmlns="http://www.w3.org/2000/svg" width="15.999" height="4.001" viewBox="0 0 15.999 4.001">';
    $emailList .='                                            <path id="path-submenu-home" d="M12,2a2,2,0,1,1,2,2A2,2,0,0,1,12,2ZM6,2A2,2,0,1,1,8,4,2,2,0,0,1,6,2ZM0,2A2,2,0,1,1,2,4,2,2,0,0,1,0,2Z" fill="#9c9d9e"/>';
    $emailList .='                                        </svg>                                                                               ';
    $emailList .='                                    </span>                                                        ';
    $emailList .='                                </a>';
    $emailList .='                                ';
    $emailList .='                                <div class="dropdown-content">';
    $emailList .='                                    <p class="mb-2"><a role="button" class="link" onclick="insertEmail(this);">';
    $emailList .='                                        <span class="me-2">';
    $emailList .='                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" viewBox="0 0 14.549 14.556">';
    $emailList .='                                                <g id="layer1" transform="translate(14.549 0) rotate(90)">';
    $emailList .='                                                    <path id="Path_2505" data-name="Path 2505" d="M14.118,0H.434A.434.434,0,0,0,0,.431V9.326a.433.433,0,0,0,.436.436h3.42a.434.434,0,0,0,0-.868H.868V.868H13.687V8.894H10.7a.434.434,0,1,0,0,.868h3.422a.432.432,0,0,0,.307-.128.438.438,0,0,0,.128-.31V.432A.436.436,0,0,0,14.118,0Z" transform="translate(0 0)" fill="#707070"/>';
    $emailList .='                                                    <path id="Path_2506" data-name="Path 2506" d="M7.277,5.471a.435.435,0,0,0-.435.435v7.158l-1.309-1.31a.436.436,0,0,0-.744.309.432.432,0,0,0,.127.308l2.057,2.052a.428.428,0,0,0,.3.128.444.444,0,0,0,.312-.129L9.639,12.37a.436.436,0,1,0-.617-.616L7.712,13.07V5.906A.435.435,0,0,0,7.277,5.471Z" transform="translate(14.556 20.02) rotate(180)" fill="#707070"/>';
    $emailList .='                                                </g>';
    $emailList .='                                            </svg>';
    $emailList .='                                        </span>';
    $emailList .='                                        Insert';
    $emailList .='                                    </a></p>';
    $emailList .='                                    <p class="mb-2"><a href="https://email.templet.io/emails/'.$previewEmail.'" target="_blank">';
    $emailList .='                                        <span class="me-2">';
    $emailList .='                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" viewBox="0 0 15.05 11.287">';
    $emailList .='                                                <g id="icon-preview" transform="translate(-3.01 -5.01)">';
    $emailList .='                                                    <g id="Group_220" data-name="Group 220" transform="translate(3.01 5.01)">';
    $emailList .='                                                        <path id="Path_2503" data-name="Path 2503" d="M11.525,17.287a7.55,7.55,0,0,1-7.511-5.532.451.451,0,0,1,0-.224A7.55,7.55,0,0,1,11.525,6a7.55,7.55,0,0,1,7.511,5.532.451.451,0,0,1,0,.224A7.55,7.55,0,0,1,11.525,17.287ZM4.956,11.644a6.63,6.63,0,0,0,6.569,4.7,6.63,6.63,0,0,0,6.569-4.7,6.629,6.629,0,0,0-6.569-4.7,6.629,6.629,0,0,0-6.569,4.7Z" transform="translate(-4 -6)" fill="#707070"/>';
    $emailList .='                                                    </g>';
    $emailList .='                                                    <g id="Group_221" data-name="Group 221" transform="translate(7.713 7.832)">';
    $emailList .='                                                        <path id="Path_2504" data-name="Path 2504" d="M11.822,14.644a2.822,2.822,0,1,1,2.822-2.822A2.825,2.825,0,0,1,11.822,14.644Zm0-4.7A1.881,1.881,0,1,0,13.7,11.822,1.883,1.883,0,0,0,11.822,9.941Z" transform="translate(-9 -9)" fill="#707070"/>';
    $emailList .='                                                    </g>';
    $emailList .='                                                </g>';
    $emailList .='                                            </svg>';
    $emailList .='                                        </span>';
    $emailList .='                                        Preview';
    $emailList .='                                    </a></p>';
    $emailList .='                                    <p class="mb-0"><a href="https://email.templet.io/admin/builder.php?email='.$editEmail.'" target="_blank">';
    $emailList .='                                        <span class="me-2">';
    $emailList .='                                            <svg xmlns="http://www.w3.org/2000/svg" width="15.072" height="15.05" viewBox="0 0 15.072 15.05">';
    $emailList .='                                                <g id="icon-edit" transform="translate(0.1 0.1)">';
    $emailList .='                                                    <path id="Union_28" data-name="Union 28" d="M1.279,15.05A1.28,1.28,0,0,1,0,13.771V3.841A1.28,1.28,0,0,1,1.279,2.562h5.3a.472.472,0,1,1,0,.944h-5.3a.338.338,0,0,0-.338.338v9.928a.339.339,0,0,0,.338.339H11.2a.339.339,0,0,0,.339-.339V8.69a.472.472,0,1,1,.944,0v5.081a1.281,1.281,0,0,1-1.279,1.279Zm1.947-3.229a.791.791,0,0,1-.2-.724l.1-.486c.182-.865.371-1.755.561-2.63a1.1,1.1,0,0,1,.281-.512c.423-.431.856-.864,1.275-1.282L7,4.429c1.35-1.35,2.744-2.745,4.109-4.117a.963.963,0,0,1,.7-.312,1.08,1.08,0,0,1,.121.007l.057.007a2.455,2.455,0,0,1,.626.139,4.046,4.046,0,0,1,2.253,2.208,2.648,2.648,0,0,1,.145.5l0,.018.021.092c.006.03.013.06.02.09a.519.519,0,0,1,.012.156,1.1,1.1,0,0,1-.326.706C12.377,6.29,9.97,8.7,7.592,11.078a1.081,1.081,0,0,1-.555.3c-.59.122-1.191.249-1.772.372l-.78.165-.534.112a.987.987,0,0,1-.175.017A.781.781,0,0,1,3.226,11.821ZM11.781.968C10.408,2.347,9.013,3.741,7.665,5.09L6.224,6.531c-.476.474-1,.994-1.586,1.592a.193.193,0,0,0-.031.052c-.16.743-.32,1.5-.476,2.232L4,11.047l2.854-.6a.145.145,0,0,0,.08-.042L8.721,8.612c1.758-1.758,3.575-3.576,5.365-5.361a.134.134,0,0,0,.044-.064c0-.016-.007-.032-.01-.048s-.011-.051-.015-.076a1.871,1.871,0,0,0-.091-.33A3.139,3.139,0,0,0,12.268,1.02a1.544,1.544,0,0,0-.392-.079L11.83.936h0A.252.252,0,0,0,11.781.968Z" transform="translate(-0.1 -0.1)" fill="#707070"/>';
    $emailList .='                                                </g>';
    $emailList .='                                            </svg> ';
    $emailList .='                                        </span>                                                                            ';
    $emailList .='                                        Edit';
    $emailList .='                                    </a></p>';
    $emailList .='                                </div>';
    $emailList .='                            </div>';
    $emailList .='                        </div>';
    $emailList .='                    </div>';
    $emailList .='                </div>';
    $emailList .='            </div>';
    $emailList .='        </div>';
    $emailList .='    </div>';
    $emailList .='</div>';


    // $emailsList[] = array(
    //     'client'     => $_client,
    //     'initiative' => $_initiative,
    //     'email'      => $_email,
    //     'title'      => $title
    // );
};



echo $emailList;

?>
<?php
	// constructor
	$this->load->library('Pdf');
	
	$pdf = new Pdf();
        $pdf->SetCreator('lmsvawo');
        $pdf->SetAuthor('lmsvawo');
        $pdf->SetTitle('Certificate Print');
        $pdf->SetSubject('Certificate Print');
        $pdf->SetKeywords('Certificate, PDF');

        // remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        $pdf->SetAutoPageBreak(false, 0);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->SetFont('times', 'BI', 20);

        $pdf->AddPage('l');

        $img_file = base_url().'uploads/certificates/'.$certificate_data->template_image;

        $pdf->Image($img_file, 0, 0, 297,0, '', '', '', false, 300, '', false, false, 0);

        $htmlserial = '<p style="background-color:#cbc5c5;padding:10px;font-size:14px;"> S.NO: '.$certificateinfo['certificate_number'].' &nbsp;<br></p>';

        $pdf->SetFont('helvetica', 'B', 18);
        $pdf->SetXY(10, 5);
        $pdf->writeHTML($htmlserial, true, false, false, false, '');

        //$pdf->SetAutoPageBreak(TRUE, 10);
        $pdf->SetMargins(50, 70, 50, true);

        $html = '<p style="font-family:helvetica;font-weight:bold;font-size:36px;text-align:center;color:#4652e1;"><br><br><br><br style="line-height:20px;">'.strtoupper($certificate_data->title).'<br style="line-height:25px;"></p>';

        $pdf->writeHTML($html, true, false, true, false, '');
        //$pdf->SetMargins(0, 0, 0, true);

        $pdf->SetMargins(70, 70, 50, true);

         $htmltext = '<p style="font-size:22px;text-align:center;margin-left:20px;font-weight:bold;text-transform:uppercase;">'.trim($certificate_data->context_text).'</p>';

        $pdf->writeHTML($htmltext, true, false, true, false, '');

        $pdf->SetMargins(70, 50, 50, true);

        $htmlname = '<p style="font-size:26px;text-align:center;margin-left:20px;width:100px;text-decoration:underline;text-decoration-style: dashed;font-family:cinzeldecorativeb;"><br style="line-height:25px;"> '.$user_data->first_name.' '.$user_data->last_name.' </p>';

        $pdf->writeHTML($htmlname, true, false, true, false, '');

        $pdf->SetMargins(50, 0, 0, true);

        $htmlname = '<p style="text-align:center;"> <br style="line-height:15px;font-family: playball;"> <span style="font-size:22px;font-family: playball;">Student Reg No:</span> <span style="text-decoration:underline;font-family:cinzeldecorativeb;font-size:26px;"> '.$user_data->roll_number.' </span> </p>';

        $pdf->writeHTML($htmlname, true, false, true, false, '');

        $pdf->SetMargins(65, 60, 0, true);

        if($user_data->gender=='Male'){
            $gender = 'He';
        }else if($user_data->gender=='Female'){
            $gender = 'She';
        }else{
            $gender = '---';
        }

        $htmlcertity = '<p style="text-align:left;font-size:22px;font-family: playball;"><br><br> '.$gender.' has attended the following online class with Batch No <span style="text-decoration:underline;font-family:cinzeldecorativeb;"> '.$batchdata['batch_name'].' </span> and Completed  <br>
        &nbsp; successfully on <span style="text-decoration:underline;font-family:cinzeldecorativeb;"> '.date('d/m/Y',strtotime($examinfo['exam_date'])).' </span> '.$gender.' is well and for the above class. </p>';

        $pdf->writeHTML($htmlcertity, true, false, true, false, '');

        $pdf->SetMargins(75, 60, 0, true);

        $htmlcertitificate = '<p style="text-align:left;font-size:18px;font-family: californianfb-reg;font-style:italic;"> &nbsp;<br style="line-height:10px;> </p>';

        $pdf->writeHTML($htmlcertitificate, true, false, true, false, '');

        //$pdf->Text(110,96, '_ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _');
        //$pdf->Text(176,108, '_ _ _ _ _ _ _ _ _');


        //$style = array('width' => 0.2, 'dash' => '2,2,2,2', 'phase' => 0);

        // Line
        //$pdf->Text(5, 4, 'Line examples');
        //$pdf->Line(70, 70, 100, 70, $style);
        
        $courseurl = base_url().'uploads/certificates/'.$certificate_data->custom_logo;
        $qrcodeurl = base_url().'uploads/certificates/'.$certificate_data->qr_code;

        $pdf->SetMargins(25, 0, 0, true);

        $htmlbottom = '<table border="0" cellspacing="2" cellpadding="2">
        <thead>
        <tr>
        <td style="width:5%;">
        &nbsp;
        </td>
        <td style="width:20%;margin-right:5px;margin-bottom:0;">
        <img src="'.$courseurl.'" alt="" style="" height="150" border="0" />
        </td>
        <td>
        &nbsp;
        </td>
        </tr>
        </thead>
        </table>';
       
        $pdf->writeHTML($htmlbottom, true, false, true, false, '');
        
        //$pdf->Output('certificate_'.$certificateid.'.pdf', 'D');
        
        //Close and output PDF document
        $pdf->Output($_SERVER['DOCUMENT_ROOT'] . '/uploads/certificates/certificate'.$certificateid.'_'.$userid.'.pdf','F');

        $response['status'] = 'success';
        $response['pdf_url'] = base_url().'uploads/certificates/certificate'.$certificateid.'_'.$userid.'.pdf';
        return $this->set_response($response, REST_Controller::HTTP_OK);
?>
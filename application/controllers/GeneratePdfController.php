<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GeneratePdfController extends CI_Controller {
    
    
    public function __construct()
	{
		parent::__construct();
		$this->load->library('Pdf');
	}

    function index()
    {
        // $this->load->library('pdf');
        // $html = $this->load->view('pdf_view', [], true);
        // //$this->pdf->createPDF($html, 'mypdf', false);
        // $this->pdf->loadHtml($html);
        // $this->pdf->render();
        // $this->pdf->stream("123.pdf",array("Attachment"=>0));
        $id = 2; 
        $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
        $this->load->view('print_view',$data);
    }
    
    public function print_member()
	{
	    $id = 2; 
        $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
// 	$html = $this->load->view('print_view',$data,true);
 		$this->load->library('pdf');
        $html = $this->load->view('pdf_data', true);
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->pdf->stream("123.pdf",array("Attachment"=>0));
	}
	
	public function pdf_align()
	{
        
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

        $htmlserial = '<p style="background-color:#cbc5c5;padding:10px;font-size:14px;"> S.NO: 1234 &nbsp;<br></p>';

        $pdf->SetFont('helvetica', 'B', 18);
        $pdf->SetXY(10, 5);
        $pdf->writeHTML($htmlserial, true, false, false, false, '');

        //$pdf->SetAutoPageBreak(TRUE, 10);
        $pdf->SetMargins(50, 70, 50, true);

        $html = '<p style="font-family:helvetica;font-weight:bold;font-size:36px;text-align:center;color:#4652e1;"><br><br><br><br style="line-height:20px;">கன்னட மற்றும் தெலுங்கு தேவாங்கர் மேட்ரிமோனி</b></<br style="line-height:25px;"></p>';

        $pdf->writeHTML($html, true, false, true, false, '');
        //$pdf->SetMargins(0, 0, 0, true);

        $pdf->SetMargins(70, 70, 50, true);

         $htmltext = '<p style="font-size:22px;text-align:center;margin-left:20px;font-weight:bold;text-transform:uppercase;">ABCCCC</p>';

        $pdf->writeHTML($htmltext, true, false, true, false, '');

        $pdf->SetMargins(70, 50, 50, true);

        $htmlname = '<p style="font-size:26px;text-align:center;margin-left:20px;width:100px;text-decoration:underline;text-decoration-style: dashed;font-family:cinzeldecorativeb;"><br style="line-height:25px;"> Rameshkumar</p>';

        $pdf->writeHTML($htmlname, true, false, true, false, '');

        $pdf->SetMargins(50, 0, 0, true);

        $htmlname = '<p style="text-align:center;"> <br style="line-height:15px;font-family: playball;"> <span style="font-size:22px;font-family: playball;">Student Reg No:</span> <span style="text-decoration:underline;font-family:cinzeldecorativeb;font-size:26px;">123456</span> </p>';

        $pdf->writeHTML($htmlname, true, false, true, false, '');

        $pdf->SetMargins(65, 60, 0, true);

       

        $htmlcertity = '<div class="align-pdf" style="width: 950px;margin: 0 auto;border: 1px solid #ccc;">
    <div style="text-align:left;width: 17%;margin-right:20px;display: inline-block;">
        <img src="http://srisubamangalyammatrimony.com/assets/images/logo/logo.png" style="width:100%;">
    </div>
    <div style="text-align:left;width: 78%;display: inline-block;">
        <div class="heading">
          <h3 lang="ta" style="margin-bottom: 0px;margin-top: 0px;"><b>https://srisubamangalyammatrimony.com/ஸ்ரீ சுபமாங்கல்யம் தேவாங்கர்  மேட்ரிமோனி</b></h3>
          <h4 style="margin-bottom: 0px;margin-top: 0px;"><b>கன்னட மற்றும் தெலுங்கு தேவாங்கர் மேட்ரிமோனி</b></h4>
          <h5 style="margin-bottom: 0px;margin-top: 0px;"><b>1F, ஜெகதீசன் காடு,  (பிரபாத் சிக்னல் - பேங்க் ஆப் மகாராஷ்டிரா அருகில்), குகை, சேலம் - 636006. </b></h5>
          <p style="margin-bottom: 0px;margin-top: 0px;"><b> Ph: 95979 51551, 95972 32374, 04274 051141.</b></p>
        </div>
      </div>
      
      <h2>Hi</h2>
      
</div>';
        $htmlcertity = utf8_encode($htmlcertity);


 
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
        
        $courseurl = base_url().'uploads/print/abccc';
        $qrcodeurl = base_url().'uploads/print/sffdf';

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
        $pdf->Output($_SERVER['DOCUMENT_ROOT'] . '/uploads/print/certificate_123.pdf','F');

        $response['status'] = 'success';
       $response['pdf_url'] = base_url().'uploads/print/certificate_123.pdf';
    //    return $this->set_response($response, REST_Controller::HTTP_OK);
    return $response;
        
	}
	
	public function print()
	{
	    $this->load->library('Excel');
	    $mpdf = new \Mpdf\Mpdf();
	    $id = 2; 
        $data['result'] = $this->db->where('id',$id)->get('free_user')->result_array();
	    $html = $this->load->view('print_view',$data,true);
	    $mpdffilepath = time()."print.pdf";
	    $mpdf->WriteHTML($html);
	    $mpdf->Output('./uploads/print/'.$mpdffilepath,"F");
	    $mpdf->Output();
	    
	    echo 'Success';
	}
}
?>
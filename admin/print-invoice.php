<?php 
    include 'action.php';
    //$invoice = new Invoice();

        if(isset($_GET["invoice_id"])){
            $_SESSION['invoiceId'] = $_GET["invoice_id"];
        }
 
        $where = array("invoice_id" => $_SESSION['invoiceId']);
        $row = $obj->get_invoice_record("service_order",$where);

    $invoiceDate = date("d/M/Y, H:i:s", strtotime($row["service_date"]));

    $output = ' ';
        $output .='
        <table width="100%"  cellpadding="25" cellspacing="0">
            <tr>
                <td colspan="2">
                    <table width="100%" cellpadding="5">
                        <tr>
                            <td width="55%">';
                                    $query = " select * from  image where id = 1";
                                    $result = mysqli_query($obj->conn,$query);
                                    while ($data = mysqli_fetch_assoc($result)) {
                                        $output .='<img src="./image/'. $data['filename'].'" class="img-fluid" style="width:150px; height:60px;" alt="User Image">';
                                    }
                        
                    $output .=' 
                            </td>
                            <td width="20%" align="right" style="font-size:40px"><b>Invoice</b></td>
                            <hr width="100%">
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <table width="100%" cellpadding="5" cellspacing="0">
            <tr>
                <td colspan="2">
                   <table width="100%" cellpadding="5">
                        <tr>
                            <td width="55%">
                                To, <br />
                                Name: '.$row["service_receiver_name"].'. <br />
                            </td>
                            <td width="20%">
                                Invoice No: '.$row["invoice_id"].' <br/>
                                Invoice Date: '.$invoiceDate.' <br />
                            </td>
                        </tr>
                   </table>
                   <br />
                   <table width="100%" border="1" cellpadding="5" cellspacing="0">
                        <tr>
                            <th align="left">Sr No.</th>
                            <th align="left">Service Name</th>
                            <th align="left">Price</th>
                            <th align="left">Quantity</th>
                            <th align="left">Amount</th>
                            <th align="left">Discount</th>
                            <th align="left">Tax</th>
                            <th align="left">Net Amt.</th>
                        </tr>';

                            $count = 0;
                        	$myrow = $obj->fetch_serviceItem_record("invoice_service_item");
						    foreach ($myrow as $row) 
							{
                                $count++;
                                $output .='
                        <tr>
                            <td align="left"> '.$count.' </td> 
                            <td align="left"> '.$row["service_name"].' </td> 
                            <td align="left"> '.$row["service_price"].' </td>
                            <td align="left"> '.$row["service_quantity"].' </td> 
                            <td align="left"> '.$row["service_final_amount"].' </td>';
                            $where = array("ServiceName" => $row["service_name"]);
                            $invoiceServiceTypes = $obj->get_invoice_record("pricing_list",$where);
                            //echo $invoiceServiceTypes["DiscountType"];
                         $output .='   
                            <td align="left"> '.$row["service_discount"].'  '.$invoiceServiceTypes["DiscountType"].' </td> 
                            <td align="left"> '.$row["service_tax"].'  '.$invoiceServiceTypes["TaxType"].' </td> 
                            <td align="left"> '.$row["service_final_amount"].' </td>  
                        </tr>';
                        }
                        $where = array("invoice_id" => $_SESSION['invoiceId']);
                        $row = $obj->get_invoice_record("service_order",$where);
                        $output .='
                        <tr>
                            <td align="right" colspan="7"><b>Sub Total</b></td>
	                        <td align="left"><b> '.$row["service_total_before_tax"].' </b></td>
                        </tr>
                        <tr>
                            <td align="right" colspan="7">Discount Amount</td>
	                        <td align="left"> '.$row["service_total_discount"].' </td>
                        </tr>
                        <tr>
                            <td align="right" colspan="7">Tax Amount</td>
	                        <td align="left"> '.$row["service_total_tax"].' </td>
                        </tr>
                        <tr>
                            <td align="right" colspan="7">Total</td>
	                        <td align="left"> '.$row["service_total_after_tax"].' </td>
                        </tr>';
                         $where = array("add_payment_invoice_id" => $_SESSION['invoiceId'].'_0');
                        $invoice1stPayment = $obj->get_invoice_record("invoice_payment",$where);
                        $where = array("add_payment_invoice_id" => $_SESSION['invoiceId'].'_1');
                        $invoice2ndPayment = $obj->get_invoice_record("invoice_payment",$where);
                        $where = array("add_payment_invoice_id" => $_SESSION['invoiceId'].'_2');
                        $invoice3rdPayment = $obj->get_invoice_record("invoice_payment",$where);
                       $output .=' <tr>
                            <td align="right" colspan="6">1st Amount at Date</td>
                            <td align="left"> '.$invoice1stPayment["invoice_created_date"].' </td>
	                        <td align="left"> '.$invoice1stPayment["invoice_amount_paid"].' </td>
                        </tr>';
                        if($invoice2ndPayment != ''){
                            $output .=' <tr>
                                <td align="right" colspan="6">2nd Amount at Date</td>
                                <td align="left"> '.$invoice2ndPayment["invoice_created_date"].' </td>
                                <td align="left"> '.$invoice2ndPayment["invoice_amount_paid"].' </td>
                            </tr>';
                        }
                        if($invoice3rdPayment != ''){
                            $output .=' <tr>
                                <td align="right" colspan="6">3rd Amount at Date</td>
                                <td align="left"> '.$invoice3rdPayment["invoice_created_date"].' </td>
                                <td align="left"> '.$invoice3rdPayment["invoice_amount_paid"].' </td>
                            </tr>';
                        }
                        $output .='<tr>
                            <td align="right" colspan="7"><b>Amount Due</b></td>
	                        <td align="left"><b> '.$row["service_total_amount_due"].' </b></td>
                        </tr>';
                    $output .='    
                   </table>
                   <table  width="100%" cellpadding="0">
                        <tr>
                            <td>';
                                $output .='';
                                $query = " select * from  image where id = 1";
                                $result = mysqli_query($obj->conn,$query);
                                while ($data = mysqli_fetch_assoc($result)) {
                                    $output .='
                                    <div style="bottom:0; position:fixed; height:38px;">
                                        <hr >
                                        <img src="./image/'. $data['filename'].'" class="img-fluid" style="width:710px; height:85px;" alt="User Image">
                                    </div>';
                                }
                $output .='</td>
                        </tr>
                   </table>
                </td>
            </tr>
        </table>';


        // create pdf of invoice	
        $invoiceFileName = 'Invoice-'.$_SESSION['invoiceId'].'.pdf';
        require_once 'dompdf/src/Autoloader.php';
        Dompdf\Autoloader::register();
        use Dompdf\Dompdf;
        $dompdf = new Dompdf();
        $dompdf->loadHtml(html_entity_decode($output));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($invoiceFileName, array("Attachment" => false));

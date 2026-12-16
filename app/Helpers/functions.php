<?php

// function dDate($date=NULL, $format='d M Y', $default='N/A'){

// 	if(empty($format)) $format='d M Y';

// 	if(empty($date)) return $default;
// 	return date($format, strtotime($date));

// }

function fDate($date, $format='d-m-Y'){
	if(empty($date)) return '';
	return \Carbon\Carbon::parse($date)->format($format);
}


function cn($object, $string, $if_false="N/A"){

    $properties=explode('.', $string);

    foreach($properties as $property){

        if(empty($object->$property)) return $if_false;
        else{
            $object=$object->$property;
        }

    }

    if(empty($object)) return $if_false;
    return $object;

}


function active($url, $active_class="active"){

	$current_url=url()->current();

	if(is_string($url) && $current_url==$url){

		return $active_class;

	}elseif(is_array($url) && in_array($current_url, $url)){

		return $active_class;

	}

}

if(!function_exists('invoice_no_generate')){

    function invoice_no_generate(){
        $year = date('Y');
        $prefix = 'WS' . $year;

        // Get the last invoice number from the database
        $lastInvoice = \DB::table('payments') // Change 'invoices' to your actual table
            ->where('invoice_no', 'like', $prefix . '%')
            ->orderBy('invoice_no', 'desc')
            ->value('invoice_no');

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $invoiceNo = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        return $invoiceNo;

    }
}

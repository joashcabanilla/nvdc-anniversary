<?php
    error_reporting(0);
    require_once(app_path('Includes/excel/spreadsheet/Writer.php'));
    
    function convertEncoding($string) {
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $string);
    }
    
    $xls = new Spreadsheet_Excel_Writer();
    $header = $xls->addFormat(array('Size' => 11));
    $header->setLocked();
    $header->setFontFamily('Arial');
    $header->setAlign("center");
    $header->setAlign("vcenter");
    $header->setBold();
    $header->setBorder(1);
    $header->setFgColor('yellow');

    $headerB = $xls->addFormat(array('Size' => 11));
    $headerB->setLocked();
    $headerB->setFontFamily('Arial');
    $headerB->setAlign("left");
    $headerB->setAlign("vcenter");
    $headerB->setBold();
    $headerB->setBorder(1);

    $headerTotal = $xls->addFormat(array('Size' => 11));
    $headerTotal->setLocked();
    $headerTotal->setFontFamily('Arial');
    $headerTotal->setAlign("center");
    $headerTotal->setAlign("vcenter");
    $headerTotal->setBold();
    $headerTotal->setBorder(1);
    $headerTotal->setColor("red");

    $normal = $xls->addFormat(array('Size' => 10));
    $normal->setFontFamily('Arial');
    $normal->setAlign("left");
    $normal->setAlign("vcenter");
    $normal->setTextWrap();
    $normal->setLocked();
    $normal->setBorder(1);
    
    $normalC = $xls->addFormat(array('Size' => 10));
    $normalC->setFontFamily('Arial');
    $normalC->setAlign("center");
    $normalC->setAlign("vcenter");
    $normalC->setTextWrap();
    $normalC->setLocked();
    $normalC->setBorder(1);

    $sheet = $xls->addWorksheet($title);

    $fields = array(
        array('MemId',15),
        array('PbNo',15),
        array('Name',20),
        array('Branch',20),
        array('Registered By',20),
        array('Date and Time',20)
    );

    $c = $r = 0;
    foreach($fields as $fieldinfo):
        list($caption,$colwidth) = $fieldinfo;
        $sheet->setColumn($c,$c,$colwidth);
        $sheet->setRow($r,20);
        $sheet->write($r,$c,$caption,$header);$c++;
    endforeach;
    $r++;
    
    foreach($registeredList as $member){
        $c = 0;
        $sheet->writeString($r,$c,$member["memid"],$normalC);$c++;
        $sheet->writeString($r,$c,$member["pbno"],$normalC);$c++;
        $sheet->writeString($r,$c,convertEncoding($member["name"]),$normal);$c++;
        $sheet->writeString($r,$c,$member["branch"],$normalC);$c++;
        $sheet->writeString($r,$c,$member["updated_by"],$normalC);$c++;
        $sheet->writeString($r,$c,$member["received_at"],$normalC);$c++;
        $r++;
    }

    $sheet1 = $xls->addWorksheet("Summary");
    $c = $r = 0;
    
    $sheet1->setRow($r,20);
    $sheet1->setColumn($c,$c,25);
    $sheet1->write($r,$c,"BRANCH",$header);
    $c++;
    $sheet1->setColumn($c,$c,25);
    $sheet1->write($r,$c,"TOTAL PER BRANCH",$header);
    $r++;
    $totalDay = 0;
    foreach($summaryList as $branch => $total){
        $c = 0;
        $sheet1->write($r,$c,$branch,$headerB);
        $sheet1->setRow($r,20);
        $c++;
        $sheet1->write($r,$c,number_format($total,0,".",","),$headerTotal); 
        $r++;
        $totalDay += $total;
    }

    $c = 0;
    $sheet1->write($r,$c,"TOTAL",$header);
    $sheet1->setRow($r,20);
    $c++;
    $sheet1->write($r,$c,number_format($totalDay,0,".",","),$header);

    $xls->send($title.".xls");
    $xls->close();
    die;
?>
    
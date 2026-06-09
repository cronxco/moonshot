<?php
header("Content-Type: text/Calendar");
header("Content-Disposition: inline; filename=danandwill.ics");
echo "BEGIN:VCALENDAR\n";
echo "VERSION:2.0\n";
echo "PRODID:-//Dan and Will//NONSGML Dan and Will//EN\n";
echo "METHOD:REQUEST\n"; // requied by Outlook
echo "BEGIN:VEVENT\n";
echo "UID:".date('Ymd').'T'.date('His')."-".rand()."-danandwill.com\n"; // required by Outlok
echo "DTSTAMP:".date('Ymd').'T'.date('His')."\n"; // required by Outlook
echo "DTSTART:20190622T140000Z\n"; 
echo "DTEND:20190622T223000Z\n"; 
echo "SUMMARY:Dan and Will's Wedding\n";
echo "DESCRIPTION:More details to follow: http://www.danandwill.com\n";
echo "LOCATION:Eltham Palace, Court Yard, London SE9 5QE\n";
echo "END:VEVENT\n";
echo "END:VCALENDAR\n";
?>
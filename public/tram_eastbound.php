<?php
	
	# Get tram status
	
	$tram_status = file_get_contents("https://api.tfl.gov.uk/line/tram/status");
	
	$status_array = json_decode($tram_status);
	
	$status = $status_array[0]->lineStatuses[0]->statusSeverityDescription;

	# Now get tram running data
	
	$inbound_json = file_get_contents("https://api.tfl.gov.uk/Line/tram/Arrivals/940GZZCRWAN?direction=inbound&app_id=b653ee4b&app_key=572295c8c6fa66a9b53bff313481dd31");	
	
	$inbound = json_decode($inbound_json);
	
	// Asc sort
	usort($inbound,function($first,$second){
	    return $first->timeToStation > $second->timeToStation;
	});
	
	$inbound_trams = array();
	
	foreach ($inbound as $inbound_tram) {
		
		$object = new stdClass();
		$object->destinationName = $inbound_tram->destinationName;
		$object->timeToStationSec = $inbound_tram->timeToStation;
		$object->timeToStationMin = round($inbound_tram->timeToStation/60, 0, PHP_ROUND_HALF_UP);
		$object->vehicleId = $inbound_tram->vehicleId;

		$inbound_trams[] = $object;

	}
	
	$trams_output = array(
		"status" => $status,
		"trams" => $inbound_trams
	);
	
	
	$encoded_inbound = json_encode($trams_output);
	
	print_r($encoded_inbound);
	
?>
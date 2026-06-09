<?php
	
	# Get tram status
	
	$tram_status = file_get_contents("https://api.tfl.gov.uk/line/tram/status");
	
	$status_array = json_decode($tram_status);
	
	$status = $status_array[0]->lineStatuses[0]->statusSeverityDescription;

	# Now get tram running data
	
	$outbound_json = file_get_contents("https://api.tfl.gov.uk/Line/tram/Arrivals/940GZZCRWAN?direction=outbound&app_id=b653ee4b&app_key=572295c8c6fa66a9b53bff313481dd31");	
	
	$outbound = json_decode($outbound_json);
	
	// Asc sort
	usort($outbound,function($first,$second){
	    return $first->timeToStation > $second->timeToStation;
	});
	
	$outbound_trams = array();
	
	foreach ($outbound as $outbound_tram) {
		
		$object = new stdClass();
		$object->destinationName = $outbound_tram->destinationName;
		$object->timeToStationSec = $outbound_tram->timeToStation;
		$object->timeToStationMin = round($outbound_tram->timeToStation/60, 0, PHP_ROUND_HALF_UP);
		$object->vehicleId = $outbound_tram->vehicleId;

		$outbound_trams[] = $object;

	}
	
	$trams_output = array(
		"status" => $status,
		"trams" => $outbound_trams
	);
	
	
	$encoded_outbound = json_encode($trams_output);
	
	print_r($encoded_outbound);
	
?>
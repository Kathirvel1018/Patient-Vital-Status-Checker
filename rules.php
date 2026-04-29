<?php

function checkTemperature($vitalData) {
    if ($vitalData['value'] > 98.6) {
        $vitalData['status'] = 'HIGH';
        $vitalData['message'] = 'Fever detected';
    } else {
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Temperature normal';
    }
    return $vitalData;
}

function checkPulse($vitalData) {
    if ($vitalData['value'] > 100) {
        $vitalData['status'] = 'HIGH';
        $vitalData['message'] = 'Pulse rate high';
    } else {
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Pulse rate normal';
    }
    return $vitalData;
}

function checkBloodPressure($vitalData) {

    $bp = explode('/', $vitalData['value']);
    
    if ($bp[0] > 120 || $bp[1] > 80) {
        $vitalData['status'] = 'HIGH';
        $vitalData['message'] = 'Blood pressure high';
    } else {
        $vitalData['status'] = 'NORMAL';
        $vitalData['message'] = 'Blood pressure normal';
    }
    return $vitalData;
}

?>
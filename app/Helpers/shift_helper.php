<?php

if (!function_exists('checkShiftKasir')) {
    function checkShiftKasir($shift)
    {
        // Set timezone ke Bali (WITA)
        date_default_timezone_set('Asia/Makassar');
        
        $currentHour = date('H');
        $currentTime = date('H:i:s');
        $currentDate = date('d-m-Y');
        
        log_message('debug', "Shift validation - Date: $currentDate, Time: $currentTime, Hour: $currentHour, Shift: $shift");
        
        if ($shift == '1') {
            // Shift 1: 07.00 - 15.00
            $result = ($currentHour >= 7 && $currentHour < 15);
            log_message('debug', "Shift 1 ($shift) result: " . ($result ? 'ACTIVE' : 'INACTIVE'));
            return $result;
        } elseif ($shift == '2') {
            // Shift 2: 15.00 - 23.00
            $result = ($currentHour >= 15 && $currentHour < 23);
            log_message('debug', "Shift 2 ($shift) result: " . ($result ? 'ACTIVE' : 'INACTIVE'));
            return $result;
        }
        
        log_message('debug', "Invalid shift provided: $shift");
        return false;
    }
}

if (!function_exists('getCurrentBaliTime')) {
    function getCurrentBaliTime()
    {
        date_default_timezone_set('Asia/Makassar');
        return [
            'time' => date('H:i:s'),
            'date' => date('d-m-Y'),
            'datetime' => date('d-m-Y H:i:s'),
            'timezone' => 'WITA (Asia/Makassar)',
            'timestamp' => time()
        ];
    }
}

if (!function_exists('getShiftInfo')) {
    function getShiftInfo($shift)
    {
        date_default_timezone_set('Asia/Makassar');
        $currentTime = date('H:i');
        
        if ($shift == '1') {
            $isActive = checkShiftKasir($shift);
            return [
                'name' => 'Shift 1',
                'hours' => '07:00 - 15:00',
                'status' => $isActive ? 'active' : 'inactive',
                'current_time' => $currentTime,
                'message' => $isActive ? '🟢 Shift sedang berjalan' : '🔴 Shift telah berakhir'
            ];
        } elseif ($shift == '2') {
            $isActive = checkShiftKasir($shift);
            return [
                'name' => 'Shift 2',
                'hours' => '15:00 - 23:00',
                'status' => $isActive ? 'active' : 'inactive',
                'current_time' => $currentTime,
                'message' => $isActive ? '🟢 Shift sedang berjalan' : '🔴 Shift telah berakhir'
            ];
        }
        
        return null;
    }
}
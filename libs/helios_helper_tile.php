<?php

declare(strict_types=1);

/*
 * @package       Helios
 * @version       2.1.0-beta.2
 * @file          helios_helper_tile.php (This file is part of IP-Symcon module "Helios")
 * @author        Christoph Bach <info@bayaro.net>
 * @link          https://www.bayaro.net
 * @copyright     2019 Christoph Bach
 * @license       https://www.gnu.org/licenses/gpl-3.0.txt GNU General Public License v3.0 only
 *
 * This file is part of IP-Symcon module "Helios".
 *
 * This module is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published
 * by the Free Software Foundation, version 3.
 *
 * This module is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this module. If not, see <http://www.gnu.org/licenses/>.
 */

// Own tile for the tile visualization (HTML-SDK). The tile only shows values of existing variables
// and never queries the device itself
trait HeliosHelperTile
{
    /**
     * GetVisualizationTile (internal SDK function, returns the HTML of the own tile)
     *
     * @return string
     */
    public function GetVisualizationTile(): string
    {
        $template = @file_get_contents(__DIR__ . '/../Helios/module.html');
        if (is_string($template) === false) {
            $this->SendDebug(__FUNCTION__, $this->Translate('ERROR') . ' // 0x0051 // ' . $this->Translate('The HTML template of the tile could not be loaded'), 0);
            return '';
        }

        // A newly opened tile receives the complete state here, the next update must not be skipped
        $this->SetBuffer('TileStateHash', '');
        // The history of the temperatures is read again from the archive when a tile is opened
        $this->SetBuffer('TileChartHour', '');

        $initialState = json_encode($this->Tile_State_Build(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($initialState === false) {
            $initialState = '{}';
        }

        // The device image is only sent when the tile is opened, not with every update
        $image = json_encode($this->Tile_Image_Get(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        if ($image === false) {
            $image = 'null';
        }

        return str_replace(array('__HELIOS_INITIAL_STATE__', '__HELIOS_IMAGE__'), array($initialState, $image), $template);
    }


    /**
     * Tile_VisualizationType_Set (enables the own tile with full screen view or disables it, depending on the configuration)
     *
     * @return void
     */
    private function Tile_VisualizationType_Set(): void
    {
        if ($this->ReadPropertyBoolean('tile_custom') === true) {
            $this->SetVisualizationType(2);
        } else {
            $this->SetVisualizationType(0);
        }
    }


    /**
     * Tile_Update (sends the current state to open tiles, but only if it has changed)
     *
     * @return void
     */
    private function Tile_Update(): void
    {
        if ($this->ReadPropertyBoolean('tile_custom') === false) {
            return;
        }

        $state = json_encode($this->Tile_State_Build());
        if ($state === false) {
            $this->SendDebug(__FUNCTION__, $this->Translate('ERROR') . ' // 0x0052 // ' . $this->Translate('The state of the tile could not be created'), 0);
            return;
        }

        $stateHash = hash('sha256', $state);
        if ($this->GetBuffer('TileStateHash') === $stateHash) {
            return;
        }

        if ($this->UpdateVisualizationValue($state) === true) {
            $this->SetBuffer('TileStateHash', $stateHash);
        }
    }


    /**
     * Tile_State_Build (collects the values shown in the tile from the instance and its variables;
     * values of variables that do not exist are null and are hidden in the tile)
     *
     * @return array
     */
    private function Tile_State_Build(): array
    {
        $statusCode = IPS_GetInstance($this->InstanceID)['InstanceStatus'];

        $name = trim($this->ReadPropertyString('tile_name'));
        if ($name === '') {
            $name = IPS_GetName($this->InstanceID);
        }

        $stateAR = array();
        $stateAR['showName'] = $this->ReadPropertyBoolean('tile_show_name');
        $stateAR['name'] = $name;
        $stateAR['statusOK'] = ($statusCode === 102);
        $stateAR['statusText'] = $this->Tile_StatusText_Get($statusCode);

        $stateAR['operatingModeCaption'] = $this->Translate('Operating mode');
        $stateAR['operatingMode'] = $this->Tile_VariableFormatted_Get('OperatingMode');
        $stateAR['operatingModeValue'] = $this->Tile_VariableInteger_Get('OperatingMode');
        $stateAR['operatingModeAutoCaption'] = $this->Translate('Auto');
        $stateAR['operatingModeManualCaption'] = $this->Translate('Manual');
        $stateAR['fanLevelCaption'] = $this->Translate('Fan level');
        $stateAR['fanLevelValue'] = $this->Tile_VariableInteger_Get('FanLevel');
        $stateAR['fanLevelPercent'] = $this->Tile_VariableFormatted_Get('FanLevelPercent');
        $stateAR['fanLevels'] = $this->Tile_FanLevels_Get();

        // Short programs are started with the presets, like the variable "Operating mode" (values 2-4)
        $stateAR['programsCaption'] = $this->Translate('Short programs');
        $stateAR['programs'] = array(
            array('value' => 2, 'caption' => $this->Translate('Party mode')),
            array('value' => 3, 'caption' => $this->Translate('Whisper mode')),
            array('value' => 4, 'caption' => $this->Translate('Vacation mode'))
        );
        $stateAR['remainingTimeCaption'] = $this->Translate('Remaining time');
        $stateAR['remainingTime'] = $this->Tile_VariableFormatted_Get('OperatingModeRemainingTime');

        // Week program of the device (0-4, 5 = off) with the names of the profile, which include the own names of the
        // configuration; selecting a program 0-4 deactivates the weekly plan of the instance (see WeekProgram_Set)
        $stateAR['weekProgramCaption'] = $this->Translate('Week program');
        $stateAR['weekProgram'] = $this->Tile_VariableInteger_Get('WeekProgram');
        $weekProgramsAR = array();
        if (IPS_VariableProfileExists('HELIOS.WeekProgram') === true) {
            foreach (IPS_GetVariableProfile('HELIOS.WeekProgram')['Associations'] as $association) {
                $weekProgramsAR[] = array('value' => (int)$association['Value'], 'caption' => (string)$association['Name']);
            }
        }
        $stateAR['weekPrograms'] = $weekProgramsAR;
        $weeklyPlanID = @$this->GetIDForIdent('WeeklyPlan');
        $stateAR['weeklyPlanActive'] = (is_int($weeklyPlanID) && ($weeklyPlanID > 0) && (IPS_EventExists($weeklyPlanID) === true)
            && (IPS_GetEvent($weeklyPlanID)['EventActive'] === true));
        $stateAR['weeklyPlanHint'] = $this->Translate('The weekly plan in IP-Symcon is active. Selecting a week program 0-4 deactivates it.');

        // Presets of party and whisper mode (existing preset variables); the limits are the same as checked
        // by OperatingMode_Party_SetWithPresets/OperatingMode_Whisper_SetWithPresets
        $stateAR['durationCaption'] = $this->Translate('Duration');
        $stateAR['minutesCaption'] = $this->Translate('minutes');
        $stateAR['durationMin'] = 5;
        $stateAR['durationMax'] = 180;
        $presetsAR = array();
        foreach (array('Party' => 'Party mode', 'Whisper' => 'Whisper mode') as $program => $caption) {
            $durationIdent = 'OperatingModePreset' . $program . 'Duration';
            $fanLevelIdent = 'OperatingModePreset' . $program . 'FanLevel';
            if (($this->Tile_VariableID_Get($durationIdent) === 0) || ($this->Tile_VariableID_Get($fanLevelIdent) === 0)) {
                continue;
            }
            $presetsAR[] = array(
                'caption'       => $this->Translate($caption),
                'durationIdent' => $durationIdent,
                'duration'      => $this->Tile_VariableInteger_Get($durationIdent),
                'fanLevelIdent' => $fanLevelIdent,
                'fanLevel'      => $this->Tile_VariableInteger_Get($fanLevelIdent)
            );
        }
        $stateAR['presets'] = $presetsAR;

        // Presets of vacation mode; the dates are exchanged as Y-m-d (see Tile_RequestAction), the limits are the same
        // as checked by OperatingMode_Vacation_SetWithPresets
        $stateAR['vacation'] = null;
        $vacationIdentsAR = array('Program', 'FanLevel', 'DateStart', 'DateEnd', 'IntervalTime', 'ActivationPeriod');
        $vacationComplete = true;
        foreach ($vacationIdentsAR as $vacationIdent) {
            if ($this->Tile_VariableID_Get('OperatingModePresetVacation' . $vacationIdent) === 0) {
                $vacationComplete = false;
            }
        }
        if ($vacationComplete === true) {
            $stateAR['vacation'] = array(
                'caption'                => $this->Translate('Vacation mode'),
                'programCaption'         => $this->Translate('Program'),
                'programs'               => array(
                    array('value' => 0, 'caption' => $this->Translate('Interval')),
                    array('value' => 1, 'caption' => $this->Translate('Constant'))
                ),
                'program'                => $this->Tile_VariableInteger_Get('OperatingModePresetVacationProgram'),
                'fanLevel'               => $this->Tile_VariableInteger_Get('OperatingModePresetVacationFanLevel'),
                'dateStartCaption'       => $this->Translate('Date begin'),
                'dateStart'              => date('Y-m-d', (int)$this->Tile_VariableInteger_Get('OperatingModePresetVacationDateStart')),
                'dateEndCaption'         => $this->Translate('Date end'),
                'dateEnd'                => date('Y-m-d', (int)$this->Tile_VariableInteger_Get('OperatingModePresetVacationDateEnd')),
                'intervalTimeCaption'    => $this->Translate('Interval time'),
                'intervalTime'           => $this->Tile_VariableInteger_Get('OperatingModePresetVacationIntervalTime'),
                'hoursCaption'           => $this->Translate('hours'),
                'activationPeriodCaption' => $this->Translate('On time'),
                'activationPeriod'       => $this->Tile_VariableInteger_Get('OperatingModePresetVacationActivationPeriod')
            );
        }

        $stateAR['fanSpeedsCaption'] = $this->Translate('Fan speeds');
        $fanSpeedsAR = array();
        foreach (array('FanSpeedSupplyAir' => 'Supply air fan', 'FanSpeedExtractAir' => 'Extract fan') as $fanIdent => $fanCaption) {
            $fanSpeed = $this->Tile_VariableFormatted_Get($fanIdent);
            if ($fanSpeed !== null) {
                $fanSpeedsAR[] = array('caption' => $this->Translate($fanCaption), 'value' => $fanSpeed);
            }
        }
        $stateAR['fanSpeeds'] = $fanSpeedsAR;

        $stateAR['temperaturesCaption'] = $this->Translate('Temperatures');
        $stateAR['temperatures'] = array(
            'outdoor' => array('caption' => $this->Translate('Outdoor air'), 'value' => $this->Tile_VariableFormatted_Get('TemperatureOutdoorAir')),
            'supply'  => array('caption' => $this->Translate('Supply air'), 'value' => $this->Tile_VariableFormatted_Get('TemperatureSupplyAir')),
            'extract' => array('caption' => $this->Translate('Extract air'), 'value' => $this->Tile_VariableFormatted_Get('TemperatureExtractAir')),
            'exhaust' => array('caption' => $this->Translate('Exhaust air'), 'value' => $this->Tile_VariableFormatted_Get('TemperatureExhaustAir'))
        );

        // The archive is only queried if the history is shown
        $stateAR['chart'] = ($this->ReadPropertyBoolean('tile_chart') === true) ? $this->Tile_Chart_Get() : null;

        // Bypass and heaters; the actual power of a heater only exists if it is configured on the device
        $stateAR['componentsCaption'] = $this->Translate('Components');
        $componentsAR = array();
        $bypass = $this->Tile_VariableFormatted_Get('Bypass');
        if ($bypass !== null) {
            $componentsAR[] = array('caption' => $this->Translate('Bypass'), 'value' => $bypass);
        }
        foreach (array('Preheater', 'Afterheater') as $heater) {
            $heaterState = $this->Tile_VariableFormatted_Get($heater . 'State');
            if ($heaterState === null) {
                continue;
            }
            $heaterPower = $this->Tile_VariableFormatted_Get($heater . 'ActualPower');
            if ($heaterPower !== null) {
                $heaterState .= ' · ' . $heaterPower;
            }
            $componentsAR[] = array('caption' => $this->Translate($heater), 'value' => $heaterState);
        }
        $stateAR['components'] = $componentsAR;

        $stateAR['heatRecoveryCaption'] = $this->Translate('Heat recovery');
        $stateAR['heatRecoveryHint'] = $this->Translate('Share of the heat of the extract air that is transferred to the supply air');
        // The profile HELIOS.HeatRecoveryEfficiency has no suffix, the unit is only part of the variable name
        $heatRecovery = $this->Tile_VariableFormatted_Get('HeatRecoveryEfficiency');
        if (($heatRecovery !== null) && (strpos($heatRecovery, '%') === false)) {
            $heatRecovery .= ' %';
        }
        $stateAR['heatRecovery'] = $heatRecovery;
        $stateAR['filterCaption'] = $this->Translate('Filter');
        $stateAR['filter'] = $this->Tile_VariableFormatted_Get('FilterRemainingTime');
        $stateAR['filterWarning'] = ($this->Tile_VariableBool_Get('FilterRemainingTimeBOOL') === true);

        $messagesAR = array();
        if ($this->Tile_VariableBool_Get('SystemError') === true) {
            $messagesAR[] = array('text' => $this->Translate('Error'), 'level' => 'error');
        }
        if ($this->Tile_VariableBool_Get('SystemWarning') === true) {
            $messagesAR[] = array('text' => $this->Translate('Warning'), 'level' => 'warning');
        }
        if ($this->Tile_VariableBool_Get('SystemInfo') === true) {
            $messagesAR[] = array('text' => $this->Translate('Info'), 'level' => 'info');
        }
        $stateAR['messages'] = $messagesAR;

        // Texts of the pending messages (only available with "Show variables with device information"),
        // buffered by Update_System_Data, so the tile does not query the device itself
        $stateAR['messagesCaption'] = $this->Translate('Messages');
        $messageTextsAR = null;
        $stateAR['messageTextsAvailable'] = $this->ReadPropertyBoolean('show_devicesysteminformation');
        if ($stateAR['messageTextsAvailable'] === true) {
            $messageTextsAR = json_decode($this->GetBuffer('TileMessages'), true);
        }
        $stateAR['messageTexts'] = is_array($messageTextsAR) ? $messageTextsAR : array();
        $stateAR['noMessagesText'] = $this->Translate('No messages');
        $stateAR['messagesHint'] = $this->Translate('The texts of the messages are only available with the option "Show variables with device information".');
        $stateAR['errorResetCaption'] = $this->Translate('Error messages - Reset');
        $stateAR['filterResetCaption'] = $this->Translate('Filter - Reset');

        // Filter change interval of the device (3-12 months, like Filter_ChangeInterval_Set); a value outside, e.g. 0
        // when the interval was never set at the device, is shown as "Not set" and cannot be selected again
        $stateAR['filterIntervalCaption'] = $this->Translate('Filter - Change interval');
        $filterInterval = $this->Tile_VariableInteger_Get('FilterChangeInterval');
        $stateAR['filterInterval'] = $filterInterval;
        $filterIntervalsAR = array();
        if (($filterInterval !== null) && (($filterInterval < 3) || ($filterInterval > 12))) {
            $filterIntervalsAR[] = array('value' => $filterInterval, 'caption' => $this->Translate('Not set'), 'disabled' => true);
        }
        for ($months = 3; $months <= 12; $months++) {
            $filterIntervalsAR[] = array('value' => $months, 'caption' => $months . ' ' . $this->Translate('months'));
        }
        $stateAR['filterIntervals'] = $filterIntervalsAR;
        $stateAR['confirmCaption'] = $this->Translate('Tap again to confirm');

        return $stateAR;
    }


    /**
     * Tile_RequestAction (handles actions of the own tile that are not variables of the instance)
     *
     * @param string $Ident
     * @param mixed $Value
     * @return bool true if the action belongs to the tile and has been handled
     */
    private function Tile_RequestAction(string $Ident, $Value): bool
    {
        $dateIdentsAR = array(
            'TileVacationDateStart' => 'OperatingModePresetVacationDateStart',
            'TileVacationDateEnd'   => 'OperatingModePresetVacationDateEnd'
        );
        if (array_key_exists($Ident, $dateIdentsAR) === false) {
            return false;
        }

        // The date comes as Y-m-d from the date field of the tile and is stored as time stamp (0:00) like ~UnixTimestampDate
        $date = is_string($Value) ? DateTime::createFromFormat('!Y-m-d', $Value) : false;
        if (($date === false) || ($date->format('Y-m-d') !== $Value)) {
            $this->SendDebug(__FUNCTION__, $this->Translate('ERROR') . ' // 0x0053 // ' . $this->Translate('Invalid date from the tile') . ' // Ident = ' . $Ident, 0);
            return true;
        }

        $this->SetValue_IfDifferent($dateIdentsAR[$Ident], $date->getTimestamp());
        return true;
    }


    /**
     * Tile_Messages_Buffer (keeps the texts of pending error, warning and info messages for the tile)
     *
     * @param array $messagesAR messages as determined by Update_System_Data
     * @return void
     */
    private function Tile_Messages_Buffer(array $messagesAR): void
    {
        $textsAR = array();
        foreach (array('Error' => 'error', 'Warning' => 'warning', 'Info' => 'info', 'Status' => 'status') as $key => $level) {
            if ((array_key_exists($key, $messagesAR) === false) || (is_array($messagesAR[$key]) === false)) {
                continue;
            }
            foreach ($messagesAR[$key] as $text) {
                if (is_string($text) && (trim($text) !== '')) {
                    $textsAR[] = array('text' => $text, 'level' => $level);
                }
            }
        }

        $json = json_encode($textsAR);
        if ($json !== false) {
            $this->SetBuffer('TileMessages', $json);
        }
    }


    /**
     * Tile_Chart_Get (returns the hourly averages of the four air temperatures of the last 24 hours from the archive;
     * the result is buffered and only read again in a new hour or when a tile is opened, so the archive is not
     * queried with every update)
     *
     * @return array
     */
    private function Tile_Chart_Get(): array
    {
        $hour = (string)intdiv(time(), 3600);
        if ($this->GetBuffer('TileChartHour') === $hour) {
            $bufferedAR = json_decode($this->GetBuffer('TileChart'), true);
            if (is_array($bufferedAR) === true) {
                return $bufferedAR;
            }
        }

        $chartAR = array(
            'caption' => $this->Translate('Temperatures of the last 24 hours (hourly average)'),
            'hint'    => $this->Translate('For the history enable the logging of "Sensors (CO2, humidity, temperature, VOC)" in the instance.'),
            'series'  => array()
        );

        $archiveIDs = IPS_GetInstanceListByModuleID('{43192F0B-135B-4CE7-A0A7-1475603F3060}');
        if (count($archiveIDs) > 0) {
            $archiveID = $archiveIDs[0];
            $end = time();
            // 24 hourly periods including the current hour; only whole periods are returned (start inside the first period)
            $start = (intdiv($end, 3600) - 23) * 3600;
            $seriesIdentsAR = array(
                'outdoor' => array('TemperatureOutdoorAir', 'Outdoor air'),
                'supply'  => array('TemperatureSupplyAir', 'Supply air'),
                'extract' => array('TemperatureExtractAir', 'Extract air'),
                'exhaust' => array('TemperatureExhaustAir', 'Exhaust air')
            );
            foreach ($seriesIdentsAR as $key => $seriesAR) {
                $varID = $this->Tile_VariableID_Get($seriesAR[0]);
                if (($varID === 0) || (@AC_GetLoggingStatus($archiveID, $varID) !== true)) {
                    continue;
                }

                $valuesAR = @AC_GetAggregatedValues($archiveID, $varID, 0, $start, $end, 0);
                if (is_array($valuesAR) === false) {
                    $this->SendDebug(__FUNCTION__, $this->Translate('ERROR') . ' // 0x0054 // ' . $this->Translate('The values could not be read from the archive') . ' // Ident = ' . $seriesAR[0], 0);
                    continue;
                }

                // The archive returns the newest period first
                $pointsAR = array();
                foreach (array_reverse($valuesAR) as $valueAR) {
                    if (is_array($valueAR) && isset($valueAR['TimeStamp'], $valueAR['Avg'])) {
                        $pointsAR[] = array((int)$valueAR['TimeStamp'], round((float)$valueAR['Avg'], 1));
                    }
                }
                if (count($pointsAR) > 0) {
                    $chartAR['series'][] = array('key' => $key, 'caption' => $this->Translate($seriesAR[1]), 'points' => $pointsAR);
                }
            }
        }

        $json = json_encode($chartAR);
        if ($json !== false) {
            $this->SetBuffer('TileChart', $json);
            $this->SetBuffer('TileChartHour', $hour);
        }

        return $chartAR;
    }


    /**
     * Tile_Image_Get (returns the device image as data URL, null if it is not shown or not available)
     *
     * @return string|null
     */
    private function Tile_Image_Get(): ?string
    {
        if ($this->ReadPropertyBoolean('show_deviceimage') === false) {
            return null;
        }

        $mediaID = @$this->GetIDForIdent('Device_Image');
        if ((is_int($mediaID) === false) || ($mediaID <= 0) || (IPS_MediaExists($mediaID) === false)) {
            return null;
        }

        $content = IPS_GetMediaContent($mediaID);
        if ((is_string($content) === false) || ($content === '')) {
            return null;
        }

        return 'data:image/png;base64,' . $content;
    }


    /**
     * Tile_VariableID_Get (returns the ID of a variable of the instance, 0 if it does not exist)
     *
     * @param string $varIdent
     * @return int
     */
    private function Tile_VariableID_Get(string $varIdent): int
    {
        $varID = @$this->GetIDForIdent($varIdent);
        if ((is_int($varID) === false) || ($varID <= 0) || (IPS_VariableExists($varID) === false)) {
            return 0;
        }

        return $varID;
    }


    /**
     * Tile_VariableFormatted_Get (returns the formatted value of a variable of the instance, null if it does not exist)
     *
     * @param string $varIdent
     * @return string|null
     */
    private function Tile_VariableFormatted_Get(string $varIdent): ?string
    {
        $varID = $this->Tile_VariableID_Get($varIdent);
        if ($varID === 0) {
            return null;
        }

        return GetValueFormatted($varID);
    }


    /**
     * Tile_VariableInteger_Get (returns the value of an integer variable of the instance, null if it does not exist)
     *
     * @param string $varIdent
     * @return int|null
     */
    private function Tile_VariableInteger_Get(string $varIdent): ?int
    {
        $varID = $this->Tile_VariableID_Get($varIdent);
        if ($varID === 0) {
            return null;
        }

        return (int)GetValue($varID);
    }


    /**
     * Tile_FanLevels_Get (returns the fan levels that can be selected in the tile, within the limits of the device;
     * the captions come from the associations of the profile HELIOS.FanLevel)
     *
     * @return array
     */
    private function Tile_FanLevels_Get(): array
    {
        if (($this->GetBuffer('FanLevelMIN') === '') || ($this->GetBuffer('FanLevelMAX') === '')) {
            return array();
        }
        $fanLevelMIN = (int)$this->GetBuffer('FanLevelMIN');
        $fanLevelMAX = (int)$this->GetBuffer('FanLevelMAX');

        $captionAR = array();
        if (IPS_VariableProfileExists('HELIOS.FanLevel') === true) {
            foreach (IPS_GetVariableProfile('HELIOS.FanLevel')['Associations'] as $association) {
                $captionAR[(int)$association['Value']] = (string)$association['Name'];
            }
        }

        $levelsAR = array();
        for ($level = $fanLevelMIN; $level <= $fanLevelMAX; $level++) {
            $levelsAR[] = array('value' => $level, 'caption' => $captionAR[$level] ?? (string)$level);
        }

        return $levelsAR;
    }


    /**
     * Tile_VariableBool_Get (returns the value of a boolean variable of the instance, null if it does not exist)
     *
     * @param string $varIdent
     * @return bool|null
     */
    private function Tile_VariableBool_Get(string $varIdent): ?bool
    {
        $varID = $this->Tile_VariableID_Get($varIdent);
        if ($varID === 0) {
            return null;
        }

        return (bool)GetValue($varID);
    }


    /**
     * Tile_StatusText_Get (returns the translated text of an instance status, same texts as in the configuration form)
     *
     * @param int $statusCode
     * @return string
     */
    private function Tile_StatusText_Get(int $statusCode): string
    {
        $statusTextAR = array(
            101 => 'Creating instance',
            102 => 'OK',
            104 => 'Instance is inactive',
            201 => 'ERROR - IP address is not valid',
            202 => 'ERROR - IP address is empty',
            203 => 'ERROR - Password is empty',
            204 => 'ERROR - Timer interval is not valid. Smallest valid value is 3 seconds',
            205 => 'ERROR - Login to easyControls failed',
            206 => 'ERROR - easyControls is not accessible via the network',
            207 => 'ERROR - A WebFront or tile visualization instance must be selected for push messages',
            208 => 'ERROR - A email instance must be selected for email messages',
            209 => 'ERROR - A script must be selected for a own script action'
        );

        if (array_key_exists($statusCode, $statusTextAR) === true) {
            return $this->Translate($statusTextAR[$statusCode]);
        }

        return $this->Translate('Status') . ' ' . $statusCode;
    }
}

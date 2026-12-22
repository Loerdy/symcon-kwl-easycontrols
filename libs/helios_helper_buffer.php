<?php

declare(strict_types=1);

/*
 * @package       Helios
 * @version       2.1.0-beta.1
 * @file          helios_helper_buffer.php (This file is part of IP-Symcon module "Helios")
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

trait HeliosHelperBuffer
{

    /**
     * GetBufferX (reads JSON data from a buffer; names starting with "MultiBuffer_" are read from the attribute of the same name)
     *
     * @param $BufferName
     * @return bool|mixed
     */
    private function GetBufferX($BufferName)
    {
        $DebugActive = $this->ReadPropertyBoolean('debug');

        if (strpos($BufferName, 'MultiBuffer_') === 0) {

            $data = $this->ReadAttributeString($BufferName);
            if ($DebugActive === true) {
                $this->SendDebug(__FUNCTION__, 'DEBUG // ReadAttributeString // BufferName = ' . $BufferName . ' // AttributeData = ' . $data, 0);
            }
            if ($data !== '') {
                return @json_decode($data, true);
            }

            if ($DebugActive === true) {
                $this->SendDebug(__FUNCTION__, 'DEBUG // BufferName = ' . $BufferName . ' // BufferValue = EMPTY', 0);
            }

            return false;
        }

        $BufferValue = $this->GetBuffer($BufferName);
        if ($DebugActive === true) {
            $this->SendDebug(__FUNCTION__, 'DEBUG // BufferName = ' . $BufferName . ' // BufferValue = ' . $BufferValue, 0);
        }

        return @json_decode($BufferValue, true);  // returns NULL if buffer does not exist
    }


    /**
     * SetBufferX (stores data as JSON in a buffer; names starting with "MultiBuffer_" are stored in the attribute of the same name)
     *
     * @param $BufferName
     * @param $BufferData
     * @return mixed
     */
    private function SetBufferX($BufferName, $BufferData)
    {
        $DebugActive = $this->ReadPropertyBoolean('debug');

        // If the data cannot be encoded (e.g. invalid UTF-8), the stored data is kept instead of being overwritten with an empty value
        $BufferDataJSON = json_encode($BufferData);
        if ($BufferDataJSON === false) {
            $this->SendDebug(__FUNCTION__, $this->Translate('ERROR') . ' // 0x0044 // ' . $this->Translate('The data could not be converted to JSON - the stored data is kept') . ' // BufferName = ' . $BufferName . ' // ' . json_last_error_msg(), 0, KL_ERROR);
            return false;
        }

        if (strpos($BufferName, 'MultiBuffer_') === 0) {
            if ($DebugActive === true) {
                $this->SendDebug(__FUNCTION__, 'WriteAttributeString // BufferName = ' . $BufferName . ' // BufferData = ' . $BufferDataJSON, 0);
            }
            return $this->WriteAttributeString($BufferName, $BufferDataJSON);
        }

        $result = $this->SetBuffer($BufferName, $BufferDataJSON);

        if ($DebugActive === true) {
            $this->SendDebug(__FUNCTION__, 'BufferName = ' . $BufferName . ' // BufferValue = ' . $BufferDataJSON, 0);
        }

        return $result;
    }
}
<?php

namespace App\Service;

class HardwareVersionAnalyzer
{
    public function analyze(string $hwVersion): array
    {
        $patternST = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternGD = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternLciCic = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLciNbt = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLciEvo = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

        $state = [
            'valid' => false,
            'st' => false,
            'gd' => false,
            'isLCI' => false,
            'lciHwType' => '',
        ];

        if (preg_match($patternST, $hwVersion)) {
            $state['valid'] = true;
            $state['st'] = true;
        }

        if (preg_match($patternGD, $hwVersion)) {
            $state['valid'] = true;
            $state['gd'] = true;
        }

        if (preg_match($patternLciCic, $hwVersion)) {
            $state['valid'] = true;
            $state['isLCI'] = true;
            $state['lciHwType'] = 'CIC';
            $state['st'] = true;
        } elseif (preg_match($patternLciNbt, $hwVersion)) {
            $state['valid'] = true;
            $state['isLCI'] = true;
            $state['lciHwType'] = 'NBT';
            $state['gd'] = true;
        } elseif (preg_match($patternLciEvo, $hwVersion)) {
            $state['valid'] = true;
            $state['isLCI'] = true;
            $state['lciHwType'] = 'EVO';
            $state['gd'] = true;
        }

        return $state;
    }
}

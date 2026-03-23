<?php

namespace App\Service;

class FirmwareMatcher
{
    public function __construct(
        private readonly SoftwareVersionRepository $softwareVersionRepository,
        private readonly HardwareVersionAnalyzer $hardwareVersionAnalyzer,
    ) {
    }

    public function match(?string $version, ?string $hwVersion): array
    {
        $version = trim((string) $version);
        $hwVersion = trim((string) $hwVersion);

        if ($version === '') {
            return ['msg' => 'Version is required'];
        }

        if ($hwVersion === '') {
            return ['msg' => 'HW Version is required'];
        }

        $hardware = $this->hardwareVersionAnalyzer->analyze($hwVersion);

        if (!$hardware['valid']) {
            return [
                'msg' => 'There was a problem identifying your software. Contact us for help.',
            ];
        }

        if (str_starts_with($version, 'v') || str_starts_with($version, 'V')) {
            $version = substr($version, 1);
        }

        foreach ($this->softwareVersionRepository->findAll() as $row) {
            if (strcasecmp($row->systemVersionAlt, $version) !== 0) {
                continue;
            }

            $isLciEntry = str_starts_with($row->name, 'LCI');
            if ($hardware['isLCI'] !== $isLciEntry) {
                continue;
            }

            if ($hardware['isLCI'] && stripos($row->name, $hardware['lciHwType']) === false) {
                continue;
            }

            if ($row->latest) {
                return [
                    'versionExist' => true,
                    'msg' => 'Your system is upto date!',
                    'link' => '',
                    'st' => '',
                    'gd' => '',
                ];
            }

            $latestMsg = $hardware['isLCI'] ? 'v3.4.4' : 'v3.3.7';

            return [
                'versionExist' => true,
                'msg' => 'The latest version of software is ' . $latestMsg . ' ',
                'link' => $row->link ?: '',
                'st' => $hardware['st'] ? ($row->st ?: '') : '',
                'gd' => $hardware['gd'] ? ($row->gd ?: '') : '',
            ];
        }

        return [
            'versionExist' => false,
            'msg' => 'There was a problem identifying your software. Contact us for help.',
            'link' => '',
            'st' => '',
            'gd' => '',
        ];
    }
}

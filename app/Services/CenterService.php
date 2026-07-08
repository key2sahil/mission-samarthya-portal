<?php

namespace App\Services;

use App\Models\Center;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;

class CenterService
{
    public function create(array $data): Center
    {
        return DB::transaction(function () use ($data) {
            $center = Center::create([
                'center_name'    => $data['center_name'],
                'center_code'    => strtoupper($data['center_code']),
                'building_name'  => $data['building_name'] ?? null,
                'address'        => $data['address'] ?? null,
                'village'        => $data['village'] ?? null,
                'block'          => $data['block'] ?? null,
                'district'       => $data['district'] ?? 'Baran',
                'status'         => 'active',
            ]);

            AuditService::log(
                'Center Management',
                'Center Created',
                "Created Samarthya Center '{$center->center_name}' ({$center->center_code})",
                $center->id,
                'Center'
            );

            return $center;
        });
    }

    public function update(Center $center, array $data): Center
    {
        return DB::transaction(function () use ($center, $data) {
            $center->update([
                'center_name'   => $data['center_name'],
                'center_code'   => strtoupper($data['center_code']),
                'building_name' => $data['building_name'] ?? null,
                'address'       => $data['address'] ?? null,
                'village'       => $data['village'] ?? null,
                'block'         => $data['block'] ?? null,
                'district'      => $data['district'] ?? 'Baran',
            ]);

            AuditService::log(
                'Center Management',
                'Center Updated',
                "Updated Samarthya Center '{$center->center_name}'",
                $center->id,
                'Center'
            );

            return $center->fresh();
        });
    }

    public function activate(Center $center): void
    {
        $center->update(['status' => 'active']);
        AuditService::log('Center Management', 'Center Activated', "Activated center '{$center->center_name}'", $center->id, 'Center');
    }

    public function deactivate(Center $center): void
    {
        $center->update(['status' => 'inactive']);
        AuditService::log('Center Management', 'Center Deactivated', "Deactivated center '{$center->center_name}'", $center->id, 'Center');
    }
}

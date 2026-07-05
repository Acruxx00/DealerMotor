<?php

namespace App\Controllers;

use App\Models\MotorWarnaModel;

class Api extends BaseController
{
    /**
     * Get warna variants for a motor
     * GET /api/motor-warna/{motorId}
     */
    public function motorWarna(int $motorId)
    {
        $warnaModel = new MotorWarnaModel();
        $warna = $warnaModel->getByMotorId($motorId);

        return $this->response->setJSON($warna ?? []);
    }
}

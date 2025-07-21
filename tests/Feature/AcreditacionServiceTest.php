<?php

namespace Tests\Feature;

use App\SIGH\Models\Common\Atencion;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;
use Tests\TestCase;

class AcreditacionServiceTest extends TestCase
{
    protected AcreditacionService $acreditacionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->acreditacionService = app(AcreditacionService::class);
    }

    public function testAuth()
    {
        $user = User::find(4792);
        $this->actingAs($user);
    }



    public function test_register_sis_credition_base_on_encounter() {
        $user = User::find(4792);
        $this->actingAs($user);

        // cuenta sis: 1060141 
        $result = $this->acreditacionService->registerFromAtencion(1060141, auth()->id());
        $this->assertTrue($result instanceof Acreditacion);
    }

    public function test_register_saludpol_credition_base_on_encounter() {
        $user = User::find(4792);
        $this->actingAs($user);

        // cuenta saludpol: 451041
        $result = $this->acreditacionService->registerFromAtencion(451041, auth()->id());
        $this->assertTrue($result instanceof Acreditacion);
    }

    public function test_register_essalud_credition_base_on_encounter() {
        $user = User::find(4792);
        $this->actingAs($user);

        // cuenta essalud: 393273
        $result = $this->acreditacionService->registerFromAtencion(393273, auth()->id());
        $this->assertTrue($result instanceof Acreditacion);
    }
}

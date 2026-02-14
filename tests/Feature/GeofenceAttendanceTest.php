<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\CompanySite;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Attendance\AttendanceService;
use App\Services\Geo\GeoDistanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeofenceAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $user;
    private CompanySite $site;
    private AttendanceService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::create([
            'name' => 'Test Company',
            'subdomain' => 'test-' . uniqid(),
            'company_code' => 'GEO' . random_int(100, 999),
            'email' => 'test-' . uniqid() . '@example.com',
            'status' => 'active',
        ]);
        $this->user = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'password' => bcrypt('password'),
        ]);
        $this->site = CompanySite::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Main Office',
            'latitude' => 24.7136,
            'longitude' => 46.6753,
            'radius_meters' => 100,
            'is_active' => true,
        ]);
        $this->service = new AttendanceService(new GeoDistanceService());
    }

    public function test_check_in_denied_when_out_of_range(): void
    {
        $result = $this->service->checkIn(
            $this->user,
            $this->site->id,
            25.0,
            47.0,
            null,
            null,
            null
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('OUT_OF_RANGE', $result['code']);
        $this->assertArrayHasKey('distance_meters', $result);
        $this->assertArrayHasKey('allowed_radius', $result);
        $this->assertGreaterThanOrEqual($result['allowed_radius'], $result['distance_meters']);
    }

    public function test_check_in_allowed_in_range(): void
    {
        $result = $this->service->checkIn(
            $this->user,
            $this->site->id,
            24.7136,
            46.6753,
            null,
            null,
            null
        );

        $this->assertTrue($result['ok']);
        $this->assertArrayHasKey('attendance_id', $result);
        $this->assertSame(0, $result['distance_meters']);
        $this->assertSame(100, $result['allowed_radius']);

        $attendance = Attendance::find($result['attendance_id']);
        $this->assertNotNull($attendance);
        $this->assertSame('open', $attendance->status);
        $this->assertNotNull($attendance->checkin_at);
        $this->assertSame(0, $attendance->checkin_distance_meters);
    }

    public function test_check_out_denied_when_no_open_attendance(): void
    {
        $result = $this->service->checkOut(
            $this->user,
            $this->site->id,
            24.7136,
            46.6753,
            null,
            null,
            null
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('NO_OPEN_ATTENDANCE', $result['code']);
    }

    public function test_check_in_denied_when_already_open(): void
    {
        $this->service->checkIn(
            $this->user,
            $this->site->id,
            24.7136,
            46.6753,
            null,
            null,
            null
        );

        $result = $this->service->checkIn(
            $this->user,
            $this->site->id,
            24.7136,
            46.6753,
            null,
            null,
            null
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('ALREADY_CHECKED_IN', $result['code']);
    }
}

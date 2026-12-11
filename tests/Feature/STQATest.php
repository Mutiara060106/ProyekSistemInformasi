<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Test sistem (Feature Test) dengan 15 assert PHPUnit yang berbeda makna.
 *
 * Bagian:
 *   A. HALAMAN PUBLIK  (No. 1 - 5)
 *   B. AKSES TAMU/GUEST ke halaman owner (No. 6 - 8)
 *   C. HALAMAN & DATA OWNER (No. 9 - 15)
 *
 * SESUAIKAN konstanta di bawah dengan route/kolom milik project Anda.
 */
class STQATest extends TestCase
{
    use RefreshDatabase;

    // ---- SUDAH SESUAI route:list project Sinar Sejahtera ----
    private const PUBLIC_HOME      = '/';           // publik.index
    private const PUBLIC_CATALOG   = '/katalog';    // publik.katalog
    private const LOGIN_URL        = '/login';      // login
    private const OWNER_DASHBOARD  = '/dashboard';  // dashboard (DashboardController@index)

    // ---- MASIH PERLU DICEK (belum terlihat di route:list) ----
    private const OWNER_VIEW_FILE  = 'resources/views/dashboard.blade.php'; // TODO: cocokkan dengan folder resources/views
    private const OWNER_ROLE       = 'owner';       // TODO: cocokkan dengan kolom role di tabel users

    private function makeOwner(): User
    {
        return User::factory()->create(['role' => self::OWNER_ROLE]);
    }

    /* =====================================================================
     * A. HALAMAN PUBLIK (Home)
     * ===================================================================== */

    // 1. assertEquals : halaman publik dapat dibuka (status 200)
    public function test_public_home_page_returns_200(): void
    {
        $response = $this->get(self::PUBLIC_HOME);

        $response->dump();

        $this->assertEquals(200, $response->getStatusCode());
    }

    // 2. assertStringContainsString : halaman publik punya tag <title>
    public function test_public_home_page_has_title_tag(): void
    {
        $response = $this->get(self::PUBLIC_HOME);

        $this->assertStringContainsString('<title', $response->getContent());
    }

    // 3. assertContains : route katalog publik (/katalog) menerima method GET
    public function test_public_catalog_route_accepts_get(): void
    {
        $route = Route::getRoutes()->match(Request::create(self::PUBLIC_CATALOG, 'GET'));

        $this->assertContains('GET', $route->methods());
    }

    // 4. assertInstanceOf : request ke halaman publik menghasilkan TestResponse
    public function test_public_request_returns_test_response_object(): void
    {
        $response = $this->get(self::PUBLIC_HOME);

        $this->assertInstanceOf(TestResponse::class, $response);
    }

    // 5. assertMatchesRegularExpression : halaman login publik punya form POST
    public function test_login_page_contains_post_form(): void
    {
        $response = $this->get(self::LOGIN_URL);

        $this->assertMatchesRegularExpression(
            '/<form[^>]*method=["\']POST["\']/i',
            $response->getContent()
        );
    }

    /* =====================================================================
     * B. AKSES TAMU (belum login) ke halaman owner
     * ===================================================================== */

    // 6. assertNull : tamu belum login, tidak ada user aktif
    public function test_guest_has_no_authenticated_user(): void
    {
        $this->assertNull(auth()->user());
    }

    // 7. assertGreaterThan : tamu ke dashboard owner di-redirect (status > 299)
    public function test_guest_is_redirected_from_owner_dashboard(): void
    {
        $response = $this->get(self::OWNER_DASHBOARD);

        $this->assertGreaterThan(299, $response->getStatusCode());
    }

    // 8. assertStringEndsWith : redirect tamu mengarah ke halaman /login
    public function test_guest_redirect_location_points_to_login(): void
    {
        $response = $this->get(self::OWNER_DASHBOARD);

        $this->assertStringEndsWith('/login', (string) $response->headers->get('Location'));
    }

    /* =====================================================================
     * C. HALAMAN & DATA OWNER
     * ===================================================================== */

// 9. assertTrue : owner yang login berhasil membuka dashboard owner
public function test_owner_can_open_owner_dashboard(): void
{
    $owner = $this->makeOwner();

    $response = $this->actingAs($owner)->get(self::OWNER_DASHBOARD);

    $response->assertOk();
}

    // 10. assertIsInt : ID owner yang tersimpan bertipe integer
    public function test_owner_id_is_integer(): void
{
    $owner = $this->makeOwner();
    $this->assertIsInt($owner->id_pengguna);
}

    // 11. assertArrayHasKey : data owner memiliki kolom "role"
    public function test_owner_data_has_role_key(): void
    {
        $owner = $this->makeOwner();

        $this->assertArrayHasKey('role', $owner->toArray());
    }

    // 12. assertCount : hanya ada 1 owner di database
    public function test_database_has_exactly_one_owner(): void
    {
        $this->makeOwner();

        $owners = User::where('role', self::OWNER_ROLE)->get();

        $this->assertCount(1, $owners);
    }

    // 13. assertFileExists : file view dashboard owner tersedia
    public function test_owner_dashboard_view_file_exists(): void
    {
        $this->assertFileExists(base_path(self::OWNER_VIEW_FILE));
    }

    // 14. assertJson : data owner bisa diubah menjadi JSON valid
    public function test_owner_data_can_be_serialized_to_json(): void
    {
        $owner = $this->makeOwner();

        $this->assertJson($owner->toJson());
    }

    // 15. assertObjectHasProperty : model User punya properti $fillable
    public function test_user_model_has_fillable_property(): void
    {
        $this->assertObjectHasProperty('fillable', new User());
    }
}
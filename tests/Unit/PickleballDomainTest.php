<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Site;
use App\Models\Vendor;
use App\Models\VendorEwallet;
use App\Models\CourtBlockedSlot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
use App\Support\PackageBilling;
use App\Models\Package;
use App\Http\Requests\Checkout\ExtendRequest;
use Carbon\Carbon;

class PickleballDomainTest extends TestCase
{
    public function test_site_and_court_aliases_use_the_compatible_tables(): void
    {
        $this->assertSame('hotels', (new Site())->getTable());
        $this->assertSame('rooms', (new Court())->getTable());
    }

    public function test_site_court_vendor_and_booking_relationships_are_available(): void
    {
        $this->assertInstanceOf(HasMany::class, (new Site())->courts());
        $this->assertInstanceOf(BelongsTo::class, (new Court())->site());
        $this->assertInstanceOf(HasMany::class, (new Vendor())->sites());
        $this->assertInstanceOf(HasMany::class, (new Vendor())->courts());
        $this->assertInstanceOf(BelongsTo::class, (new Booking())->site());
        $this->assertInstanceOf(BelongsTo::class, (new Booking())->court());
    }

    public function test_named_public_routes_generate_pickleball_urls(): void
    {
        $this->assertStringEndsWith('/sites', route('frontend.hotels'));
        $this->assertStringEndsWith('/courts', route('frontend.rooms'));
        $this->assertStringEndsWith('/site/central-pickleball/7', route('frontend.hotel.details', ['central-pickleball', 7]));
        $this->assertStringEndsWith('/site/7/contact', route('frontend.hotel.contact', ['id' => 7]));
        $this->assertStringEndsWith('/court/championship-court/11', route('frontend.room.details', ['championship-court', 11]));
        $this->assertStringEndsWith('/court/championship-court/11/availability', route('frontend.room.details.availability', ['championship-court', 11]));
        $this->assertStringEndsWith('/vendor/rooms-management/court-qr-code/11', route('vendor.room_management.qr_code', ['id' => 11]));
        $this->assertStringEndsWith('/terms-and-conditions', route('terms_and_conditions'));
        $this->assertStringEndsWith('/vendor-site-agreement', route('vendor_site_agreement'));
        $this->assertStringEndsWith('/sitemap.xml', route('sitemap'));
        $this->assertStringEndsWith('/robots.txt', route('robots'));
        $this->assertStringEndsWith('/admin/hotel-management/verification/7', route('admin.hotel_management.verification.update', 7));
        $this->assertStringEndsWith('/admin/hotel-management/verification/7/document/business_permit_document', route('admin.hotel_management.verification.document', [7, 'business_permit_document']));
        $this->assertStringEndsWith('/admin/hotel-management/verification/7/document/business_permit_document/preview', route('admin.hotel_management.verification.document.preview', [7, 'business_permit_document']));
    }

    public function test_google_sitemap_and_robots_are_available(): void
    {
        $controller = app(\App\Http\Controllers\FrontEnd\SitemapController::class);
        $sitemap = $controller->index();

        $this->assertSame(200, $sitemap->getStatusCode());
        $this->assertSame('application/xml; charset=UTF-8', $sitemap->headers->get('Content-Type'));

        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertNotFalse($xml);
        $this->assertGreaterThan(0, count($xml->url));
        $this->assertStringContainsString(route('frontend.hotels'), $sitemap->getContent());
        $this->assertStringContainsString(route('frontend.rooms'), $sitemap->getContent());
        $this->assertStringContainsString(route('vendor_site_agreement'), $sitemap->getContent());

        $robots = $controller->robots();
        $this->assertSame(200, $robots->getStatusCode());
        $this->assertSame('text/plain; charset=UTF-8', $robots->headers->get('Content-Type'));
        $this->assertStringContainsString('Sitemap: ' . route('sitemap'), $robots->getContent());
    }

    public function test_site_contact_requires_sender_details(): void
    {
        $request = \Illuminate\Http\Request::create('/site/1/contact', 'POST');
        $response = app(\App\Http\Controllers\FrontEnd\HotelController::class)->contact($request, 1);

        $this->assertSame(422, $response->getStatusCode());
        $errors = $response->getData(true)['errors'];
        $this->assertArrayHasKey('name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('subject', $errors);
        $this->assertArrayHasKey('message', $errors);
    }

    public function test_legacy_translation_keys_render_pickleball_language(): void
    {
        $this->app->setLocale('en');

        $this->assertSame('Site', __('Hotel'));
        $this->assertSame('Sites', __('Hotels'));
        $this->assertSame('Court', __('Room'));
        $this->assertSame('Courts', __('Rooms'));
        $this->assertSame('Adult Player', __('Adult'));
        $this->assertSame('Junior Players', __('Children'));
        $this->assertSame('Start Date', __('Check-in Date'));
        $this->assertSame('End Time', __('Check-out Time'));
        $this->assertSame('Book Pickleball Courts by the Hour', __('Discover the Freedom of Hourly Hotel Bookings for Relax'));
        $this->assertSame('Your Pickleball Sports Hub', __('Your Ultimate Hourly Hotel Booking Solution'));
    }

    public function test_vendor_ewallet_domain_and_routes_are_available(): void
    {
        $this->assertInstanceOf(HasMany::class, (new Vendor())->ewallets());
        $this->assertInstanceOf(BelongsTo::class, (new VendorEwallet())->vendor());
        $this->assertInstanceOf(BelongsTo::class, (new Booking())->vendorEwallet());
        $this->assertStringEndsWith('/vendor/e-wallets', route('vendor.ewallets.index'));
    }

    public function test_vendor_ewallet_schema_is_installed(): void
    {
        $this->assertTrue(Schema::hasTable('vendor_ewallets'));
        $this->assertTrue(Schema::hasColumns('vendor_ewallets', [
            'vendor_id', 'name', 'account_number', 'verified_name', 'tin_number',
            'dti_business_name_number', 'qr_code', 'profile_screenshot',
            'business_registration_document', 'mayors_permit_document', 'status',
        ]));
        $this->assertTrue(Schema::hasColumns('bookings', [
            'vendor_ewallet_id', 'payment_transaction_id', 'payer_phone',
        ]));
    }

    public function test_vendor_court_schedule_domain_is_available(): void
    {
        $this->assertInstanceOf(BelongsTo::class, (new CourtBlockedSlot())->court());
        $this->assertInstanceOf(BelongsTo::class, (new CourtBlockedSlot())->vendor());
        $this->assertStringEndsWith('/vendor/court-schedule', route('vendor.court_schedule.index'));
        $this->assertTrue(Schema::hasColumns('court_blocked_slots', [
            'vendor_id', 'room_id', 'starts_at', 'ends_at', 'reason', 'slot_type', 'title', 'category', 'price_per_player', 'max_players', 'poster',
        ]));
        $this->assertStringEndsWith('/vendor/court-schedule/open-play', route('vendor.court_schedule.open_play.store'));
        $this->assertStringEndsWith('/court/open-play/9', route('frontend.open_play.show', 9));
        $this->assertStringEndsWith('/vendor/court-display', route('vendor.court_display.index'));
        $this->assertStringEndsWith('/vendor/court-display/data', route('vendor.court_display.data'));
        $this->assertTrue(Schema::hasColumn('bookings', 'open_play_slot_id'));
        $this->assertTrue(Schema::hasColumn('bookings', 'open_play_players'));
        $this->assertTrue(Schema::hasColumn('memberships', 'billing_term'));
        $this->assertTrue(Schema::hasColumns('packages', ['monthly_discount', 'semi_annual_discount', 'annual_discount', 'monthly_term_active', 'semi_annual_term_active', 'annual_term_active']));
        $this->assertTrue(Schema::hasColumns('hotels', ['business_permit_document', 'business_registration_document', 'mayors_permit_document', 'verification_status', 'verification_notes', 'verified_by', 'verified_at', 'site_agreement_version', 'site_agreement_accepted_at']));
        $this->assertInstanceOf(BelongsTo::class, (new Booking())->openPlaySlot());
    }

    public function test_package_billing_uses_monthly_base_price(): void
    {
        $this->assertSame(100.0, PackageBilling::total(100, 'monthly'));
        $this->assertSame(600.0, PackageBilling::total(100, 'semi-annual'));
        $this->assertSame(1200.0, PackageBilling::total(100, 'yearly'));
        $this->assertSame(540.0, PackageBilling::total(100, 'semi-annual', 10));
        $this->assertSame(900.0, PackageBilling::total(100, 'yearly', 25));
        $this->assertSame('2026-07-14', PackageBilling::expiresAt(Carbon::parse('2026-01-15'), 'semi-annual')->toDateString());
    }

    public function test_package_exposes_only_active_payment_terms(): void
    {
        $package = new Package([
            'monthly_term_active' => true,
            'semi_annual_term_active' => false,
            'annual_term_active' => true,
        ]);

        $this->assertSame(['monthly', 'yearly'], array_keys($package->enabledBillingTerms()));
        $this->assertTrue($package->isBillingTermEnabled('monthly'));
        $this->assertFalse($package->isBillingTermEnabled('semi-annual'));
    }

    public function test_vendor_package_checkout_requires_terms_acceptance(): void
    {
        $rules = (new ExtendRequest())->rules();

        $this->assertSame('required|accepted', $rules['subscription_terms_accepted']);
    }

    public function test_only_active_verified_sites_are_bookable(): void
    {
        $site = new Site(['status' => 1, 'verification_status' => 'approved']);
        $this->assertTrue($site->isBookable());

        $site->verification_status = 'pending';
        $this->assertFalse($site->isBookable());

        $site->verification_status = 'approved';
        $site->status = 0;
        $this->assertFalse($site->isBookable());
    }

    public function test_pending_sites_are_publicly_visible_but_not_bookable(): void
    {
        $site = new Site(['status' => 0, 'verification_status' => 'pending']);

        $this->assertTrue($site->isPubliclyVisible());
        $this->assertFalse($site->isBookable());

        $site->verification_status = 'rejected';
        $this->assertFalse($site->isPubliclyVisible());
    }

    public function test_vendor_site_and_court_creation_do_not_require_package_middleware(): void
    {
        $siteRoute = Route::getRoutes()->getByName('vendor.hotel_management.store_hotel');
        $courtRoute = Route::getRoutes()->getByName('vendor.room_management.store_room');

        $this->assertNotNull($siteRoute);
        $this->assertNotNull($courtRoute);
        $this->assertNotContains('packageLimitsCheck:hotel,store', $siteRoute->gatherMiddleware());
        $this->assertNotContains('packageLimitsCheck:room,store', $courtRoute->gatherMiddleware());
    }

    public function test_vendor_booking_reports_are_available_and_protected(): void
    {
        $reportRoute = Route::getRoutes()->getByName('vendor.reports.index');
        $exportRoute = Route::getRoutes()->getByName('vendor.reports.export');

        $this->assertNotNull($reportRoute);
        $this->assertNotNull($exportRoute);
        $this->assertSame('vendor/reports', $reportRoute->uri());
        $this->assertSame('vendor/reports/export', $exportRoute->uri());
        $this->assertContains('auth:vendor', $reportRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $exportRoute->gatherMiddleware());
    }

    public function test_vendor_court_qr_route_is_protected_and_qr_generation_is_available(): void
    {
        $qrRoute = Route::getRoutes()->getByName('vendor.room_management.qr_code');

        $this->assertNotNull($qrRoute);
        $this->assertContains('auth:vendor', $qrRoute->gatherMiddleware());

        $result = (new \Endroid\QrCode\Writer\SvgWriter())->write(
            \Endroid\QrCode\QrCode::create('https://example.test/court/championship-court/11')
        );

        $this->assertSame('image/svg+xml', $result->getMimeType());
        $this->assertStringContainsString('<svg', $result->getString());
    }

    public function test_open_play_matchmaker_schema_and_vendor_routes_are_available(): void
    {
        $generateRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.rounds.generate');
        $completeRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.matches.complete');
        $addPlayerRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.players.store');
        $tournamentDisplayRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.tournament_display');
        $tournamentDataRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.tournament_data');
        $rotationDisplayRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.rotation_display');
        $rotationDataRoute = Route::getRoutes()->getByName('vendor.court_schedule.open_play.rotation_data');

        $this->assertTrue(Schema::hasColumns('open_play_roster_entries', [
            'court_blocked_slot_id', 'booking_id', 'player_index', 'skill_rating',
            'queue_position', 'matches_played', 'wait_rounds', 'active',
        ]));
        $this->assertTrue(Schema::hasColumns('open_play_matches', [
            'court_blocked_slot_id', 'vendor_id', 'round_number', 'court_number',
            'skill_group', 'status', 'team_one_score', 'team_two_score', 'winner_team', 'completed_at',
            'bracket_number', 'bracket_position', 'next_match_id',
        ]));
        $this->assertTrue(Schema::hasColumn('court_blocked_slots', 'play_format'));
        $this->assertTrue(Schema::hasColumns('open_play_match_players', [
            'open_play_match_id', 'open_play_roster_entry_id', 'team',
        ]));
        $this->assertNotNull($generateRoute);
        $this->assertNotNull($completeRoute);
        $this->assertNotNull($addPlayerRoute);
        $this->assertNotNull($tournamentDisplayRoute);
        $this->assertNotNull($tournamentDataRoute);
        $this->assertNotNull($rotationDisplayRoute);
        $this->assertNotNull($rotationDataRoute);
        $this->assertContains('auth:vendor', $generateRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $completeRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $addPlayerRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $tournamentDisplayRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $tournamentDataRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $rotationDisplayRoute->gatherMiddleware());
        $this->assertContains('auth:vendor', $rotationDataRoute->gatherMiddleware());
    }

    public function test_pricing_feature_slider_schema_and_admin_routes_are_available(): void
    {
        $indexRoute = Route::getRoutes()->getByName('admin.pages.pricing_feature_slider');
        $storeRoute = Route::getRoutes()->getByName('admin.pages.pricing_feature_slider.store');

        $this->assertTrue(Schema::hasColumns('pricing_feature_slides', [
            'language_id', 'title', 'description', 'image', 'serial_number', 'status',
        ]));
        $this->assertNotNull($indexRoute);
        $this->assertNotNull($storeRoute);
        $this->assertContains('permission:Pages', $indexRoute->gatherMiddleware());
        $this->assertContains('permission:Pages', $storeRoute->gatherMiddleware());
    }
}

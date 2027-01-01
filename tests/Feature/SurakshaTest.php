<?php

/*
 * Suraksha aur payment ki jaanch. Chalane ka tareeka (sirf TEST database par, live par kabhi nahi):
 *   DB_CONNECTION=mysql DB_DATABASE=myvictory_test php artisan test --filter=Suraksha
 */

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


const SAARE = ['show users', 'create user', 'edit user', 'delete user', 'show businesses', 'create business', 'edit business', 'delete business', 'show clients', 'show invoices', 'create invoice', 'show items', 'show onboarding registration', 'show recycle bin', 'show plan', 'show user plan', 'show roles', 'show permissions', 'show banner sliders', 'show business types', 'show demo requests', 'show bill templates', 'show bill requests', 'view all businesses', 'view all users', 'show api keys'];

function dukaan(string $naam): array
{
    static $n = 0;
    $n++;
    $u = User::create(['name' => "Malik $naam", 'email' => "m$n".uniqid().'@t.co', 'phone' => '9'.str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT), 'password' => 'password']);
    $b = Business::create(['name' => $naam, 'slug' => 'd'.$n.uniqid(), 'email' => "b$n".uniqid().'@t.co', 'mobile' => $u->phone]);
    $u->businesses()->attach($b->id, ['role' => 'owner']);
    $u->forceFill(['current_business_id' => $b->id, 'email_verified_at' => now()])->save();
    // Aam customer ko plan se yahi permission milti hain
    $u->givePermissionTo(['show users', 'create user', 'edit user', 'delete user', 'show businesses', 'create business', 'edit business', 'delete business', 'show clients', 'show invoices', 'create invoice', 'show items']);

    return [$u->fresh(), $b];
}

function bill(Business $b, string $no): Invoice
{
    $c = DB::table('clients')->insertGetId(['business_id' => $b->id, 'name' => 'Grahak', 'created_at' => now(), 'updated_at' => now()]);

    return Invoice::withoutGlobalScopes()->findOrFail(DB::table('invoices')->insertGetId(['business_id' => $b->id, 'client_id' => $c, 'invoice_number' => $no, 'invoice_date' => now(), 'total' => 500, 'created_at' => now(), 'updated_at' => now()]));
}

function yojna(string $naam, float $price, array $perms = []): Plan
{
    $p = Plan::create(['name' => $naam, 'slug' => strtolower($naam).uniqid(), 'price' => $price, 'duration_days' => 365, 'status' => 1]);
    $p->permissions()->sync(Permission::whereIn('name', $perms)->pluck('id'));

    return $p;
}

function haath(string $order, string $pay): string
{
    return hash_hmac('sha256', "$order|$pay", (string) config('services.razorpay.secret'));
}

function razorpay(Plan $p, string $order, string $pay, ?int $paise = null, string $status = 'captured'): void
{
    $paise ??= (int) round($p->price * 1.18 * 100);
    Http::fake([
        '*/v1/orders/'.$order => Http::response(['id' => $order, 'amount' => $paise, 'currency' => 'INR', 'notes' => ['plan_id' => (string) $p->id]]),
        '*/v1/payments/'.$pay => Http::response(['id' => $pay, 'order_id' => $order, 'amount' => $paise, 'currency' => 'INR', 'status' => $status]),
        '*' => Http::response('ok'),
    ]);
}

beforeEach(function () {
    config(['services.razorpay.key' => 'rzp_test', 'services.razorpay.secret' => 'gupt']);
    app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (SAARE as $p) {
        Permission::findOrCreate($p, 'web');
    }
    Role::findOrCreate('super admin', 'web');
    Role::findOrCreate('staff', 'web');
    Cache::flush();
});

it('bina login customer ki jaankari wali list nahi khulti', function () {
    $id = DB::table('onboarding_registrations')->insertGetId(['name' => 'R', 'phone' => '9'.random_int(100000000, 999999999), 'created_at' => now(), 'updated_at' => now()]);
    $this->get('/onboarding-registrations')->assertRedirect('/login');
    $this->delete("/onboarding-registrations/$id")->assertRedirect('/login');
    expect(DB::table('onboarding_registrations')->where('id', $id)->exists())->toBeTrue();
});

it('bina login kisi ka bill nahi dikhta', function () {
    [, $b] = dukaan('A');
    $this->get('/invoices/'.bill($b, 'INV-1')->id.'/view')->assertRedirect('/login');
});

it('aam user khud ko super admin nahi bana sakta', function () {
    [$u, $b] = dukaan('A');
    $this->actingAs($u)->put("/users/update/{$u->id}", ['name' => 'x', 'email' => $u->email, 'phone' => $u->phone, 'businesses' => [$b->id], 'roles' => ['super admin']]);
    expect($u->fresh()->hasRole('super admin'))->toBeFalse();
});

it('aam user doosri dukaan ke user ka password nahi badal sakta', function () {
    [$u] = dukaan('A');
    [$v] = dukaan('B');
    $old = $v->password;
    $this->actingAs($u)->put("/users/update/{$v->id}", ['name' => 'hack', 'email' => $v->email, 'phone' => $v->phone, 'password' => 'naya12345', 'password_confirmation' => 'naya12345'])->assertStatus(403);
    expect($v->fresh()->password)->toBe($old);
});

it('aam user doosre user ya dukaan ko delete nahi kar sakta', function () {
    [$u] = dukaan('A');
    [$v, $b] = dukaan('B');
    $this->actingAs($u)->delete("/users/destroy/{$v->id}");
    expect(User::find($v->id))->not->toBeNull();
    $this->actingAs($u)->delete("/businesses/delete/{$b->id}");
    expect(Business::find($b->id))->not->toBeNull();
});

it('admin ke page aam user ke liye band hain', function (string $url) {
    [$u] = dukaan('A');
    $this->actingAs($u)->get($url)->assertStatus(403);
})->with(['/recycle', '/user-plans', '/roles', '/permissions', '/plans', '/business-types', '/banner-sliders', '/demo-requests', '/bill-templates', '/onboarding-registrations']);

it('aam user role me permission nahi jod sakta', function () {
    [$u] = dukaan('A');
    $r = Role::findByName('staff', 'web');
    $this->actingAs($u)->post("/roles/{$r->id}/permissions/sync", ['permissions' => ['view all businesses']]);
    expect($r->fresh()->hasPermissionTo('view all businesses'))->toBeFalse();
});

it('super admin ke page chalte hain', function (string $url) {
    [$u] = dukaan('A');
    $u->assignRole('super admin');
    $this->actingAs($u->fresh())->get($url)->assertOk();
})->with(['/recycle', '/user-plans', '/roles', '/permissions', '/plans', '/users', '/businesses', '/onboarding-registrations', '/demo-requests', '/business-types']);

it('app ke login me koi pakka OTP nahi chalta', function () {
    [$u] = dukaan('A');
    DB::table('users')->where('phone', '7753800444')->delete();
    $u->forceFill(['phone' => '7753800444'])->save();
    Http::fake(['*' => Http::response('ok')]);
    $this->postJson('/api/login', ['phone' => '7753800444']);
    $this->postJson('/api/login/verify-otp', ['phone' => '7753800444', 'otp' => '111111'])->assertStatus(422);
});

it('app me OTP baar-baar andaaza nahi lagaya ja sakta', function () {
    [$u] = dukaan('A');
    Http::fake(['*' => Http::response('ok')]);
    $this->postJson('/api/login', ['phone' => $u->phone]);
    $u->forceFill(['otp' => '654321', 'otp_expires_at' => now()->addMinutes(5)])->save();
    foreach (range(1, 8) as $i) {
        $this->postJson('/api/login/verify-otp', ['phone' => $u->phone, 'otp' => '00000'.$i]);
    }
    expect($this->postJson('/api/login/verify-otp', ['phone' => $u->phone, 'otp' => '654321'])->status())->not->toBe(200);
});

it('sahi OTP se app me login hota hai', function () {
    [$u] = dukaan('A');
    Http::fake(['*' => Http::response('ok')]);
    $this->postJson('/api/login', ['phone' => $u->phone])->assertOk();
    $this->postJson('/api/login/verify-otp', ['phone' => $u->phone, 'otp' => (string) $u->fresh()->otp])->assertOk()->assertJsonStructure(['token']);
});

it('app se bhi aam user super admin nahi bana sakta', function () {
    [$u, $b] = dukaan('A');
    $mail = uniqid().'@t.co';
    $this->actingAs($u, 'sanctum')->postJson('/api/users/store', ['name' => 'x', 'email' => $mail, 'password' => 'password1', 'password_confirmation' => 'password1', 'businesses' => [$b->id], 'spatie_role' => 'super admin']);
    expect(User::where('email', $mail)->first()?->hasRole('super admin') ?? false)->toBeFalse();
});

it('bina paisa diye poore saal ka plan nahi milta', function () {
    [$u, $b] = dukaan('A');
    $p = yojna('Pro', 5999);
    $this->actingAs($u)->post('/choose-plan', ['plan_id' => $p->id, 'business_id' => $b->id, 'trial' => 1]);
    $up = UserPlan::where('business_id', $b->id)->latest('id')->first();
    expect($up === null || now()->startOfDay()->diffInDays($up->expiry_date) <= 7)->toBeTrue();
});

it('register karte waqt payment_done likh dene se plan nahi milta', function () {
    $type = DB::table('business_types')->insertGetId(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    $p = yojna('Pro', 5999);
    $ph = '98'.random_int(10000000, 99999999);
    $this->withSession(['register_phone_verified' => $ph])->post('/register/store', ['name' => 'Naya', 'phone' => $ph, 'business_skipped' => 1, 'billing_skipped' => 1, 'terms' => 1, 'plan_id' => $p->id, 'payment_done' => 1]);
    $x = User::where('phone', $ph)->first();
    expect($x)->not->toBeNull();
    expect(UserPlan::where('user_id', $x->id)->count())->toBe(0);
});

it('sahi payment par plan milta hai, pehle se plan ho tab bhi', function () {
    [$u, $b] = dukaan('A');
    $p = yojna('Smart', 999, ['show clients', 'show items']);
    UserPlan::create(['business_id' => $b->id, 'user_id' => $u->id, 'plan_id' => $p->id, 'start_date' => now(), 'expiry_date' => now()->addDays(5), 'status' => 'active']);
    razorpay($p, 'order_1', 'pay_1');
    $this->actingAs($u)->post("/plans/{$p->id}/payment/success", ['razorpay_order_id' => 'order_1', 'razorpay_payment_id' => 'pay_1', 'razorpay_signature' => haath('order_1', 'pay_1')])->assertRedirect();
    $a = UserPlan::where('business_id', $b->id)->where('status', 'active')->get();
    expect($a)->toHaveCount(1)->and((int) round(now()->startOfDay()->diffInDays($a[0]->expiry_date)))->toBe(365);
    expect(DB::table('plan_payments')->where('transaction_id', 'pay_1')->count())->toBe(1);
});

it('saste plan ki payment se mehenga plan nahi milta, aur ek payment do baar nahi chalti', function () {
    [$u, $b] = dukaan('A');
    $s = yojna('Basic', 499);
    $m = yojna('Pro', 5999);
    razorpay($s, 'order_2', 'pay_2');
    $d = ['razorpay_order_id' => 'order_2', 'razorpay_payment_id' => 'pay_2', 'razorpay_signature' => haath('order_2', 'pay_2')];
    $this->actingAs($u)->post("/plans/{$m->id}/payment/success", $d);
    expect(UserPlan::where('business_id', $b->id)->where('plan_id', $m->id)->count())->toBe(0);
    $this->actingAs($u)->post("/plans/{$s->id}/payment/success", $d);
    [$v, $c] = dukaan('B');
    $this->actingAs($v)->post("/plans/{$s->id}/payment/success", $d);
    expect(UserPlan::where('business_id', $c->id)->count())->toBe(0);
});

it('do dukaan ka ek hi bill number ho to PDF aapas me nahi badalti', function () {
    Illuminate\Support\Facades\Storage::fake('public');
    [$u, $a] = dukaan('A');
    [$v, $b] = dukaan('B');
    $x = bill($a, 'RV/SL/1');
    $y = bill($b, 'RV/SL/1');
    $this->actingAs($u)->get("/invoices/{$x->id}/view")->assertOk();
    $this->actingAs($v)->get("/invoices/{$y->id}/view")->assertOk();
    $p = DB::table('invoices')->whereIn('id', [$x->id, $y->id])->pluck('pdf_url')->unique();
    expect($p)->toHaveCount(2);
});

it('doosri dukaan ka bill login ke baad bhi nahi khulta', function () {
    [$u] = dukaan('A');
    [, $b] = dukaan('B');
    $this->actingAs($u)->get('/invoices/'.bill($b, 'X-9')->id.'/view')->assertNotFound();
});

it('doosri dukaan ka birthday record nahi hat sakta', function () {
    [$u] = dukaan('A');
    [$v, $b] = dukaan('B');
    $id = DB::table('birthday_records')->insertGetId(['user_id' => $v->id, 'business_id' => $b->id, 'name' => 'R', 'phone' => '9876543210', 'date_of_birth' => '1990-01-01', 'created_at' => now(), 'updated_at' => now()]);
    $this->actingAs($u)->delete("/birthday-records/$id");
    expect(DB::table('birthday_records')->where('id', $id)->exists())->toBeTrue();
});

it('doosre ki API key nahi dikhti', function () {
    [$u] = dukaan('A');
    [$v, $b] = dukaan('B');
    $id = DB::table('api_keys')->insertGetId(['user_id' => $v->id, 'business_id' => $b->id, 'key' => 'GUPTKEY', 'created_at' => now(), 'updated_at' => now()]);
    $this->actingAs($u)->get("/api-keys/$id/edit")->assertDontSee('GUPTKEY');
});

it('bina login bill request ki list nahi milti', function () {
    expect($this->getJson('/api/bill-requests/index/api')->status())->toBeIn([401, 403]);
});

it('aam dukaandaar ke apne page chalte hain', function (string $url) {
    [$u] = dukaan('A');
    DB::table('business_types')->insertOrIgnore(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    expect($this->actingAs($u)->get($url)->status())->toBe(200);
})->with(['/dashboard', '/clients', '/items', '/invoices', '/users', '/businesses', '/business-profile', '/choose-plan', '/purchases', '/units', '/categories', '/bank-accounts/index', '/bill-templates/choose', '/birthday-records', '/installment-reminders']);

it('public page khulte hain', function (string $url) {
    yojna('Smart', 999);
    $this->get($url)->assertOk();
})->with(['/', '/pricing', '/about-us', '/contact-us', '/privacy-policy', '/terms-conditions', '/refund-policy', '/shipping-delivery-policy', '/ad', '/login']);

it('ad wale form se bina email register aur 7 din ka trial chalta hai', function () {
    DB::table('business_types')->insertOrIgnore(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    $type = DB::table('business_types')->value('id');
    $p = yojna('Smart', 999, ['show clients']);
    $ph = '97'.random_int(10000000, 99999999);
    $this->withSession(['register_phone_verified' => $ph])->post('/ad/complete', ['name' => 'Naya', 'phone' => $ph, 'business_name' => 'Nayi Dukaan', 'mobile' => $ph, 'type' => $type, 'gst_enabled' => 0, 'rounding_mode' => 'nearest', 'rounding_step' => 1, 'terms' => 1, 'plan_id' => $p->id, 'trial' => 1])->assertSessionHasNoErrors();
    $x = User::where('phone', $ph)->first();
    expect($x)->not->toBeNull();
    $up = UserPlan::where('user_id', $x->id)->first();
    expect($up?->status)->toBe('trial')->and((int) round(now()->startOfDay()->diffInDays($up->expiry_date)))->toBe(7);
    expect($x->can('show clients'))->toBeTrue();
    // Doosri baar trial nahi
    $this->actingAs($x)->post('/choose-plan', ['plan_id' => $p->id, 'trial' => 1])->assertRedirect(route('plan.payment', $p->id));
});

it('khatam hua plan band hota hai, chalta hua nahi', function () {
    [$u, $b] = dukaan('A');
    [$v, $c] = dukaan('B');
    $p = yojna('Smart', 999, ['show bill requests']);
    foreach ([[$u, $b, -3], [$v, $c, 3]] as [$x, $y, $din]) {
        $x->givePermissionTo('show bill requests');
        UserPlan::create(['business_id' => $y->id, 'user_id' => $x->id, 'plan_id' => $p->id, 'start_date' => now()->subYear(), 'expiry_date' => now()->addDays($din), 'status' => 1]);
    }
    $this->artisan('app:expire-plans')->assertSuccessful();
    expect($u->fresh()->can('show bill requests'))->toBeTrue();
    $this->artisan('app:expire-plans', ['--apply' => true])->assertSuccessful();
    app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    expect($u->fresh()->can('show bill requests'))->toBeFalse()->and($v->fresh()->can('show bill requests'))->toBeTrue();
});

it('admin plan ko band kar sakta hai', function () {
    [$u, $b] = dukaan('A');
    $u->assignRole('super admin');
    $p = yojna('Smart', 999);
    $up = UserPlan::create(['business_id' => $b->id, 'user_id' => $u->id, 'plan_id' => $p->id, 'start_date' => now(), 'expiry_date' => now()->addDays(3), 'status' => 'active']);
    $this->actingAs($u->fresh())->put("/user-plans/{$up->id}", ['business_id' => $b->id, 'plan_id' => $p->id, 'number_of_office' => 1, 'number_of_user' => 1, 'status' => 0])->assertRedirect();
    expect($up->fresh()->status)->toBe('inactive');
});

it('app se payment ke baad plan chalu hota hai', function () {
    [$u, $b] = dukaan('A');
    $p = yojna('Smart', 999);
    razorpay($p, 'order_7', 'pay_7', 99900);
    $this->actingAs($u, 'sanctum')->postJson('/api/plans/payment/verify', ['plan_id' => $p->id, 'razorpay_order_id' => 'order_7', 'razorpay_payment_id' => 'pay_7', 'razorpay_signature' => haath('order_7', 'pay_7')])->assertOk();
    expect(UserPlan::where('business_id', $b->id)->where('status', 'active')->count())->toBe(1);
});

it('cron link token set hote hi bina token band ho jaata hai', function () {
    config(['services.integration.token' => 'lambatoken']);
    $this->get('/api/items1')->assertStatus(401);
    $this->get('/api/items1?token=lambatoken')->assertOk();
});

it('apni dukaan ka staff banana chalta hai', function () {
    [$u, $b] = dukaan('A');
    $mail = uniqid().'@t.co';
    $this->actingAs($u)->post('/users/store', ['name' => 'Ladka', 'email' => $mail, 'phone' => '9000000001', 'password' => 'password1', 'password_confirmation' => 'password1', 'businesses' => [$b->id], 'roles' => ['staff']])->assertRedirect(route('users.index'));
    expect(User::where('email', $mail)->first()->businesses()->pluck('businesses.id')->all())->toBe([$b->id]);
});

it('bhejne wala signed bill link bina login khulta hai', function () {
    Illuminate\Support\Facades\Storage::fake('public');
    [, $b] = dukaan('A');
    $this->get(Illuminate\Support\Facades\URL::signedRoute('invoices.show', ['invoice' => bill($b, 'S-1')->id]))->assertOk();
});

it('website ka lead admin panel me aata hai', function () {
    $this->call('POST', '/website-lead', [], [], [], ['CONTENT_TYPE' => 'text/plain'], json_encode(['phone' => '9876543210', 'shop' => 'Gupta Store', 'type' => 'General store', 'utm_source' => 'meta']))->assertOk()->assertJson(['ok' => true]);
    expect(DB::table('demo_requests')->where('mobile', '9876543210')->where('business_name', 'Gupta Store')->value('message'))->toContain('meta');
    $this->call('POST', '/website-lead', [], [], [], [], json_encode(['phone' => '123']))->assertStatus(422);
});

it('homepage aur pricing par admin panel wale daam aate hain', function () {
    $p = yojna('Smart', 1234);
    $this->get('/')->assertOk()->assertSee('"price":1234', false)->assertDontSee('@endverbatim', false)->assertDontSee('raw_block', false)->assertSee('const CONFIG', false);
    $this->get('/pricing')->assertOk()->assertSee('1,234');
    $this->get('/welcome')->assertRedirect('/');
});

it('pehle payment, phir register: plan mil jaata hai', function () {
    DB::table('business_types')->insertOrIgnore(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    $p = yojna('Smart', 999);
    razorpay($p, 'order_9', 'pay_9');
    $this->post("/plans/{$p->id}/payment/success", ['razorpay_order_id' => 'order_9', 'razorpay_payment_id' => 'pay_9', 'razorpay_signature' => haath('order_9', 'pay_9')])->assertRedirect();
    $ph = '96'.random_int(10000000, 99999999);
    $this->withSession(['register_phone_verified' => $ph])->post('/register/store', ['name' => 'Naya', 'phone' => $ph, 'business_skipped' => 1, 'billing_skipped' => 1, 'terms' => 1, 'plan_id' => $p->id, 'payment_done' => 1]);
    $x = User::where('phone', $ph)->first();
    expect(UserPlan::where('user_id', $x->id)->value('status'))->toBe('active');
});

function dukaanBharo($t, string $ph) { return $t->post('/business-profile', ['_method' => 'PUT', 'name' => 'Sita Store', 'mobile' => $ph, 'type' => DB::table('business_types')->value('id'), 'address' => 'Kanpur', 'state' => 'Uttar Pradesh', 'state_code' => '09', 'pin' => '208024', 'gst_enabled' => 0, 'rounding_mode' => 'nearest', 'rounding_step' => 1, 'invoice_base_prefix' => 'INV']); }

it('ad page: dukaan baad me bharne par bhi trial lagta hai', function () {
    DB::table('business_types')->insertOrIgnore(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    $p = yojna('Smart', 999); $ph = '95'.random_int(10000000, 99999999);
    $this->withSession(['register_phone_verified' => $ph])->post(route('ad.register.complete'), ['name' => 'Sita', 'phone' => $ph, 'plan_id' => $p->id, 'trial' => 1])->assertRedirect(route('business-profile.index'));
    dukaanBharo($this, $ph)->assertSessionHasNoErrors();
    $x = UserPlan::where('user_id', User::where('phone', $ph)->value('id'))->first();
    expect($x?->status)->toBe('trial');
});

it('ad page: payment ke baad logout ho jaye tab bhi paid plan milta hai', function () {
    DB::table('business_types')->insertOrIgnore(['name' => 'Kirana', 'slug' => 'k'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
    $p = yojna('Smart', 999); razorpay($p, 'order_8', 'pay_8'); $ph = '94'.random_int(10000000, 99999999);
    $this->post("/plans/{$p->id}/payment/success", ['razorpay_order_id' => 'order_8', 'razorpay_payment_id' => 'pay_8', 'razorpay_signature' => haath('order_8', 'pay_8')]);
    $this->withSession(['register_phone_verified' => $ph])->post(route('ad.register.complete'), ['name' => 'Gita', 'phone' => $ph, 'plan_id' => $p->id, 'trial' => 0]);
    $u = User::where('phone', $ph)->first();
    $this->flushSession(); $this->actingAs($u);
    dukaanBharo($this, $ph)->assertSessionHasNoErrors();
    dukaanBharo($this, $ph);
    expect(UserPlan::where('user_id', $u->id)->pluck('status')->all())->toBe(['active']);
});

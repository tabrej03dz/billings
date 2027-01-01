<?php

namespace App\Http\Controllers;

use App\Models\Plan;

/** Public website. Daam hamesha admin panel ke Plans se aate hain, taaki do page par do daam na dikhein. */
class WebsiteController extends Controller
{
    private function plans()
    {
        return Plan::query()->where('status', 1)
            ->with(['planFeatures' => fn ($q) => $q->where('is_active', 1)->orderBy('sort_order')])
            ->orderByDesc('is_recommended')->orderBy('sort_order')->orderBy('price')
            ->get();
    }

    public function home()
    {
        // Homepage ke Basic, Smart, Advanced, Pro card isi naam ke plan se jud jaate hain
        $websitePlans = (object) $this->plans()->keyBy(fn ($p) => strtolower(trim($p->name)))->map(fn ($p) => [
            'id'    => $p->id,
            'price' => (float) $p->price,
            'pay'   => route('plan.payment', $p, false),
        ])->all();

        return view('welcome', compact('websitePlans'));
    }

    public function pricing()
    {
        return view('frontend.pages.pricing', ['plans' => $this->plans()]);
    }
}

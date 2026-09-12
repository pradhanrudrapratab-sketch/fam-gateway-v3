<?php

namespace App\Http\Controllers;

use App\Services\LandingPageService;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function show(LandingPageService $cms)
    {
        $settings = $cms->all();

        return view('welcome', [
            'cms' => $settings,
            'navigation' => $cms->navigation(),
            'footerLinks' => $cms->footerLinks(),
            'socialLinks' => $cms->socialLinks(),
        ]);
    }

    public function edit(LandingPageService $cms)
    {
        return view('admin.landing-cms', [
            'cms' => $cms->all(),
        ]);
    }

    public function update(Request $request, LandingPageService $cms)
    {
        $urlRule = ['nullable', 'string', 'max:500'];
        $rules = [
            'header.logo_url' => $urlRule,
            'header.brand_name' => ['required', 'string', 'max:80'],
            'header.badge' => ['required', 'string', 'max:160'],
            'header.cta_text' => ['required', 'string', 'max:60'],
            'header.cta_url' => ['required', 'string', 'max:500'],
            'contact.title' => ['required', 'string', 'max:120'],
            'contact.description' => ['required', 'string', 'max:500'],
            'contact.email' => ['nullable', 'email', 'max:255'],
            'contact.telegram' => $urlRule,
            'contact.instagram' => $urlRule,
            'contact.whatsapp' => $urlRule,
            'contact.other_label' => ['nullable', 'string', 'max:50'],
            'contact.other_url' => $urlRule,
            'footer.text' => ['required', 'string', 'max:200'],
            'footer.copyright' => ['required', 'string', 'max:200'],
        ];

        for ($i = 1; $i <= 4; $i++) {
            $rules["header.nav_{$i}_label"] = ['nullable', 'string', 'max:50'];
            $rules["header.nav_{$i}_url"] = $urlRule;
        }
        for ($i = 1; $i <= 3; $i++) {
            $rules["footer.link_{$i}_label"] = ['nullable', 'string', 'max:50'];
            $rules["footer.link_{$i}_url"] = $urlRule;
            $rules["footer.social_{$i}_label"] = ['nullable', 'string', 'max:50'];
            $rules["footer.social_{$i}_url"] = $urlRule;
        }

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            if (str_ends_with($key, '_url') && $value !== null && $value !== '') {
                if (!preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $value)) {
                    return back()->withErrors([$key => 'URL must start with https://, http://, mailto:, tel:, / or #.'])->withInput();
                }
            }
        }

        $cms->save($data);

        return back()->with('success', 'Landing page content updated and synced to Supabase.');
    }
}

@extends('admin.layout')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <div class="text-xs font-bold text-red-500 uppercase tracking-[0.25em] mb-2">Website Control</div>
            <h1 class="text-4xl font-black text-white tracking-tight">Landing Page CMS</h1>
            <p class="text-slate-400 mt-2 max-w-2xl">Edit the public homepage without touching code. Changes are written to Supabase first and the local Render cache is refreshed automatically.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-white/10 bg-white/5 text-white font-bold hover:bg-white/10">Preview Site ↗</a>
    </div>

    <form method="POST" action="{{ route('admin.landing-page.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-5 text-red-200">
                <div class="font-bold mb-2">Please fix the highlighted fields.</div>
                <ul class="text-sm list-disc pl-5 space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @php
            $input = 'w-full rounded-xl border border-white/10 bg-black/30 text-white placeholder-slate-600 focus:border-red-500 focus:ring-red-500';
            $label = 'block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2';
        @endphp

        <section class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 md:p-8">
            <h2 class="text-xl font-black text-white">Header</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Branding, announcement badge, navigation and the primary call-to-action.</p>
            <div class="grid md:grid-cols-2 gap-5">
                <div><label class="{{ $label }}">Logo URL</label><input name="header.logo_url" value="{{ old('header.logo_url', $cms['header.logo_url']) }}" class="{{ $input }}" placeholder="https://... (optional)"></div>
                <div><label class="{{ $label }}">Brand name</label><input required name="header.brand_name" value="{{ old('header.brand_name', $cms['header.brand_name']) }}" class="{{ $input }}"></div>
                <div class="md:col-span-2"><label class="{{ $label }}">Header / badge text</label><input required name="header.badge" value="{{ old('header.badge', $cms['header.badge']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">CTA text</label><input required name="header.cta_text" value="{{ old('header.cta_text', $cms['header.cta_text']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">CTA URL</label><input required name="header.cta_url" value="{{ old('header.cta_url', $cms['header.cta_url']) }}" class="{{ $input }}"></div>
            </div>
            <div class="mt-7 grid md:grid-cols-2 gap-5">
                @for($i=1; $i<=4; $i++)
                    <div class="rounded-2xl border border-white/5 bg-black/20 p-4">
                        <div class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Navigation {{ $i }}</div>
                        <input name="header.nav_{{ $i }}_label" value="{{ old('header.nav_'.$i.'_label', $cms['header.nav_'.$i.'_label']) }}" class="{{ $input }} mb-3" placeholder="Label">
                        <input name="header.nav_{{ $i }}_url" value="{{ old('header.nav_'.$i.'_url', $cms['header.nav_'.$i.'_url']) }}" class="{{ $input }}" placeholder="URL">
                    </div>
                @endfor
            </div>
        </section>

        <section class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 md:p-8">
            <h2 class="text-xl font-black text-white">Contact</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">These values control the public support/contact section.</p>
            <div class="grid md:grid-cols-2 gap-5">
                <div><label class="{{ $label }}">Title</label><input required name="contact.title" value="{{ old('contact.title', $cms['contact.title']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">Email</label><input type="email" name="contact.email" value="{{ old('contact.email', $cms['contact.email']) }}" class="{{ $input }}" placeholder="support@example.com"></div>
                <div class="md:col-span-2"><label class="{{ $label }}">Description</label><textarea required name="contact.description" rows="3" class="{{ $input }}">{{ old('contact.description', $cms['contact.description']) }}</textarea></div>
                <div><label class="{{ $label }}">Telegram URL</label><input name="contact.telegram" value="{{ old('contact.telegram', $cms['contact.telegram']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">Instagram URL</label><input name="contact.instagram" value="{{ old('contact.instagram', $cms['contact.instagram']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">WhatsApp URL</label><input name="contact.whatsapp" value="{{ old('contact.whatsapp', $cms['contact.whatsapp']) }}" class="{{ $input }}" placeholder="https://wa.me/... (optional)"></div>
                <div><label class="{{ $label }}">Other contact label</label><input name="contact.other_label" value="{{ old('contact.other_label', $cms['contact.other_label']) }}" class="{{ $input }}"></div>
                <div class="md:col-span-2"><label class="{{ $label }}">Other contact URL</label><input name="contact.other_url" value="{{ old('contact.other_url', $cms['contact.other_url']) }}" class="{{ $input }}"></div>
            </div>
        </section>

        <section class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 md:p-8">
            <h2 class="text-xl font-black text-white">Footer</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Footer copy, legal links and social links.</p>
            <div class="grid md:grid-cols-2 gap-5">
                <div><label class="{{ $label }}">Footer text</label><input required name="footer.text" value="{{ old('footer.text', $cms['footer.text']) }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">Copyright</label><input required name="footer.copyright" value="{{ old('footer.copyright', $cms['footer.copyright']) }}" class="{{ $input }}"></div>
            </div>
            <div class="mt-7 grid md:grid-cols-3 gap-5">
                @for($i=1; $i<=3; $i++)
                    <div class="rounded-2xl border border-white/5 bg-black/20 p-4">
                        <div class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Footer Link {{ $i }}</div>
                        <input name="footer.link_{{ $i }}_label" value="{{ old('footer.link_'.$i.'_label', $cms['footer.link_'.$i.'_label']) }}" class="{{ $input }} mb-3" placeholder="Label">
                        <input name="footer.link_{{ $i }}_url" value="{{ old('footer.link_'.$i.'_url', $cms['footer.link_'.$i.'_url']) }}" class="{{ $input }}" placeholder="URL">
                    </div>
                @endfor
            </div>
            <div class="mt-5 grid md:grid-cols-3 gap-5">
                @for($i=1; $i<=3; $i++)
                    <div class="rounded-2xl border border-white/5 bg-black/20 p-4">
                        <div class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Social {{ $i }}</div>
                        <input name="footer.social_{{ $i }}_label" value="{{ old('footer.social_'.$i.'_label', $cms['footer.social_'.$i.'_label']) }}" class="{{ $input }} mb-3" placeholder="Label">
                        <input name="footer.social_{{ $i }}_url" value="{{ old('footer.social_'.$i.'_url', $cms['footer.social_'.$i.'_url']) }}" class="{{ $input }}" placeholder="URL">
                    </div>
                @endfor
            </div>
        </section>

        <div class="sticky bottom-5 flex justify-end">
            <button class="px-7 py-3.5 rounded-2xl bg-red-500 hover:bg-red-400 text-white font-black shadow-2xl shadow-red-500/20 transition">Save Landing Page</button>
        </div>
    </form>
</div>
@endsection

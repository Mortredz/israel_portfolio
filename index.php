<?php
require_once __DIR__ . '/config.php';
$c = getContent($pdo);
function val(array $c, string $key, string $fallback = ''): string {
    return (string)($c[$key] ?? $fallback);
}
function tags(string $value): array {
    return array_filter(array_map('trim', explode(',', $value)));
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e(val($c, 'site_name', 'Portfolio')) ?> | Portfolio & Ventures</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],mono:['Fira Code','monospace']}}}};</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body{font-family:Inter,sans-serif;background:#09090b;color:#fafafa}
::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-track{background:#09090b}::-webkit-scrollbar-thumb{background:#27272a;border-radius:3px}
.tab-content{animation:fadeIn .25s ease-out}@keyframes fadeIn{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
</style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-zinc-200 selection:text-zinc-900">
<header class="sticky top-0 z-50 bg-zinc-950/80 backdrop-blur-md border-b border-zinc-800/80">
<div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
<button onclick="switchTab('home')" class="flex items-center gap-3 text-left group">
<div class="w-8 h-8 rounded-lg bg-zinc-100 text-zinc-950 flex items-center justify-center font-mono font-bold text-xs">ISO</div>
<div class="leading-tight"><span class="block text-sm font-semibold text-zinc-100"><?= e(val($c,'site_name')) ?></span><span class="block text-[11px] font-mono text-zinc-500"><?= e(val($c,'location_short')) ?></span></div>
</button>
<nav class="hidden md:flex items-center gap-1">
<?php foreach (['home'=>'Home','about'=>'About','ventures'=>'Ventures','skills'=>'Skills','contact'=>'Contact'] as $id=>$label): ?>
<button onclick="switchTab('<?= $id ?>')" id="nav-<?= $id ?>" class="nav-btn px-3 py-1.5 rounded-md text-xs font-medium transition-colors <?= $id==='home'?'text-zinc-100 bg-zinc-800/80':'text-zinc-400 hover:text-zinc-100' ?>"><?= $label ?></button>
<?php endforeach; ?>
</nav>
<div class="flex items-center gap-3"><button onclick="switchTab('contact')" class="hidden sm:inline-flex px-3.5 py-1.5 rounded-md text-xs font-medium bg-zinc-100 text-zinc-950 hover:bg-zinc-200">Get in Touch</button><button onclick="toggleMobileMenu()" class="md:hidden p-2 text-zinc-400" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button></div>
</div>
<div id="mobile-menu" class="hidden md:hidden border-t border-zinc-800 bg-zinc-950 px-6 py-3 space-y-1">
<?php foreach (['home'=>'Home','about'=>'About','ventures'=>'Ventures','skills'=>'Skills','contact'=>'Contact'] as $id=>$label): ?><button onclick="switchTab('<?= $id ?>');toggleMobileMenu()" class="block w-full text-left px-3 py-2 rounded-md text-xs text-zinc-300 hover:bg-zinc-900"><?= $label ?></button><?php endforeach; ?>
</div>
</header>

<main class="flex-grow max-w-5xl mx-auto px-6 py-12 md:py-16 w-full">
<section id="tab-home" class="tab-content space-y-16">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
<div class="lg:col-span-7 space-y-6">
<div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-zinc-900 border border-zinc-800 text-zinc-400 text-[11px] font-mono"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><?= e(val($c,'hero_badge')) ?></div>
<h1 class="text-4xl sm:text-5xl font-semibold tracking-tight text-zinc-100 leading-[1.15]"><?= e(val($c,'hero_title')) ?></h1>
<p class="text-zinc-400 text-base leading-relaxed max-w-xl">I'm <span class="text-zinc-100 font-medium"><?= e(val($c,'site_name')) ?></span>, <?= e(val($c,'hero_intro')) ?></p>
<div class="flex flex-wrap gap-3 pt-2"><button onclick="switchTab('ventures')" class="px-5 py-2.5 rounded-md bg-zinc-100 hover:bg-zinc-200 text-zinc-950 font-medium text-xs">Explore Ventures</button><button onclick="switchTab('about')" class="px-5 py-2.5 rounded-md border border-zinc-800 text-zinc-300 text-xs">About My Background</button></div>
</div>
<div class="lg:col-span-5"><div class="rounded-xl bg-zinc-900/50 border border-zinc-800 p-6 font-mono text-xs space-y-4">
<div class="flex justify-between pb-3 border-b border-zinc-800/80"><span class="text-zinc-500">profile.snapshot</span><span class="text-emerald-500">● ACTIVE</span></div>
<?php foreach (['Venture'=>'snapshot_venture','Logistics'=>'snapshot_logistics','English'=>'snapshot_english','Coursework'=>'snapshot_coursework'] as $label=>$key): ?><div class="flex justify-between gap-4"><span class="text-zinc-500"><?= e($label) ?></span><span class="text-zinc-200 text-right"><?= e(val($c,$key)) ?></span></div><?php endforeach; ?>
<div class="pt-3 border-t border-zinc-800/80 text-[11px] text-zinc-500 flex justify-between"><span><?= e(val($c,'location_short')) ?></span><span>Age <?= e(val($c,'age')) ?></span></div>
</div></div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-zinc-800/80 border border-zinc-800/80 rounded-xl overflow-hidden">
<?php $icons=['fa-shop','fa-truck-fast','fa-gamepad','fa-language']; for($i=1;$i<=4;$i++): ?>
<div class="bg-zinc-950 p-6 space-y-2.5 hover:bg-zinc-900/50"><i class="fa-solid <?= $icons[$i-1] ?> text-zinc-400 text-sm"></i><h3 class="text-sm font-medium text-zinc-100"><?= e(val($c,"highlight{$i}_title")) ?></h3><p class="text-zinc-500 text-xs leading-relaxed"><?= e(val($c,"highlight{$i}_text")) ?></p></div>
<?php endfor; ?>
</div>
</section>

<section id="tab-about" class="tab-content hidden space-y-10">
<div class="space-y-2 border-b border-zinc-800/80 pb-6"><h2 class="text-2xl font-semibold">About & Background</h2><p class="text-zinc-500 text-sm"><?= e(val($c,'about_subtitle')) ?></p></div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<?php $icons=['fa-shop','fa-truck-fast','fa-graduation-cap']; for($i=1;$i<=3;$i++): ?>
<div class="rounded-xl bg-zinc-900/40 border border-zinc-800/80 p-6 space-y-4"><i class="fa-solid <?= $icons[$i-1] ?> text-zinc-400"></i><h3 class="text-base font-medium"><?= e(val($c,"about{$i}_title")) ?></h3><p class="text-zinc-400 text-xs leading-relaxed"><?= e(val($c,"about{$i}_text")) ?></p><div class="flex flex-wrap gap-1.5 pt-1"><?php foreach(tags(val($c,"about{$i}_tags")) as $tag): ?><span class="px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 text-zinc-400 text-[11px] font-mono"><?= e($tag) ?></span><?php endforeach; ?></div></div>
<?php endfor; ?>
</div>
<div class="rounded-xl bg-zinc-900/40 border border-zinc-800/80 p-6 sm:p-8 space-y-6"><div><h3 class="text-base font-medium"><?= e(val($c,'community_title')) ?></h3><p class="text-xs text-zinc-500 mt-1"><?= e(val($c,'community_subtitle')) ?></p></div><div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2 border-t border-zinc-800/80">
<?php for($i=1;$i<=3;$i++): ?><div class="space-y-1.5"><div class="text-zinc-200 font-medium text-xs"><?= e(val($c,"community{$i}_title")) ?></div><p class="text-xs text-zinc-500 leading-relaxed"><?= e(val($c,"community{$i}_text")) ?></p></div><?php endfor; ?>
</div></div>
</section>

<section id="tab-ventures" class="tab-content hidden space-y-10">
<div class="space-y-2 border-b border-zinc-800/80 pb-6"><h2 class="text-2xl font-semibold">Projects & Ventures</h2><p class="text-zinc-500 text-sm"><?= e(val($c,'ventures_subtitle')) ?></p></div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<?php $icons=['fa-shop','fa-truck-fast','fa-motorcycle','fa-laptop-code']; for($i=1;$i<=4;$i++): ?>
<div class="rounded-xl bg-zinc-900/40 border border-zinc-800/80 hover:border-zinc-700 p-6 flex flex-col justify-between gap-6"><div class="space-y-3"><div class="flex items-center justify-between"><i class="fa-solid <?= $icons[$i-1] ?> text-zinc-400"></i><span class="text-[11px] font-mono text-zinc-400"><?= e(val($c,"venture{$i}_status")) ?></span></div><h3 class="text-base font-medium"><?= e(val($c,"venture{$i}_title")) ?></h3><p class="text-zinc-400 text-xs leading-relaxed"><?= e(val($c,"venture{$i}_text")) ?></p></div><div class="flex flex-wrap gap-1.5 pt-4 border-t border-zinc-800/80"><?php foreach(tags(val($c,"venture{$i}_tags")) as $tag): ?><span class="px-2 py-0.5 rounded bg-zinc-900 border border-zinc-800 text-zinc-400 text-[11px] font-mono"><?= e($tag) ?></span><?php endforeach; ?></div></div>
<?php endfor; ?>
</div>
</section>

<section id="tab-skills" class="tab-content hidden space-y-10">
<div class="space-y-2 border-b border-zinc-800/80 pb-6"><h2 class="text-2xl font-semibold">Skills & Interests</h2><p class="text-zinc-500 text-sm"><?= e(val($c,'skills_subtitle')) ?></p></div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php $icons=['fa-briefcase','fa-truck','fa-language']; for($i=1;$i<=3;$i++): ?><div class="rounded-xl bg-zinc-900/40 border border-zinc-800/80 p-6 space-y-4"><h3 class="text-sm font-medium flex items-center gap-2"><i class="fa-solid <?= $icons[$i-1] ?> text-zinc-500 text-xs"></i><?= e(val($c,"skill{$i}_title")) ?></h3><div class="flex flex-wrap gap-2"><?php foreach(tags(val($c,"skill{$i}_tags")) as $tag): ?><span class="px-2.5 py-1 rounded bg-zinc-900 border border-zinc-800 text-xs text-zinc-300 font-mono"><?= e($tag) ?></span><?php endforeach; ?></div></div><?php endfor; ?>
</div>
</section>

<section id="tab-contact" class="tab-content hidden space-y-10">
<div class="space-y-2 border-b border-zinc-800/80 pb-6"><h2 class="text-2xl font-semibold">Contact</h2><p class="text-zinc-500 text-sm"><?= e(val($c,'contact_subtitle')) ?></p></div>
<div class="max-w-lg"><div class="rounded-xl bg-zinc-900/40 border border-zinc-800/80 p-6 space-y-4">
<div class="flex items-center justify-between text-xs"><span class="text-zinc-500 font-mono">Location</span><span class="text-zinc-200"><?= e(val($c,'contact_location')) ?></span></div>
<div class="flex items-center justify-between text-xs border-t border-zinc-800/80 pt-4"><span class="text-zinc-500 font-mono">Status</span><span class="text-emerald-500"><?= e(val($c,'contact_status')) ?></span></div>
<div class="flex items-center justify-between text-xs border-t border-zinc-800/80 pt-4"><span class="text-zinc-500 font-mono">Profiles</span><div class="flex gap-4 text-zinc-400"><a href="<?= e(val($c,'linkedin_url','#')) ?>" target="_blank" rel="noopener" class="hover:text-zinc-100">LinkedIn</a><a href="<?= e(val($c,'jobstreet_url','#')) ?>" target="_blank" rel="noopener" class="hover:text-zinc-100">JobStreet</a></div></div>
</div></div>
</section>
</main>
<footer class="border-t border-zinc-800/80 py-6 mt-auto"><div class="max-w-5xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-500"><span>© <?= date('Y') ?> <?= e(val($c,'site_name')) ?></span><span class="font-mono"><?= e(val($c,'footer_text')) ?></span></div></footer>
<script>
function switchTab(tabId){document.querySelectorAll('.tab-content').forEach(el=>el.classList.add('hidden'));const active=document.getElementById('tab-'+tabId);if(active)active.classList.remove('hidden');document.querySelectorAll('.nav-btn').forEach(btn=>{btn.classList.remove('text-zinc-100','bg-zinc-800/80');btn.classList.add('text-zinc-400')});const btn=document.getElementById('nav-'+tabId);if(btn){btn.classList.remove('text-zinc-400');btn.classList.add('text-zinc-100','bg-zinc-800/80')}window.scrollTo({top:0,behavior:'smooth'})}
function toggleMobileMenu(){document.getElementById('mobile-menu').classList.toggle('hidden')}
</script>
</body></html>

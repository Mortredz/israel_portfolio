<?php
require_once __DIR__ . '/config.php';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: admin.php');
    exit;
}

$error = '';
$success = '';

if (empty($_SESSION['admin_id']) && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    verifyCsrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

if (!empty($_SESSION['admin_id']) && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_content') {
    verifyCsrf();
    $stmt = $pdo->prepare('UPDATE site_content SET content_value = ? WHERE content_key = ?');
    foreach ($_POST['content'] ?? [] as $key => $value) {
        if (is_string($key) && is_string($value) && preg_match('/^[a-z0-9_]+$/', $key)) {
            $stmt->execute([trim($value), $key]);
        }
    }
    $success = 'Your portfolio content has been saved.';
}

if (!empty($_SESSION['admin_id']) && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    verifyCsrf();
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($current, $row['password_hash'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 10) {
        $error = 'New password must be at least 10 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $update = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
        $update->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        $success = 'Password changed successfully.';
    }
}

$groups = [
    'Header & Home' => ['site_name','location_short','hero_badge','hero_title','hero_intro','age','snapshot_venture','snapshot_logistics','snapshot_english','snapshot_coursework'],
    'Home Highlights' => ['highlight1_title','highlight1_text','highlight2_title','highlight2_text','highlight3_title','highlight3_text','highlight4_title','highlight4_text'],
    'About Section' => ['about_subtitle','about1_title','about1_text','about1_tags','about2_title','about2_text','about2_tags','about3_title','about3_text','about3_tags','community_title','community_subtitle','community1_title','community1_text','community2_title','community2_text','community3_title','community3_text'],
    'Ventures Section' => ['ventures_subtitle','venture1_title','venture1_status','venture1_text','venture1_tags','venture2_title','venture2_status','venture2_text','venture2_tags','venture3_title','venture3_status','venture3_text','venture3_tags','venture4_title','venture4_status','venture4_text','venture4_tags'],
    'Skills Section' => ['skills_subtitle','skill1_title','skill1_tags','skill2_title','skill2_tags','skill3_title','skill3_tags'],
    'Contact & Footer' => ['contact_subtitle','contact_location','contact_status','linkedin_url','jobstreet_url','footer_text'],
];
$labels = [
    'site_name'=>'Your name / site name','location_short'=>'Short location','hero_badge'=>'Home badge','hero_title'=>'Main headline','hero_intro'=>'Introduction paragraph','age'=>'Age shown in snapshot',
    'about1_tags'=>'About card 1 tags (comma separated)','about2_tags'=>'About card 2 tags (comma separated)','about3_tags'=>'About card 3 tags (comma separated)',
    'venture1_tags'=>'Venture 1 tags (comma separated)','venture2_tags'=>'Venture 2 tags (comma separated)','venture3_tags'=>'Venture 3 tags (comma separated)','venture4_tags'=>'Venture 4 tags (comma separated)',
    'skill1_tags'=>'Skill group 1 tags (comma separated)','skill2_tags'=>'Skill group 2 tags (comma separated)','skill3_tags'=>'Skill group 3 tags (comma separated)',
    'linkedin_url'=>'LinkedIn profile URL','jobstreet_url'=>'JobStreet profile URL',
];
$values = getContent($pdo);
function fieldLabel(string $key, array $labels): string {
    return $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portfolio Admin</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">
<div class="max-w-5xl mx-auto px-5 py-10">
<?php if (empty($_SESSION['admin_id'])): ?>
<div class="max-w-md mx-auto mt-16 bg-zinc-900 border border-zinc-800 rounded-2xl p-8">
<h1 class="text-2xl font-semibold">Portfolio Admin</h1><p class="text-zinc-400 text-sm mt-2 mb-6">Sign in to manage your website content.</p>
<?php if($error): ?><p class="bg-red-950 text-red-300 p-3 rounded-lg text-sm mb-4"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="space-y-4"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="login">
<label class="block text-sm">Username<input name="username" required autocomplete="username" class="mt-1 w-full bg-zinc-950 border border-zinc-700 rounded-lg p-3"></label>
<label class="block text-sm">Password<input type="password" name="password" required autocomplete="current-password" class="mt-1 w-full bg-zinc-950 border border-zinc-700 rounded-lg p-3"></label>
<button class="w-full bg-white text-black font-semibold rounded-lg p-3">Sign in</button></form>
<p class="text-xs text-zinc-500 mt-5">After first setup, change the default password immediately.</p><a class="inline-block mt-5 text-sm text-zinc-400 underline" href="index.php">View portfolio</a>
</div>
<?php else: ?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8"><div><p class="text-xs uppercase tracking-widest text-zinc-500">Content management</p><h1 class="text-3xl font-semibold mt-1">Portfolio Admin</h1><p class="text-zinc-400 text-sm mt-1">Signed in as <?= e((string)$_SESSION['admin_username']) ?></p></div><div class="flex gap-3"><a href="index.php" target="_blank" class="border border-zinc-700 rounded-lg px-4 py-2 text-sm">View website ↗</a><a href="admin.php?logout=1" class="border border-zinc-700 rounded-lg px-4 py-2 text-sm">Log out</a></div></div>
<?php if($success): ?><p class="bg-emerald-950 border border-emerald-900 text-emerald-300 rounded-lg p-3 mb-5"><?= e($success) ?></p><?php endif; ?>
<?php if($error): ?><p class="bg-red-950 border border-red-900 text-red-300 rounded-lg p-3 mb-5"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="space-y-6"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="save_content">
<?php foreach($groups as $group=>$keys): ?><section class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6"><h2 class="text-lg font-semibold mb-5"><?= e($group) ?></h2><div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<?php foreach($keys as $key): $value=(string)($values[$key]??''); $long = str_ends_with($key,'_text') || in_array($key,['hero_intro','hero_title','about_subtitle','ventures_subtitle','skills_subtitle','contact_subtitle','community_subtitle'],true); ?>
<label class="block text-sm text-zinc-300 <?= $long?'md:col-span-2':'' ?>"><?= e(fieldLabel($key,$labels)) ?>
<?php if($long): ?><textarea name="content[<?= e($key) ?>]" rows="<?= $key==='hero_intro'?4:3 ?>" class="mt-1 w-full bg-zinc-950 border border-zinc-700 focus:border-zinc-400 outline-none rounded-lg p-3 text-sm"><?= e($value) ?></textarea>
<?php else: ?><input name="content[<?= e($key) ?>]" value="<?= e($value) ?>" class="mt-1 w-full bg-zinc-950 border border-zinc-700 focus:border-zinc-400 outline-none rounded-lg p-3 text-sm"><?php endif; ?>
</label><?php endforeach; ?></div></section><?php endforeach; ?>
<div class="sticky bottom-4"><button class="w-full sm:w-auto bg-white text-black font-semibold rounded-lg px-8 py-3 shadow-xl">Save all website changes</button></div>
</form>
<section class="mt-10 bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6"><h2 class="text-lg font-semibold mb-4">Change admin password</h2><form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-3"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="change_password"><input type="password" name="current_password" required placeholder="Current password" class="bg-zinc-950 border border-zinc-700 rounded-lg p-3 text-sm"><input type="password" name="new_password" required minlength="10" placeholder="New password (10+ characters)" class="bg-zinc-950 border border-zinc-700 rounded-lg p-3 text-sm"><input type="password" name="confirm_password" required minlength="10" placeholder="Confirm new password" class="bg-zinc-950 border border-zinc-700 rounded-lg p-3 text-sm"><button class="md:col-span-3 bg-zinc-700 hover:bg-zinc-600 rounded-lg p-3 text-sm">Update password</button></form></section>
<?php endif; ?>
</div></body></html>

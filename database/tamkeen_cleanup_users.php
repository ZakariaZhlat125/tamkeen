<?php
// Remove real people's data from the `tamkeen` demo copy and add a demo admin. Never run on ejaabi_ejabie.
$db = 'tamkeen';
$pdo = new PDO("mysql:host=127.0.0.1;dbname=$db;charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== 'tamkeen') exit("wrong db\n");
$domain = 'tamkeen-training.com';
$exists = fn($t) => (bool)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$db' AND TABLE_NAME=" . $pdo->quote($t))->fetchColumn();

// 1) Personal / transactional tables: emptied completely.
$wipe = ['orders', 'order_items', 'sales', 'accounting', 'cart', 'certificates', 'contacts', 'course_learning',
    'course_learning_last_views', 'favorites', 'follows', 'event_registrations', 'form_submissions', 'form_submission_items',
    'group_users', 'newsletters', 'noticeboards_status', 'notifications', 'notifications_status', 'offline_payments',
    'password_resets', 'product_orders', 'product_reviews', 'purchase_notification_histories', 'quizzes_results',
    'rewards_accounting', 'service_requests', 'supports', 'support_conversations', 'teacher_form', 'users_cookie_security',
    'user_login_histories', 'user_firebase_sessions', 'webinar_reviews', 'users_badges', 'users_registration_packages',
    'affiliates', 'affiliates_codes', 'ai_contents', 'become_instructors', 'users_metas', 'verifications', 'waitlists',
    'forum_topic_posts', 'forum_topic_likes', 'forum_topic_bookmarks', 'forum_topic_reports', 'forum_topic_attachments',
    'forum_topics', 'forum_featured_topics', 'forum_recommended_topic_items', 'comments', 'comments_reports', 'rating',
    'purchases', 'payouts', 'installment_orders', 'installment_reminders', 'selected_installments', 'reserve_meetings',
    'gifts', 'delete_account_requests', 'content_delete_requests', 'scorm_sessions', 'session_reminds', 'subscribe_uses',
    'subscribe_reminds', 'webinar_assignment_history', 'webinar_assignment_history_messages', 'webinar_reports',
    'course_forums', 'course_forum_answers', 'course_personal_notes', 'course_noticeboard_status', 'users_manual_purchase',
    'user_selected_banks', 'user_commissions', 'user_form_fields', 'discount_users', 'ticket_users', 'upcoming_course_followers',
    'upcoming_course_reports', 'users_zoom_api', 'failed_jobs', 'jobs'];
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
foreach ($wipe as $t) {
    if (!$exists($t)) continue;
    $n = $pdo->exec("DELETE FROM `$t`");
    if ($n) echo str_pad($t, 40) . " deleted $n\n";
}

// 2) Users still referenced by remaining content (courses, files, quizzes, blog...) are kept but anonymised.
$refCols = $pdo->query("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='$db'
    AND TABLE_NAME<>'users' AND COLUMN_NAME IN ('user_id','creator_id','teacher_id','buyer_id','seller_id','organ_id',
    'student_id','instructor_id','sender_id','receiver_id','owner_id','author_id','manager_id','affiliate_user_id','referred_user_id')")
    ->fetchAll(PDO::FETCH_NUM);
$keep = [];
foreach ($refCols as [$t, $c]) {
    foreach ($pdo->query("SELECT DISTINCT `$c` FROM `$t` WHERE `$c` IS NOT NULL AND `$c`<>0")->fetchAll(PDO::FETCH_COLUMN) as $id) $keep[(int)$id] = true;
}
if ($keep) { // organisations of kept users
    foreach ($pdo->query("SELECT DISTINCT organ_id FROM users WHERE organ_id IS NOT NULL AND id IN (" . implode(',', array_keys($keep)) . ")")->fetchAll(PDO::FETCH_COLUMN) as $id) $keep[(int)$id] = true;
}

// 3) Demo admin: cloned from an existing admin row so every column has a sane value.
$tpl = $pdo->query("SELECT * FROM users WHERE role_name='admin' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$pass = 'Tamkeen@' . random_int(100000, 999999);
unset($tpl['id']);
$tpl = array_merge($tpl, ['full_name' => 'مدير تجريبي', 'email' => "admin@$domain", 'mobile' => null,
    'password' => password_hash($pass, PASSWORD_BCRYPT), 'google_id' => null, 'facebook_id' => null, 'remember_token' => null,
    'avatar' => null, 'cover_img' => null, 'bio' => null, 'about' => null, 'headline' => null, 'address' => null, 'location' => null,
    'identity_scan' => null, 'certificate' => null, 'logged_count' => 0, 'verified' => 1, 'status' => 'active', 'ban' => 0,
    'organ_id' => null, 'created_at' => time(), 'updated_at' => time(), 'deleted_at' => null]);

// 4) Delete everyone else, anonymise the kept ones.
$all = $pdo->query("SELECT id, role_name FROM users")->fetchAll(PDO::FETCH_KEY_PAIR);
$del = array_diff(array_keys($all), array_keys($keep));
if ($del) $pdo->exec("DELETE FROM users WHERE id IN (" . implode(',', $del) . ")");
echo "users deleted: " . count($del) . "\n";
$labels = ['organization' => 'جهة تدريبية تجريبية', 'admin' => 'مشرف تجريبي', 'user' => 'متدرب تجريبي'];
$i = 0;
$upd = $pdo->prepare("UPDATE users SET full_name=?, email=?, mobile=NULL, password=?, google_id=NULL, facebook_id=NULL,
    remember_token=NULL, avatar=NULL, cover_img=NULL, bio=NULL, about=NULL, headline=NULL, address=NULL, location=NULL,
    identity_scan=NULL, certificate=NULL, logged_count=0 WHERE id=?");
foreach (array_keys($keep) as $id) {
    if (!isset($all[$id])) continue;
    $i++;
    $upd->execute([($labels[$all[$id]] ?? 'مدرب تجريبي') . " $i", "demo$i@$domain", password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT), $id]);
}
echo "users anonymised: $i\n";

$cols = array_keys($tpl);
$pdo->prepare("INSERT INTO users (`" . implode('`,`', $cols) . "`) VALUES (" . implode(',', array_fill(0, count($cols), '?')) . ")")
    ->execute(array_values($tpl));
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
echo "demo admin: admin@$domain / $pass\n";

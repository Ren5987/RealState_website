<?php
// Expects: $pdo, $user, $sidebarPath (path to include for the left sidebar) already set by caller.

// Mark conversation as read + get active partner
$activeId = (int)($_GET['to'] ?? 0);
$propertyId = (int)($_GET['property_id'] ?? 0);

// If starting a new conversation from a listing and no messages exist yet, that's fine -
// the conversation list below is built purely from users that appear in `messages`.
$convStmt = $pdo->prepare("
    SELECT u.id, u.name, u.role,
           (SELECT message FROM messages m2 WHERE (m2.sender_id=u.id AND m2.receiver_id=:uid) OR (m2.sender_id=:uid AND m2.receiver_id=u.id) ORDER BY m2.created_at DESC LIMIT 1) AS last_message,
           (SELECT created_at FROM messages m3 WHERE (m3.sender_id=u.id AND m3.receiver_id=:uid) OR (m3.sender_id=:uid AND m3.receiver_id=u.id) ORDER BY m3.created_at DESC LIMIT 1) AS last_time,
           (SELECT COUNT(*) FROM messages m4 WHERE m4.sender_id=u.id AND m4.receiver_id=:uid AND m4.is_read=0) AS unread
    FROM users u
    WHERE u.id IN (
        SELECT sender_id FROM messages WHERE receiver_id = :uid
        UNION
        SELECT receiver_id FROM messages WHERE sender_id = :uid
    )
    ORDER BY last_time DESC
");
$convStmt->execute(['uid' => $user['id']]);
$conversations = $convStmt->fetchAll();

// If ?to= points to someone not yet in the list (new conversation), prepend them
if ($activeId && !in_array($activeId, array_column($conversations, 'id'))) {
    $u2 = $pdo->prepare("SELECT id, name, role FROM users WHERE id = ?");
    $u2->execute([$activeId]);
    $newPartner = $u2->fetch();
    if ($newPartner) {
        $newPartner['last_message'] = null; $newPartner['last_time'] = null; $newPartner['unread'] = 0;
        array_unshift($conversations, $newPartner);
    }
}

if (!$activeId && !empty($conversations)) $activeId = $conversations[0]['id'];

$activePartner = null;
$thread = [];
if ($activeId) {
    foreach ($conversations as $c) if ($c['id'] == $activeId) $activePartner = $c;
    if (!$activePartner) {
        $u2 = $pdo->prepare("SELECT id, name, role FROM users WHERE id = ?");
        $u2->execute([$activeId]);
        $activePartner = $u2->fetch();
    }
    $threadStmt = $pdo->prepare("SELECT * FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY created_at ASC");
    $threadStmt->execute([$user['id'], $activeId, $activeId, $user['id']]);
    $thread = $threadStmt->fetchAll();

    // mark as read
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?")->execute([$activeId, $user['id']]);
}
?>
<div class="container py-4">
  <div class="row">
    <div class="col-lg-3 mb-4"><?php include $sidebarPath; ?></div>
    <div class="col-lg-9">
      <h4 class="fw-bold mb-4">Messages</h4>
      <div class="row g-0 dashboard-sidebar p-0 overflow-hidden" style="border-radius:14px;">
        <div class="col-md-4 border-end" style="max-height:520px; overflow-y:auto;">
          <?php if (empty($conversations)): ?>
            <p class="text-muted small p-3">No conversations yet.</p>
          <?php else: foreach ($conversations as $c): ?>
            <a href="?to=<?= $c['id'] ?>" class="d-block p-3 text-decoration-none text-dark border-bottom <?= $c['id'] == $activeId ? 'bg-light' : '' ?>">
              <div class="d-flex justify-content-between">
                <strong class="small"><?= clean($c['name']) ?> <span class="badge bg-light text-muted border fw-normal"><?= ucfirst($c['role']) ?></span></strong>
                <?php if ($c['unread'] > 0): ?><span class="badge bg-danger rounded-pill"><?= $c['unread'] ?></span><?php endif; ?>
              </div>
              <p class="small text-muted mb-0 text-truncate"><?= $c['last_message'] ? clean($c['last_message']) : 'Start a conversation' ?></p>
            </a>
          <?php endforeach; endif; ?>
        </div>
        <div class="col-md-8 d-flex flex-column" style="height:520px;">
          <?php if ($activePartner): ?>
            <div class="p-3 border-bottom">
              <strong><?= clean($activePartner['name']) ?></strong>
              <span class="badge bg-light text-muted border"><?= ucfirst($activePartner['role']) ?></span>
            </div>
            <div class="p-3 flex-grow-1" style="overflow-y:auto;" id="chatBox">
              <?php foreach ($thread as $m): ?>
                <div class="chat-bubble <?= $m['sender_id'] == $user['id'] ? 'mine' : 'theirs' ?>">
                  <?= nl2br(clean($m['message'])) ?>
                  <div class="small opacity-75 mt-1" style="font-size:.68rem;"><?= time_ago($m['created_at']) ?></div>
                </div>
              <?php endforeach; ?>
              <?php if (empty($thread)): ?><p class="text-muted small text-center mt-4">No messages yet. Say hello!</p><?php endif; ?>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/send-message.php" class="p-3 border-top d-flex gap-2">
              <input type="hidden" name="receiver_id" value="<?= $activePartner['id'] ?>">
              <input type="hidden" name="property_id" value="<?= $propertyId ?>">
              <input type="hidden" name="redirect_to" value="<?= clean($_SERVER['PHP_SELF']) ?>?to=<?= $activePartner['id'] ?>">
              <input type="text" name="message" class="form-control" placeholder="Type a message..." required autocomplete="off">
              <button class="btn btn-brand"><i class="bi bi-send"></i></button>
            </form>
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center h-100 text-muted small">Select a conversation to start messaging.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

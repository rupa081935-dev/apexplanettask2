<?php
require_once 'config/database.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>All Posts</h2>

<?php if (empty($posts)): ?>
    <p>No posts yet.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <h2><a href="view.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
            <div class="post-meta">
                By <?php echo htmlspecialchars($post['username']); ?> on <?php echo $post['created_at']; ?>
            </div>
            <p><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))) . '...'; ?></p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
                <a href="edit.php?id=<?php echo $post['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
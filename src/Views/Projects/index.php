<?php use App\Support\View; ?>
<?php $editing = $editing ?? null; ?>
<?php $projects = $projects ?? []; ?>

<?php if (!empty($flash)): ?>
  <div class="flash <?= View::e($flash['type']) ?>">
    <?= View::e($flash['message']) ?>
  </div>
<?php endif; ?>

<section class="stats">
  <div class="stat"><div class="num"><?= (int)(($counts['total'] ?? 0))     ?></div>Total</div>
  <div class="stat"><div class="num"><?= (int)($counts['active'] ?? 0)    ?></div>Active</div>
  <div class="stat"><div class="num"><?= (int)($counts['completed'] ?? 0) ?></div>Completed</div>
  <div class="stat"><div class="num"><?= (int)($counts['pending'] ?? 0)   ?></div>Pending</div>
</section>

<section class="card">
  <h2><?= $editing ? 'Edit project #' . (int)$editing['id'] : 'Add project' ?></h2>

  <?php if (!empty($errors)): ?>
    <ul class="errors">
      <?php foreach ($errors as $e): ?><li><?= View::e($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="save">
    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
    <?php endif; ?>

    <label>Title
      <input name="title" required minlength="3"
             value="<?= View::e($old['title'] ?? $editing['title'] ?? '') ?>">
    </label>

    <label>Student
      <input name="student" required minlength="3"
             value="<?= View::e($old['student'] ?? $editing['student'] ?? '') ?>">
    </label>

    <label>Status
      <?php $cur = $old['status'] ?? $editing['status'] ?? 'pending'; ?>
      <select name="status">
        <?php foreach (['pending','active','completed'] as $s): ?>
          <option value="<?= $s ?>" <?= $cur === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Description
      <textarea name="description" rows="3" required minlength="10"><?= View::e($old['description'] ?? $editing['description'] ?? '') ?></textarea>
    </label>

    <div class="actions">
      <button class="btn primary"><?= $editing ? 'Save changes' : 'Add project' ?></button>
      <?php if ($editing): ?>
        <a href="./" class="btn ghost">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<section class="card">
  <h2>Projects <small>(<?= count($projects) ?>)</small></h2>

  <input id="live-search" type="search" placeholder="Filter by title or student…">

  <?php if (!$projects): ?>
    <p class="muted">No projects yet.</p>
  <?php else: ?>
    <table id="project-table">
      <thead>
        <tr><th>Title</th><th>Student</th><th>Status</th><th>Description</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($projects as $p): ?>
          <tr data-title="<?= View::e(strtolower($p['title'])) ?>"
              data-student="<?= View::e(strtolower($p['student'])) ?>">
            <td><?= View::e($p['title']) ?></td>
            <td><?= View::e($p['student']) ?></td>
            <td><span class="badge <?= View::e($p['status']) ?>"><?= View::e($p['status']) ?></span></td>
            <td><?= View::e($p['description']) ?></td>
            <td class="row-actions">
              <a class="btn small ghost" href="?edit=<?= (int)$p['id'] ?>">Edit</a>
              <form method="post" action="delete" class="delete-form"
                    data-title="<?= View::e($p['title']) ?>">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn small danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
<?php

/**
 * @var \CodeIgniter\Pager\PagerRenderer $pager
 */
?>

<?php $pager->setSurroundCount(2); ?>

<nav aria-label="Page Navigation">
  <ul class="pagination justify-content-end mt-4">

    <!-- Previous -->
    <?php if ($pager->hasPreviousPage()): ?>
      <li class="page-item">
        <a class="page-link"
          href="<?= esc($pager->getPreviousPage()) ?>">
          Previous
        </a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link">Previous</span>
      </li>
    <?php endif; ?>

    <!-- Số trang -->
    <?php foreach ($pager->links() as $link): ?>
      <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= esc($link['uri']) ?>">
          <?= esc((string) $link['title']) ?>
        </a>
      </li>
    <?php endforeach; ?>

    <!-- Next -->
    <?php if ($pager->hasNextPage()): ?>
      <li class="page-item">
        <a class="page-link"
          href="<?= esc($pager->getNextPage()) ?>">
          Next
        </a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link">Next</span>
      </li>
    <?php endif; ?>

  </ul>
</nav>
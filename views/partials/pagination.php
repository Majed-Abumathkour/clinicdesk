<?php if (isset($paginator) && $paginator->totalPages() > 1): ?>
<nav>
  <ul class="pagination">
    <li class="page-item <?= $paginator->hasPrev() ? '' : 'disabled' ?>">
      <a class="page-link" href="<?= e($baseUrl . '&p=' . $paginator->prevPage()) ?>">Previous</a>
    </li>
    <li class="page-item disabled"><span class="page-link">Page <?= e((string) $paginator->currentPage()) ?> / <?= e((string) $paginator->totalPages()) ?></span></li>
    <li class="page-item <?= $paginator->hasNext() ? '' : 'disabled' ?>">
      <a class="page-link" href="<?= e($baseUrl . '&p=' . $paginator->nextPage()) ?>">Next</a>
    </li>
  </ul>
</nav>
<?php endif; ?>


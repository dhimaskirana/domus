<?php $pager->setSurroundCount(2); ?>

<nav aria-label="Page navigation" class="flex items-center justify-between flex-wrap gap-3">
    <div class="text-xs text-slate-500">
        Halaman <span class="font-semibold text-slate-700"><?= $pager->getCurrentPageNumber() ?></span>
        dari <span class="font-semibold text-slate-700"><?= $pager->getPageCount() ?></span>
    </div>

    <ul class="inline-flex items-center gap-1 text-sm m-0 p-0 list-none">
        <?php if ($pager->hasPrevious()) : ?>
            <li>
                <a href="<?= $pager->getFirst() ?>" 
                   aria-label="Pertama"
                   class="px-2.5 py-1.5 rounded-lg border border-line bg-card text-slate-600 hover:bg-slate-100 transition">
                    &laquo;
                </a>
            </li>
            <li>
                <a href="<?= $pager->getPrevious() ?>" 
                   aria-label="Sebelumnya"
                   class="px-3 py-1.5 rounded-lg border border-line bg-card text-slate-600 hover:bg-slate-100 transition">
                    &lsaquo;
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li>
                <a href="<?= $link['uri'] ?>"
                   class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition <?= $link['active']
                       ? 'bg-primary text-white border-primary shadow-xs'
                       : 'bg-card text-slate-700 border-line hover:bg-slate-100' ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li>
                <a href="<?= $pager->getNext() ?>" 
                   aria-label="Berikutnya"
                   class="px-3 py-1.5 rounded-lg border border-line bg-card text-slate-600 hover:bg-slate-100 transition">
                    &rsaquo;
                </a>
            </li>
            <li>
                <a href="<?= $pager->getLast() ?>" 
                   aria-label="Terakhir"
                   class="px-2.5 py-1.5 rounded-lg border border-line bg-card text-slate-600 hover:bg-slate-100 transition">
                    &raquo;
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>
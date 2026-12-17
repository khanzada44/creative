<?php
if (empty($csxProject)) return;

if (!isset($csxImg) || !is_callable($csxImg)) {
  $csxImg = function ($src) { return trim((string) $src); };
}

$e      = function ($s) { return cvg_csx_e($s); };
$csxTitle = function ($s) use ($e) {
  return preg_replace('/&lt;(\/?)span&gt;/i', '<$1span>', $e($s));
};
$p      = $csxProject;
$pName  = $p['title'];
$pImg   = $csxImg($p['image'] ?? '');
$pMock  = $csxImg($p['mockup'] ?? '');
$pLogo  = $csxImg($p['logo'] ?? '');
$pAcc   = preg_match('/^#[0-9a-f]{3,8}$/i', $p['accent'] ?? '') ? $p['accent'] : '#12907C';
$pLive  = trim($p['live'] ?? ($p['link'] ?? ''));
$pHost  = $pLive !== '' ? preg_replace('~^https?://(www\.)?~i', '', rtrim($pLive, '/')) : strtolower(preg_replace('/[^a-z0-9]+/i', '', $pName)) . '.com';
$pOver  = trim($p['overview'] ?? '') !== '' ? $p['overview'] : ($p['summary'] ?? '');
$siteUrl = function_exists('home_url') ? home_url('/') : '/';
$pList  = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
if ($pList === false || $pList === '') $pList = '?';

$pFacts = array_filter([
  'Client'   => $p['client']   ?? '',
  'Industry' => $p['industry'] ?? '',
  'Project'  => $p['project']  ?? '',
  'Category' => trim($p['project'] ?? '') === '' ? ($p['category'] ?? '') : '',
  'Agency'   => $p['agency']   ?? '',
  'Platform' => $p['platform'] ?? '',
  'Year'     => $p['year']     ?? '',
], function ($v) { return trim((string) $v) !== ''; });

/* Headline: <span> ho to wahi, warna aakhri 2 lafz mint */
$pHead = trim($p['headline'] ?? '') !== '' ? $p['headline'] : $pName;
if (stripos($pHead, '<span') !== false) {
  $pHeadHtml = $csxTitle($pHead);
} else {
  $w = preg_split('/\s+/', trim($pHead));
  $pHeadHtml = count($w) > 3
    ? $e(implode(' ', array_slice($w, 0, -2))) . ' <span>' . $e(implode(' ', array_slice($w, -2))) . '</span>'
    : $e($pHead);
}

$pListOf = function ($a) { return array_values(array_filter(array_map('trim', (array) $a), 'strlen')); };
$pDeliv  = $pListOf($p['deliverables'] ?? []);
$pMods   = $pListOf($p['modules'] ?? []);
$pTech   = $pListOf($p['tech'] ?? []);
$pHi     = array_values(array_filter((array) ($p['highlights'] ?? []), function ($h) { return is_array($h) && trim($h['value'] ?? '') !== ''; }));

/* compare ko story filter se bachaya (pehle ye gir jata tha) */
$pStory = array_values(array_filter($p['story'] ?? [], function ($b) {
  return ($b['type'] ?? '') === 'compare' || trim($b['heading'] ?? '') !== '' || trim($b['text'] ?? '') !== '' || !empty($b['items']);
}));

$pCmp    = (array) ($p['compare'] ?? []);
$pCmpB   = $csxImg($pCmp['before'] ?? '');
$pCmpA   = $csxImg($pCmp['after'] ?? '');
$pCmpOk  = $pCmpB !== '' && $pCmpA !== '';
$pCmpDone = false;
$pHeroImg = $pImg !== '' ? $pImg : $pCmpA;   /* hero window: naya screenshot */

$pParas = function ($t, $lead = false) use ($e) {
  $out = ''; $i = 0;
  foreach (preg_split('/\n\s*\n/', trim((string) $t)) as $para) {
    if (trim($para) === '') continue;
    $out .= '<p' . ($lead && $i === 0 ? ' class="cvg-csd-lead-p"' : '') . '>' . $e(trim($para)) . '</p>';
    $i++;
  }
  return $out;
};
$pNo    = function ($n) { return str_pad((string) $n, 2, '0', STR_PAD_LEFT); };
$pCheck = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-11"/></svg>';
$pX     = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7l10 10M17 7L7 17"/></svg>';
$pFwd   = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$pBack  = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>';
$pOnErr = "this.remove()";   /* image na mile to peeche wala wireframe dikhta hai */

/* ---- DUMMY before/after images (abhi ke liye) ----
   Jab tak asli screenshots upload nahi hote, ye images dikhti hain.
   Asli images index.php mein 'compare' => ['before' => ..., 'after' => ...] wale path par upload kar dein,
   wo khud in ki jagah aa jayengi. Chahein to yahan URL badal dein. */
$pDemoB = 'https://creativeconverge.com/assets/img/portfolio-img-01.webp';   /* purani website (dummy) */
$pDemoA = 'https://creativeconverge.com/assets/img/portfolio-img-05.webp';   /* nayi website (dummy) */
/* image na mile to pehle dummy, woh bhi na mile to wireframe */
$pFb = function ($url) { return "if(!this.dataset.fb){this.dataset.fb='1';this.src='" . addslashes($url) . "'}else{this.remove()}"; };

/* ----- Wireframe (jab tak screenshot na ho): old | new | phone ----- */
$pSkel = function ($v) use ($e, $pName) {
  ob_start(); ?>
  <div class="cvg-csd-sk cvg-csd-sk--<?= $v ?>" aria-hidden="true">
    <div class="sk-nav"><b><?= $e($pName) ?></b><span class="sk-links"><i></i><i></i><i></i><i></i></span><em></em></div>
    <div class="sk-hero"><div class="sk-copy"><s></s><s></s><s class="sk-s"></s><u></u></div><div class="sk-pic"></div></div>
    <div class="sk-cards"><span></span><span></span><span></span></div>
    <div class="sk-band"><s></s><s class="sk-s"></s></div>
    <div class="sk-cards"><span></span><span></span><span></span></div>
  </div>
  <?php return ob_get_clean();
};

/* ----- Chhota page thumbnail (cards par) ----- */
$pThumb = function ($k, $name = '') {
  $map = ['home' => 0, 'list' => 1, 'team' => 2, 'features' => 3, 'form' => 4, 'devices' => 5];
  $v = isset($map[$name]) ? $map[$name] : $k % 5;
  if ($v === 5) return '<span class="th th--dev"><i class="th-desk"></i><i class="th-tab"></i><i class="th-ph"></i></span>';
  if ($v === 0) return '<span class="th th--home"><i class="th-hero"></i><span class="th-row"><i></i><i></i><i></i></span></span>';
  if ($v === 1) return '<span class="th th--loc"><span><b></b><i></i><i></i><i></i></span><span><b></b><i></i><i></i><i></i></span></span>';
  if ($v === 2) return '<span class="th th--team"><span class="th-av"><i></i><i></i><i></i><i></i></span><b></b><b class="th-s"></b></span>';
  if ($v === 3) return '<span class="th th--feat"><span class="th-txt"><b></b><b></b><b class="th-s"></b></span><span class="th-grid"><i></i><i></i><i></i><i></i></span></span>';
  return '<span class="th th--form"><i></i><i></i><i class="th-big"></i><u></u></span>';
};

/* ----- Cards grid (Design & Development / Approach) ----- */
$pCardsHtml = function ($items, $thumbs = true) use ($e, $pParas, $pNo, $pThumb, $csxImg) {
  $items = array_values(array_filter((array) $items, function ($it) { return trim($it['title'] ?? '') !== '' || trim($it['text'] ?? '') !== ''; }));
  $n = count($items); if (!$n) return '';
  $r = $n % 3; $wide = $n === 1 ? 1 : ($r === 2 ? 2 : ($r === 1 ? 4 : 0));
  ob_start(); ?>
  <div class="cvg-csd-bento<?= $n === 1 ? ' cvg-csd-bento--one' : '' ?>">
    <?php foreach ($items as $k => $it): $im = $csxImg($it['image'] ?? ''); ?>
      <article class="cvg-csd-pc<?= $k < $wide ? ' cvg-csd-pc--wide' : '' ?> cvg-csx-reveal" style="--d:<?= ($k % 3) * 0.07 ?>s">
        <?php if ($thumbs): ?>
          <div class="cvg-csd-pc-media">
            <?= $pThumb($k, $it['thumb'] ?? '') ?>
            <?php if ($im !== ''): ?><img src="<?= $e($im) ?>" alt="<?= $e($it['title'] ?? '') ?> page" loading="lazy" onerror="this.remove()"><?php endif; ?>
          </div>
        <?php endif; ?>
        <div class="cvg-csd-pc-body">
          <span class="cvg-csd-pc-no"><?= $pNo($k + 1) ?></span>
          <?php if (trim($it['title'] ?? '') !== ''): ?><h3><?= $e($it['title']) ?></h3><?php endif; ?>
          <?= $pParas($it['text'] ?? '') ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php return ob_get_clean();
};

/* ===== Before / After showpiece ===== */
$pCompareHtml = function () use ($e, $p, $pCmp, $pCmpB, $pCmpA, $csxTitle, $pSkel, $pHost, $pCheck, $pX, $pFwd, $pFb, $pDemoA, $pDemoB) {
  $t  = trim($pCmp['title'] ?? '') !== '' ? $pCmp['title'] : 'From old to <span>new.</span>';
  $tx = trim($pCmp['text'] ?? '');
  $bl = trim($pCmp['before_label'] ?? '') !== '' ? $pCmp['before_label'] : 'Before';
  $al = trim($pCmp['after_label'] ?? '') !== '' ? $pCmp['after_label'] : 'After';
  $nm = $p['title'];
  $chg = array_values(array_filter((array) ($pCmp['changes'] ?? []), function ($c) { return trim($c['before'] ?? '') !== '' || trim($c['after'] ?? '') !== ''; }));
  ob_start(); ?>
<section class="cvg-csd-cmp" aria-label="Before and after" id="before-after">
  <div class="cvg-csx-wrap">
    <div class="cvg-csd-cmp-head cvg-csx-reveal">
      <div>
        <p class="cvg-csd-eyebrow"><span>The transformation</span></p>
        <h2 class="cvg-csd-h2"><?= $csxTitle($t) ?></h2>
      </div>
      <div class="cvg-csd-cmp-side">
        <?php if ($tx !== ''): ?><p><?= $e($tx) ?></p><?php endif; ?>
        <div class="cvg-csd-tabs" role="group" aria-label="Comparison view">
          <button type="button" class="is-on" data-ba-view="slide" aria-pressed="true">Slider</button>
          <button type="button" data-ba-view="side" aria-pressed="false">Side by side</button>
          <span class="cvg-csd-tabs-pill" aria-hidden="true"></span>
        </div>
      </div>
    </div>

    <div class="cvg-csd-cmp-stage cvg-csx-reveal">
      <div class="cvg-csd-cmp-glow" aria-hidden="true"></div>

      <div data-ba-panel="slide">
        <div class="cvg-csd-win">
          <div class="cvg-csd-win-bar" aria-hidden="true"><i></i><i></i><i></i><span><?= $e($pHost) ?></span></div>
          <div class="cvg-csd-ba" style="--pos:50%">
            <div class="cvg-csd-ba-pane cvg-csd-ba-pane--after">
              <?= $pSkel('new') ?>
              <img src="<?= $e($pCmpA) ?>" alt="<?= $e($al) ?>: the redesigned <?= $e($nm) ?> website" onerror="<?= $e($pFb($pDemoA)) ?>">
            </div>
            <div class="cvg-csd-ba-pane cvg-csd-ba-pane--before">
              <?= $pSkel('old') ?>
              <img src="<?= $e($pCmpB) ?>" alt="<?= $e($bl) ?>: the old <?= $e($nm) ?> website" onerror="<?= $e($pFb($pDemoB)) ?>">
            </div>
            <span class="cvg-csd-ba-tag cvg-csd-ba-tag--b"><i></i><?= $e($bl) ?></span>
            <span class="cvg-csd-ba-tag cvg-csd-ba-tag--a"><i></i><?= $e($al) ?></span>
            <span class="cvg-csd-ba-line" aria-hidden="true">
              <span class="cvg-csd-ba-knob"><svg viewBox="0 0 24 24"><path d="M9 6l-6 6 6 6M15 6l6 6-6 6"/></svg></span>
            </span>
            <input type="range" class="cvg-csd-ba-range" min="0" max="100" value="50" step="1" aria-label="Drag to compare the old and new <?= $e($nm) ?> website">
          </div>
        </div>
      </div>
      <div data-ba-panel="side" hidden>
        <div class="cvg-csd-side">
          <?php foreach ([[$bl, $pCmpB, 'old'], [$al, $pCmpA, 'new']] as $s): ?>
            <figure class="cvg-csd-side-col cvg-csd-side-col--<?= $s[2] ?>">
              <figcaption><?= $e($s[0]) ?></figcaption>
              <div class="cvg-csd-win">
                <div class="cvg-csd-win-bar" aria-hidden="true"><i></i><i></i><i></i><span><?= $e($pHost) ?></span></div>
                <div class="cvg-csd-side-scroll" tabindex="0" data-sync aria-label="<?= $e($s[0]) ?> website, scrollable">
                  <?= $pSkel($s[2]) ?>
                  <img src="<?= $e($s[1]) ?>" alt="<?= $e($s[0]) ?>: <?= $e($nm) ?> website" loading="lazy" onerror="<?= $e($pFb($s[2] === 'old' ? $pDemoB : $pDemoA)) ?>">
                </div>
              </div>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php if ($chg): ?>
    <div class="cvg-csd-diff">
      <div class="cvg-csd-diff-head cvg-csx-reveal">
        <h3>What changed</h3>
        <span class="cvg-csd-diff-key"><em class="is-old"><?= $e($bl) ?></em><em class="is-new"><?= $e($al) ?></em></span>
      </div>
      <ol class="cvg-csd-diff-list">
        <?php foreach ($chg as $k => $c): ?>
          <li class="cvg-csx-reveal" style="--d:<?= $k * 0.07 ?>s">
            <div class="cvg-csd-diff-old"><span class="cvg-csd-diff-ico"><?= $pX ?></span><p><?= $e($c['before'] ?? '') ?></p></div>
            <span class="cvg-csd-diff-arrow" aria-hidden="true"><?= $pFwd ?></span>
            <div class="cvg-csd-diff-new"><span class="cvg-csd-diff-ico"><?= $pCheck ?></span><p><?= $e($c['after'] ?? '') ?></p></div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php return ob_get_clean();
};

/* Pichla / agla project */
$csxCases = isset($csxCases) && is_array($csxCases) ? $csxCases : [$csxProject];
$csxProjectIndex = isset($csxProjectIndex) ? (int) $csxProjectIndex : 0;
$pCount = count($csxCases);
$pPrev  = $pCount > 1 ? $csxCases[($csxProjectIndex - 1 + $pCount) % $pCount] : null;
$pNext  = $pCount > 1 ? $csxCases[($csxProjectIndex + 1) % $pCount] : null;
?>

<div class="cvg-csd" style="--acc:<?= $e($pAcc) ?>">

<!-- ================= 1. HERO ================= -->
<section class="cvg-csd-hero">
  <div class="cvg-csd-hero-bg" aria-hidden="true"></div>
  <div class="cvg-csx-wrap">
    <nav class="cvg-csd-crumbs" aria-label="Breadcrumb">
      <a href="<?= $e($siteUrl) ?>">Home</a><span aria-hidden="true">/</span>
      <a href="<?= $e($pList) ?>">Case studies</a><span aria-hidden="true">/</span>
      <span aria-current="page"><?= $e($pName) ?></span>
    </nav>

    <div class="cvg-csd-hero-top">
      <div class="cvg-csd-hero-l">
        <h1 class="cvg-csd-title"><?= $pHeadHtml ?></h1>
      </div>
      <div class="cvg-csd-hero-r">
        <?php if (!empty($p['summary'])): ?><p class="cvg-csd-hero-lead"><?= $e($p['summary']) ?></p><?php endif; ?>
        <?php if (!empty($p['services'])): ?>
          <ul class="cvg-csd-chips" aria-label="Services">
            <?php foreach ($p['services'] as $sv): ?><li><?= $e($sv) ?></li><?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="cvg-csd-actions">
          <a href="#cvg-csx-contact" class="cvg-csd-btn cvg-csd-btn--mint">Start a similar project <?= $csxArrow ?></a>
          <?php if ($pLive !== ''): ?>
            <a href="<?= $e($pLive) ?>" class="cvg-csd-btn cvg-csd-btn--ghost" target="_blank" rel="noopener">Visit live site <?= $csxArrow ?></a>
          <?php elseif ($pCmpOk): ?>
            <a href="#before-after" class="cvg-csd-btn cvg-csd-btn--ghost">See before &amp; after</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if ($pFacts): ?>
    <dl class="cvg-csd-facts" style="--n:<?= count($pFacts) ?>">
      <?php foreach ($pFacts as $k => $v): ?>
        <div><dt><?= $e($k) ?></dt><dd><?= $e($v) ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <?php endif; ?>

    <div class="cvg-csd-hero-media">
      <?php if ($pMock !== ''): ?>
        <img src="<?= $e($pMock) ?>" alt="<?= $e($pName) ?> on desktop and mobile" class="cvg-csd-hero-mock">
      <?php else: ?>
        <div class="cvg-csd-win cvg-csd-win--hero">
          <div class="cvg-csd-win-bar" aria-hidden="true"><i></i><i></i><i></i><span><?= $e($pHost) ?></span></div>
          <div class="cvg-csd-win-view" data-hover-scroll>
            <?= $pSkel('new') ?>
            <?php if ($pHeroImg !== ''): ?><img src="<?= $e($pHeroImg) ?>" alt="The <?= $e($pName) ?> website" onerror="<?= $e($pFb($pDemoA)) ?>"><?php endif; ?>
          </div>
        </div>
        <div class="cvg-csd-phone" aria-hidden="true">
          <div class="cvg-csd-phone-view">
            <?= $pSkel('phone') ?>
            <?php if ($pHeroImg !== ''): ?><img src="<?= $e($pHeroImg) ?>" alt="" onerror="<?= $e($pFb($pDemoA)) ?>"><?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ================= 2. SCOPE (Deliverables, pages, highlights) ================= -->
<?php if ($pDeliv || $pMods || $pHi): ?>
<section class="cvg-csd-scope" aria-label="Project scope">
  <div class="cvg-csx-wrap">
    <?php if ($pDeliv || $pMods): ?>
    <div class="cvg-csd-scope-grid<?= ($pDeliv && $pMods) ? '' : ' cvg-csd-scope-grid--one' ?>">
      <?php if ($pDeliv): ?>
        <div class="cvg-csd-box cvg-csd-box--deliv cvg-csx-reveal">
          <p class="cvg-csd-label"><?= $e($p['deliverables_title'] ?? 'Deliverables') ?></p>
          <ul class="cvg-csd-deliv">
            <?php foreach ($pDeliv as $dv): ?><li><?= $e($dv) ?></li><?php endforeach; ?>
          </ul>
          <?php if (!empty($p['services'])): ?>
            <p class="cvg-csd-label cvg-csd-label--sm">Services</p>
            <ul class="cvg-csd-chips cvg-csd-chips--sm"><?php foreach ($pListOf($p['services']) as $sv): ?><li><?= $e($sv) ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
          <?php if ($pTech): ?>
            <p class="cvg-csd-label cvg-csd-label--sm">Built with</p>
            <ul class="cvg-csd-chips cvg-csd-chips--sm"><?php foreach ($pTech as $t): ?><li><?= $e($t) ?></li><?php endforeach; ?></ul>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php if ($pMods): ?>
        <div class="cvg-csd-box cvg-csx-reveal" style="--d:.08s">
          <p class="cvg-csd-label"><?= $e($p['modules_title'] ?? 'Modules') ?> <em><?= count($pMods) ?></em></p>
          <ol class="cvg-csd-mods">
            <?php foreach ($pMods as $k => $m): ?><li><span><?= $pNo($k + 1) ?></span><?= $e($m) ?><?= $pCheck ?></li><?php endforeach; ?>
          </ol>
        </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($pHi): ?>
    <div class="cvg-csd-stats" style="--n:<?= min(count($pHi), 4) ?>">
      <?php foreach ($pHi as $k => $h): ?>
        <div class="cvg-csd-stat cvg-csx-reveal" style="--d:<?= $k * 0.07 ?>s">
          <strong><?= $e($h['value']) ?></strong>
          <span><?= $e($h['label'] ?? '') ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($pStory): ?>
<!-- ================= 3. STORY ================= -->
<?php $n = 0; foreach ($pStory as $b):
  $type = $b['type'] ?? 'text';
  $head = trim($b['heading'] ?? '');
  if (!in_array($type, ['closing', 'compare'], true)) $n++;
  $num = $pNo($n);
?>
  <?php if ($type === 'compare'): ?>
    <?php if ($pCmpOk && !$pCmpDone) { echo $pCompareHtml(); $pCmpDone = true; } ?>

  <?php elseif ($type === 'cards'): ?>

  <?php elseif ($type === 'list'): ?>
  <section class="cvg-csd-sec cvg-csd-sec--outcome">
    <div class="cvg-csx-wrap">
      <div class="cvg-csd-outcome cvg-csx-reveal">
        <div class="cvg-csd-outcome-l">
          <p class="cvg-csd-eyebrow"><span>Chapter <?= $num ?></span></p>
          <?php if ($head !== ''): ?><h2 class="cvg-csd-h2"><?= $e($head) ?></h2><?php endif; ?>
          <?php if (trim($b['text'] ?? '') !== ''): ?><div class="cvg-csd-sec-intro"><?= $pParas($b['text']) ?></div><?php endif; ?>
        </div>
        <ol class="cvg-csd-checks">
          <?php foreach ($pListOf($b['items'] ?? []) as $k => $it): ?>
            <li><span class="cvg-csd-checks-no"><?= $pNo($k + 1) ?></span><p><?= $e($it) ?></p><span class="cvg-csd-checks-ico"><?= $pCheck ?></span></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </section>

  <?php elseif ($type === 'closing'): ?>
  <section class="cvg-csd-close">
    <div class="cvg-csx-wrap cvg-csx-reveal">
      <span class="cvg-csd-close-mark" aria-hidden="true">&ldquo;</span>
      <div class="cvg-csd-close-text"><?= $pParas($b['text'] ?? '') ?></div>
      <div class="cvg-csd-close-cta">
        <a href="#cvg-csx-contact" class="cvg-csd-btn cvg-csd-btn--mint">Start your project <?= $csxArrow ?></a>
        <a href="<?= $e($pList) ?>" class="cvg-csd-btn cvg-csd-btn--ghost">More case studies</a>
      </div>
    </div>
  </section>

  <?php else: ?>
  <section class="cvg-csd-sec cvg-csd-sec--text">
    <div class="cvg-csx-wrap">
      <div class="cvg-csd-chap cvg-csx-reveal">
        <div class="cvg-csd-chap-l">
          <p class="cvg-csd-eyebrow"><span>Chapter <?= $num ?></span></p>
          <?php if ($head !== ''): ?><h2 class="cvg-csd-h2 cvg-csd-h2--chap"><?= $e($head) ?></h2><?php endif; ?>
          <span class="cvg-csd-chap-num" aria-hidden="true"><?= $num ?></span>
        </div>
        <div class="cvg-csd-chap-r"><?= $pParas($b['text'] ?? '', true) ?></div>
      </div>
    </div>
  </section>
  <?php endif; ?>
<?php endforeach; ?>

<?php else: ?>
<!-- ================= 3. FELICIA FORMAT: overview / problem / challenge / solution ================= -->
<section class="cvg-csd-sec cvg-csd-sec--text">
  <div class="cvg-csx-wrap">
    <?php if (trim((string) $pOver) !== ''): ?>
    <div class="cvg-csd-chap cvg-csx-reveal">
      <div class="cvg-csd-chap-l">
        <p class="cvg-csd-eyebrow"><span>Project overview</span></p>
        <h2 class="cvg-csd-h2 cvg-csd-h2--chap">What we <span>built.</span></h2>
        <span class="cvg-csd-chap-num" aria-hidden="true">01</span>
      </div>
      <div class="cvg-csd-chap-r"><?= $pParas($pOver, true) ?></div>
    </div>
    <?php endif; ?>

    <?php
      $pPcs = array_values(array_filter([
        ['Problem statement', $p['problem']   ?? '', ''],
        ['The challenge',     $p['challenge'] ?? '', ''],
        ['Our solution',      $p['solution']  ?? '', ' is-sol'],
      ], function ($c) { return trim((string) $c[1]) !== ''; }));
    ?>
    <?php if ($pPcs): ?>
    <div class="cvg-csd-pcs" style="--n:<?= count($pPcs) ?>">
      <?php foreach ($pPcs as $k => $c): ?>
        <article class="cvg-csd-pcs-card<?= $c[2] ?> cvg-csx-reveal" style="--d:<?= $k * 0.08 ?>s">
          <span class="cvg-csd-pc-no"><?= $pNo($k + 1) ?></span>
          <h3><?= $e($c[0]) ?></h3>
          <?= $pParas($c[1]) ?>
        </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($p['approach'])): ?>
<section class="cvg-csd-sec cvg-csd-sec--cards">
  <div class="cvg-csx-wrap">
    <div class="cvg-csd-sec-head cvg-csx-reveal">
      <p class="cvg-csd-eyebrow"><span>How we did it</span></p>
      <h2 class="cvg-csd-h2">Our <span>approach.</span></h2>
    </div>
    <?= $pCardsHtml($p['approach'], false) ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($p['features'])): ?>
<section class="cvg-csd-sec cvg-csd-sec--outcome">
  <div class="cvg-csx-wrap">
    <div class="cvg-csd-outcome cvg-csx-reveal">
      <div class="cvg-csd-outcome-l">
        <p class="cvg-csd-eyebrow"><span>Features</span></p>
        <h2 class="cvg-csd-h2">Key <span>features.</span></h2>
      </div>
      <ol class="cvg-csd-checks">
        <?php foreach ($pListOf($p['features']) as $k => $f): ?>
          <li><span class="cvg-csd-checks-no"><?= $pNo($k + 1) ?></span><p><?= $e($f) ?></p><span class="cvg-csd-checks-ico"><?= $pCheck ?></span></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
<?php endif; ?>
<?php endif; /* story */ ?>

<?php if ($pCmpOk && !$pCmpDone) { echo $pCompareHtml(); $pCmpDone = true; } ?>

<?php if ($pTech && !$pDeliv): ?>
<!-- ================= TECHNOLOGIES ================= -->
<section class="cvg-csd-sec cvg-csd-sec--tech">
  <div class="cvg-csx-wrap cvg-csd-tech cvg-csx-reveal">
    <p class="cvg-csd-label">Technologies we used</p>
    <ul class="cvg-csd-chips"><?php foreach ($pTech as $t): ?><li><?= $e($t) ?></li><?php endforeach; ?></ul>
  </div>
</section>
<?php endif; ?>

<!-- ================= RESULTS ================= -->
<?php
  $pResAll  = (array) ($p['results'] ?? []);
  $pResults = array_values(array_filter($pResAll, function ($r) { return is_array($r) && trim($r['value'] ?? '') !== ''; }));
  $pResList = array_values(array_filter($pResAll, function ($r) { return is_string($r) && trim($r) !== ''; }));
?>
<?php if ($pResList || $pResults): ?>
<section class="cvg-csd-sec cvg-csd-sec--outcome">
  <div class="cvg-csx-wrap">
    <?php if ($pResults): ?>
      <div class="cvg-csd-stats cvg-csd-stats--res" style="--n:<?= min(count($pResults), 4) ?>">
        <?php foreach ($pResults as $k => $r): ?>
          <div class="cvg-csd-stat cvg-csx-reveal" style="--d:<?= $k * 0.07 ?>s"><strong><?= $e($r['value']) ?></strong><span><?= $e($r['label'] ?? '') ?></span></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($pResList): ?>
      <div class="cvg-csd-outcome cvg-csx-reveal">
        <div class="cvg-csd-outcome-l">
          <p class="cvg-csd-eyebrow"><span>Results</span></p>
          <h2 class="cvg-csd-h2"><?= $e($p['results_title'] ?? 'The outcome') ?></h2>
        </div>
        <ol class="cvg-csd-checks">
          <?php foreach ($pResList as $k => $it): ?>
            <li><span class="cvg-csd-checks-no"><?= $pNo($k + 1) ?></span><p><?= $e($it) ?></p><span class="cvg-csd-checks-ico"><?= $pCheck ?></span></li>
          <?php endforeach; ?>
        </ol>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ================= FULL PREVIEW + GALLERY ================= -->
<?php if ($pImg !== '' || !empty($p['gallery'])): ?>
<section class="cvg-csd-sec cvg-csd-sec--show">
  <div class="cvg-csx-wrap">
    <div class="cvg-csd-sec-head cvg-csx-reveal">
      <p class="cvg-csd-eyebrow"><span>Project preview</span></p>
      <h2 class="cvg-csd-h2">Take a <span>closer look.</span></h2>
    </div>
    <?php if ($pImg !== ''): ?>
    <div class="cvg-csd-win cvg-csd-win--show cvg-csx-reveal">
      <div class="cvg-csd-win-bar" aria-hidden="true"><i></i><i></i><i></i><span><?= $e($pHost) ?></span></div>
      <div class="cvg-csd-side-scroll" tabindex="0" aria-label="<?= $e($pName) ?> full page design, scrollable">
        <img src="<?= $e($pImg) ?>" alt="<?= $e($pName) ?> — full page design" loading="lazy">
      </div>
      <a href="<?= $e($pImg) ?>" class="cvg-csd-zoom" data-csx-lb>Open full size <?= $csxArrow ?></a>
    </div>
    <?php endif; ?>
    <?php if (!empty($p['gallery'])): ?>
    <div class="cvg-csd-gallery">
      <?php foreach ($p['gallery'] as $k => $g): $gUrl = $csxImg($g); if ($gUrl === '') continue; ?>
        <a href="<?= $e($gUrl) ?>" class="cvg-csd-gal-item cvg-csx-reveal" data-csx-lb style="--d:<?= ($k % 3) * 0.07 ?>s">
          <img src="<?= $e($gUrl) ?>" alt="<?= $e($pName) ?> screen <?= $k + 1 ?>" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>



</div><!-- /.cvg-csd -->

<style>
/* ======================================================
   Case study DETAIL v8 — sirf .cvg-csx .cvg-csd par asar
   ====================================================== */
.cvg-csx .cvg-csd{--acc:#12907C;--sec:clamp(80px,10vw,130px);position:relative}
.cvg-csx .cvg-csd h1,.cvg-csx .cvg-csd h2,.cvg-csx .cvg-csd h3{margin:0;font-family:'Poppins',sans-serif;color:#fff;text-wrap:balance}
.cvg-csx .cvg-csd h2 span,.cvg-csx .cvg-csd h1 span{color:var(--x-mint)}
.cvg-csx .cvg-csd ol{list-style:none;margin:0;padding:0}

/* shared bits */
.cvg-csx .cvg-csd-eyebrow{display:flex;align-items:center;gap:12px;margin:0 0 18px;font-size:12px;font-weight:600;letter-spacing:.22em;text-transform:uppercase;color:var(--x-mint)}
.cvg-csx .cvg-csd-eyebrow::before{content:"";width:28px;height:2px;border-radius:2px;background:var(--x-mint)}
.cvg-csx .cvg-csd-h2{font-size:clamp(32px,4.4vw,56px);line-height:1.08;font-weight:700;letter-spacing:-.025em}
.cvg-csx .cvg-csd-label{display:flex;align-items:center;gap:10px;margin:0 0 22px;font-size:12px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--x-muted)}
.cvg-csx .cvg-csd-label em{font-style:normal;display:inline-grid;place-items:center;min-width:26px;height:22px;padding:0 7px;border-radius:99px;background:rgba(0,212,163,.12);color:var(--x-mint);letter-spacing:0;font-size:12px}
.cvg-csx .cvg-csd-label--sm{margin:34px 0 14px}
.cvg-csx .cvg-csd-chips{display:flex;flex-wrap:wrap;gap:8px}
.cvg-csx .cvg-csd-chips li{padding:8px 15px;border:1px solid var(--x-line-2);border-radius:99px;font-size:13px;color:var(--x-text-2);background:rgba(255,255,255,.02)}
.cvg-csx .cvg-csd-chips--sm li{padding:6px 12px;font-size:12px}
.cvg-csx .cvg-csd-btn{display:inline-flex;align-items:center;gap:10px;padding:15px 26px;border-radius:99px;font-size:15px;font-weight:600;line-height:1;transition:transform .35s var(--x-ease),background .3s,color .3s,box-shadow .35s,border-color .3s}
.cvg-csx .cvg-csd-btn svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round;transition:transform .35s var(--x-ease)}
.cvg-csx .cvg-csd-btn:hover svg{transform:translate(3px,-3px)}
.cvg-csx .cvg-csd-btn--mint{background:var(--x-mint);color:var(--x-ink);box-shadow:0 12px 34px -10px rgba(0,212,163,.6)}
.cvg-csx .cvg-csd-btn--mint:hover{transform:translateY(-2px);background:var(--x-mint-l);box-shadow:0 18px 44px -10px rgba(0,212,163,.7)}
.cvg-csx .cvg-csd-btn--ghost{border:1px solid var(--x-line-2);color:#fff}
.cvg-csx .cvg-csd-btn--ghost:hover{border-color:var(--x-mint);color:var(--x-mint)}
.cvg-csx .cvg-csd a:focus-visible,.cvg-csx .cvg-csd button:focus-visible,.cvg-csx .cvg-csd [tabindex]:focus-visible{outline:2px solid var(--x-mint-l);outline-offset:3px}

/* browser window */
.cvg-csx .cvg-csd-win{position:relative;border-radius:18px;overflow:hidden;background:#0F1513;border:1px solid rgba(255,255,255,.09);box-shadow:0 50px 100px -40px rgba(0,0,0,.9),0 0 0 1px rgba(0,0,0,.4)}
.cvg-csx .cvg-csd-win-bar{display:flex;align-items:center;gap:7px;height:42px;padding:0 16px;background:#161D1B;border-bottom:1px solid rgba(255,255,255,.06)}
.cvg-csx .cvg-csd-win-bar i{width:11px;height:11px;border-radius:50%;background:#2B3633}
.cvg-csx .cvg-csd-win-bar i:first-child{background:#FF6159}.cvg-csx .cvg-csd-win-bar i:nth-child(2){background:#FFBD2E}.cvg-csx .cvg-csd-win-bar i:nth-child(3){background:#28C941}
.cvg-csx .cvg-csd-win-bar span{flex:0 1 340px;margin:0 auto;padding:6px 14px;border-radius:8px;background:#0C1110;font-size:12px;color:var(--x-muted);text-align:center;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;transform:translateX(-20px)}

/* ---------- wireframe skeleton (screenshot ki jagah) ---------- */
.cvg-csx .cvg-csd-sk{position:absolute;inset:0;display:flex;flex-direction:column;gap:3.2cqw;padding-bottom:4cqw;overflow:hidden;background:#F3F7F6;container-type:normal}
.cvg-csx .cvg-csd-sk *{display:block}
.cvg-csx .cvg-csd-sk>*{flex-shrink:0}
.cvg-csx .cvg-csd-sk .sk-nav{display:flex;align-items:center;gap:3cqw;height:6.4cqw;padding:0 4cqw;background:#fff;box-shadow:0 1px 0 rgba(0,0,0,.06)}
.cvg-csx .cvg-csd-sk .sk-nav b{font-size:1.55cqw;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--acc);white-space:nowrap}
.cvg-csx .cvg-csd-sk .sk-links{display:flex;gap:2.2cqw;margin-left:auto}
.cvg-csx .cvg-csd-sk .sk-links i{width:5.5cqw;height:.8cqw;border-radius:9px;background:#C9D6D2}
.cvg-csx .cvg-csd-sk .sk-nav em{width:10cqw;height:3.2cqw;border-radius:99px;background:var(--acc)}
.cvg-csx .cvg-csd-sk .sk-hero{display:flex;align-items:center;gap:4cqw;margin:0 3cqw;padding:5.5cqw 5cqw;border-radius:2cqw;background:linear-gradient(130deg,var(--acc),color-mix(in srgb,var(--acc) 55%,#04342C))}
.cvg-csx .cvg-csd-sk .sk-copy{flex:1;display:flex;flex-direction:column;gap:1.4cqw}
.cvg-csx .cvg-csd-sk .sk-copy s{height:2.6cqw;width:85%;border-radius:9px;background:rgba(255,255,255,.92);text-decoration:none}
.cvg-csx .cvg-csd-sk .sk-copy s.sk-s{width:50%;height:1.2cqw;margin-top:.8cqw;background:rgba(255,255,255,.5)}
.cvg-csx .cvg-csd-sk .sk-copy u{width:13cqw;height:3.6cqw;margin-top:1.4cqw;border-radius:99px;background:#fff}
.cvg-csx .cvg-csd-sk .sk-pic{width:34%;aspect-ratio:4/3;border-radius:1.4cqw;background:linear-gradient(160deg,rgba(255,255,255,.35),rgba(255,255,255,.08));border:1px solid rgba(255,255,255,.35)}
.cvg-csx .cvg-csd-sk .sk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:2.4cqw;padding:0 3cqw}
.cvg-csx .cvg-csd-sk .sk-cards span{height:15cqw;border-radius:1.6cqw;background:#fff linear-gradient(var(--acc),var(--acc)) no-repeat 2cqw 2cqw/4cqw 4cqw;box-shadow:0 1.2cqw 3cqw -1.5cqw rgba(4,52,44,.25)}
.cvg-csx .cvg-csd-sk .sk-band{display:flex;flex-direction:column;align-items:center;gap:1.2cqw;margin:0 3cqw;padding:4cqw;border-radius:1.6cqw;background:#E3EEEB}
.cvg-csx .cvg-csd-sk .sk-band s{width:40%;height:2cqw;border-radius:9px;background:#9DB8B1;text-decoration:none}
.cvg-csx .cvg-csd-sk .sk-band s.sk-s{width:26%;height:1.1cqw;background:#C2D4CF}
/* old site look */
.cvg-csx .cvg-csd-sk--old{background:#E6E1D6;gap:2cqw;filter:saturate(.7)}
.cvg-csx .cvg-csd-sk--old .sk-nav{background:#5F584C;height:5.6cqw;box-shadow:none}
.cvg-csx .cvg-csd-sk--old .sk-nav b{font-family:Georgia,'Times New Roman',serif;font-weight:400;letter-spacing:.02em;text-transform:none;font-size:1.8cqw;color:#F1EADB}
.cvg-csx .cvg-csd-sk--old .sk-links i{background:rgba(255,255,255,.35);border-radius:0}
.cvg-csx .cvg-csd-sk--old .sk-nav em{display:none}
.cvg-csx .cvg-csd-sk--old .sk-hero{flex-direction:row-reverse;margin:0 6cqw;border-radius:0;padding:3cqw;background:#D3CBBB;border:1px solid #BDB29C}
.cvg-csx .cvg-csd-sk--old .sk-copy s{background:#8E8472;height:1.8cqw;border-radius:0}
.cvg-csx .cvg-csd-sk--old .sk-copy s.sk-s{background:#ABA18E}
.cvg-csx .cvg-csd-sk--old .sk-copy u{width:9cqw;height:2.8cqw;border-radius:2px;background:#3E5F8A}
.cvg-csx .cvg-csd-sk--old .sk-pic{border-radius:0;background:#B9AF9B repeating-linear-gradient(45deg,transparent 0 1cqw,rgba(255,255,255,.15) 1cqw 2cqw);border-color:#A79C86}
.cvg-csx .cvg-csd-sk--old .sk-cards{padding:0 6cqw;gap:1.2cqw}
.cvg-csx .cvg-csd-sk--old .sk-cards span{height:11cqw;border-radius:0;background:#F2EEE5;border:1px solid #CDC3AF;box-shadow:none}
.cvg-csx .cvg-csd-sk--old .sk-band{margin:0 6cqw;border-radius:0;background:#CFC6B4;align-items:flex-start}
.cvg-csx .cvg-csd-sk--old .sk-band s{background:#8E8472}
.cvg-csx .cvg-csd-sk--old .sk-band s.sk-s{background:#ABA18E}
/* phone */
.cvg-csx .cvg-csd-sk--phone{gap:5cqw}
.cvg-csx .cvg-csd-sk--phone .sk-nav{height:17cqw;padding:0 6cqw}
.cvg-csx .cvg-csd-sk--phone .sk-nav b{font-size:5cqw}
.cvg-csx .cvg-csd-sk--phone .sk-links{display:none}
.cvg-csx .cvg-csd-sk--phone .sk-nav em{margin-left:auto;width:9cqw;height:9cqw;border-radius:2.4cqw}
.cvg-csx .cvg-csd-sk--phone .sk-hero{flex-direction:column;align-items:stretch;margin:0 5cqw;padding:9cqw 7cqw;border-radius:6cqw;gap:6cqw}
.cvg-csx .cvg-csd-sk--phone .sk-copy{gap:3.5cqw}
.cvg-csx .cvg-csd-sk--phone .sk-copy s{height:6cqw}
.cvg-csx .cvg-csd-sk--phone .sk-copy s.sk-s{height:3cqw}
.cvg-csx .cvg-csd-sk--phone .sk-copy u{width:38cqw;height:10cqw}
.cvg-csx .cvg-csd-sk--phone .sk-pic{width:100%;border-radius:4cqw}
.cvg-csx .cvg-csd-sk--phone .sk-cards{grid-template-columns:1fr;padding:0 5cqw;gap:4cqw}
.cvg-csx .cvg-csd-sk--phone .sk-cards span{height:30cqw;border-radius:5cqw;background-size:10cqw 10cqw;background-position:6cqw 6cqw}
.cvg-csx .cvg-csd-sk--phone .sk-band{display:none}

/* ================= 1. HERO ================= */
.cvg-csx .cvg-csd-hero{position:relative;isolation:isolate;padding:clamp(36px,5vw,64px) 0 0;overflow:hidden}
.cvg-csx .cvg-csd-hero-bg{position:absolute;inset:0;z-index:-1;pointer-events:none;
  background:
    radial-gradient(50% 60% at 82% 8%,color-mix(in srgb,var(--acc) 45%,transparent) 0%,transparent 70%),
    radial-gradient(45% 55% at 8% 30%,rgba(0,212,163,.14) 0%,transparent 70%),
    radial-gradient(70% 50% at 50% 100%,color-mix(in srgb,var(--acc) 35%,transparent) 0%,transparent 70%)}
.cvg-csx .cvg-csd-hero-bg::after{content:"";position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:72px 72px;
  -webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 20%,#000 0%,transparent 75%);mask-image:radial-gradient(ellipse 70% 60% at 50% 20%,#000 0%,transparent 75%)}
.cvg-csx .cvg-csd-crumbs{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:clamp(36px,5vw,60px);font-size:14px;color:var(--x-muted)}
.cvg-csx .cvg-csd-crumbs a{transition:color .25s}.cvg-csx .cvg-csd-crumbs a:hover{color:var(--x-mint)}
.cvg-csx .cvg-csd-crumbs [aria-current]{color:#fff}
.cvg-csx .cvg-csd-hero-top{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(0,1fr);gap:clamp(32px,5vw,80px);align-items:end}
.cvg-csx .cvg-csd-kicker{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin:0 0 26px}
.cvg-csx .cvg-csd-kicker img{height:34px;width:auto}
.cvg-csx .cvg-csd-kicker-name{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 12px;border-radius:99px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);font-size:13px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#fff}
.cvg-csx .cvg-csd-kicker-name::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--x-mint);box-shadow:0 0 0 4px rgba(0,212,163,.18)}
.cvg-csx .cvg-csd-kicker-cat{font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:var(--x-muted)}
.cvg-csx .cvg-csd-title{font-size:clamp(40px,5.8vw,80px);line-height:1.02;font-weight:700;letter-spacing:-.035em}
.cvg-csx .cvg-csd-title span{background:linear-gradient(100deg,var(--x-mint) 10%,var(--x-mint-l) 90%);-webkit-background-clip:text;background-clip:text;color:transparent}
.cvg-csx .cvg-csd-hero-lead{margin:0 0 24px;font-size:17px;line-height:1.7;color:var(--x-text-2)}
.cvg-csx .cvg-csd-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.cvg-csx .cvg-csd-facts{display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));margin:clamp(48px,6vw,72px) 0 0;border-top:1px solid var(--x-line);border-bottom:1px solid var(--x-line)}
.cvg-csx .cvg-csd-facts div{padding:24px 24px 24px 0}
.cvg-csx .cvg-csd-facts div+div{padding-left:24px;border-left:1px solid var(--x-line)}
.cvg-csx .cvg-csd-facts dt{margin:0 0 6px;font-size:11px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--x-muted)}
.cvg-csx .cvg-csd-facts dd{margin:0;font-size:16px;font-weight:600;color:#fff;line-height:1.4}
.cvg-csx .cvg-csd-hero-media{position:relative;margin-top:clamp(48px,6vw,80px);padding:0 clamp(0px,4vw,60px)}
.cvg-csx .cvg-csd-hero-media::before{content:"";position:absolute;left:10%;right:10%;top:12%;bottom:0;z-index:-1;border-radius:50%;background:color-mix(in srgb,var(--acc) 70%,transparent);filter:blur(90px);opacity:.55}
.cvg-csx .cvg-csd-win--hero{border-radius:20px 20px 0 0;border-bottom:0}
.cvg-csx .cvg-csd-hero-media::after{content:"";position:absolute;left:0;right:0;bottom:0;z-index:3;height:90px;background:linear-gradient(180deg,rgba(10,10,10,0),#0A0A0A);pointer-events:none}
.cvg-csx .cvg-csd-win-view{position:relative;height:clamp(300px,38vw,560px);overflow:hidden;container-type:inline-size;background:#F3F7F6}
.cvg-csx .cvg-csd-win-view img{position:absolute;top:0;left:0;width:100%;height:auto;transition:transform 1s var(--x-ease)}
.cvg-csx .cvg-csd-phone{position:absolute;right:clamp(0px,1vw,20px);bottom:clamp(24px,4vw,60px);width:clamp(150px,17vw,230px);padding:9px;border-radius:34px;background:#0B0F0E;border:1px solid rgba(255,255,255,.14);box-shadow:0 40px 80px -30px rgba(0,0,0,.9);transform:rotate(4deg)}
.cvg-csx .cvg-csd-phone::before{content:"";position:absolute;top:16px;left:50%;z-index:2;width:56px;height:16px;margin-left:-28px;border-radius:99px;background:#0B0F0E}
.cvg-csx .cvg-csd-phone-view{position:relative;aspect-ratio:9/19;border-radius:26px;overflow:hidden;container-type:inline-size;background:#F3F7F6}
.cvg-csx .cvg-csd-phone-view img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top}
.cvg-csx .cvg-csd-hero-mock{width:100%;height:auto}

/* ================= 2. SCOPE ================= */
.cvg-csx .cvg-csd-scope{padding:var(--sec) 0 0}
.cvg-csx .cvg-csd-scope-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.5fr);gap:20px}
.cvg-csx .cvg-csd-scope-grid--one{grid-template-columns:1fr}
.cvg-csx .cvg-csd-box{padding:clamp(28px,3.4vw,44px);border-radius:24px;background:var(--x-surface);border:1px solid var(--x-line)}
.cvg-csx .cvg-csd-box--deliv{position:relative;overflow:hidden;background:linear-gradient(160deg,color-mix(in srgb,var(--acc) 30%,#111614) 0%,#111614 70%);border-color:color-mix(in srgb,var(--acc) 40%,var(--x-line))}
.cvg-csx .cvg-csd-box--deliv .cvg-csd-label{color:var(--x-mint-l)}
.cvg-csx .cvg-csd-box--deliv::after{content:"";position:absolute;right:-70px;bottom:-70px;width:240px;height:240px;border-radius:50%;border:1px solid rgba(0,212,163,.18);box-shadow:0 0 0 36px rgba(0,212,163,.04),0 0 0 72px rgba(0,212,163,.025);pointer-events:none}
.cvg-csx .cvg-csd-box--deliv .cvg-csd-chips li{position:relative;z-index:1;border-color:rgba(255,255,255,.14);color:#fff}
.cvg-csx .cvg-csd-deliv li{font-size:clamp(26px,2.8vw,38px);font-weight:700;line-height:1.15;letter-spacing:-.02em;color:#fff}
.cvg-csx .cvg-csd-deliv li+li{margin-top:12px}
.cvg-csx .cvg-csd-mods li{display:flex;align-items:center;gap:18px;padding:16px 0;border-bottom:1px solid var(--x-line);font-size:18px;font-weight:600;color:#fff;transition:padding .35s var(--x-ease),color .3s}
.cvg-csx .cvg-csd-mods li:first-child{padding-top:0}
.cvg-csx .cvg-csd-mods li:last-child{border-bottom:0;padding-bottom:0}
.cvg-csx .cvg-csd-mods li:hover{padding-left:8px;color:var(--x-mint)}
.cvg-csx .cvg-csd-mods span{font-size:13px;font-weight:600;color:var(--x-muted);font-variant-numeric:tabular-nums}
.cvg-csx .cvg-csd-mods svg{width:20px;height:20px;margin-left:auto;padding:3px;border-radius:50%;background:rgba(0,212,163,.12);fill:none;stroke:var(--x-mint);stroke-width:3;stroke-linecap:round;stroke-linejoin:round;flex:none}
.cvg-csx .cvg-csd-stats{display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));gap:20px;margin-top:20px; margin-bottom: 10px;}
.cvg-csx .cvg-csd-stats--res{margin:0 0 20px}
.cvg-csx .cvg-csd-stat{position:relative;overflow:hidden;padding:30px clamp(24px,2.6vw,34px);border-radius:24px;background:var(--x-surface);border:1px solid var(--x-line)}
.cvg-csx .cvg-csd-stat::after{content:"";position:absolute;right:-40px;top:-40px;width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,rgba(0,212,163,.22),transparent 70%)}
.cvg-csx .cvg-csd-stat strong{display:block;font-size:clamp(48px,5.6vw,76px);line-height:1;font-weight:700;letter-spacing:-.04em;background:linear-gradient(180deg,#fff 20%,var(--x-mint) 140%);-webkit-background-clip:text;background-clip:text;color:transparent}
.cvg-csx .cvg-csd-stat span{display:block;margin-top:12px;font-size:15px;line-height:1.5;color:var(--x-text-2)}

/* ================= 3. CHAPTERS ================= */
.cvg-csx .cvg-csd-chap{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.35fr);gap:clamp(32px,6vw,96px);padding-top:clamp(40px,5vw,56px);border-top:1px solid var(--x-line)}
.cvg-csx .cvg-csd-chap-num{display:block;margin-top:clamp(20px,3vw,40px);font-size:clamp(90px,11vw,160px);line-height:.9;font-weight:700;letter-spacing:-.06em;color:transparent;-webkit-text-stroke:1.5px color-mix(in srgb,var(--x-mint) 45%,transparent);background:linear-gradient(180deg,rgba(0,212,163,.14),transparent 80%);-webkit-background-clip:text;background-clip:text;pointer-events:none;user-select:none}
.cvg-csx .cvg-csd-chap-l{position:relative}
.cvg-csx .cvg-csd-h2--chap{font-size:clamp(30px,3.4vw,46px)}
.cvg-csx .cvg-csd-chap-r{position:relative}
.cvg-csx .cvg-csd-chap-r p{font-size:17px;line-height:1.8;color:var(--x-text-2)}
.cvg-csx .cvg-csd-chap-r p+p{margin-top:20px}
.cvg-csx .cvg-csd-chap-r .cvg-csd-lead-p{font-size:clamp(18px,1.55vw,21px);line-height:1.65;font-weight:400;color:#fff}
.cvg-csx .cvg-csd-chap-r .cvg-csd-lead-p::first-line{font-weight:500}

/* cards section */
.cvg-csx .cvg-csd-sec--cards .cvg-csx-wrap{position:relative}
.cvg-csx .cvg-csd-sec-head{max-width:760px;margin-bottom:clamp(36px,4.5vw,56px)}
.cvg-csx .cvg-csd-sec-intro{margin-top:18px}
.cvg-csx .cvg-csd-sec-intro p{font-size:17px;line-height:1.75;color:var(--x-text-2)}
.cvg-csx .cvg-csd-bento{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:20px}
.cvg-csx .cvg-csd-pc{grid-column:span 2;display:flex;flex-direction:column;border-radius:24px;overflow:hidden;background:var(--x-surface);border:1px solid var(--x-line);transition:transform .45s var(--x-ease),border-color .35s,box-shadow .45s}
.cvg-csx .cvg-csd-pc--wide{grid-column:span 3}
.cvg-csx .cvg-csd-bento--one .cvg-csd-pc{grid-column:1 / -1}
.cvg-csx .cvg-csd-pc:hover{transform:translateY(-6px);border-color:color-mix(in srgb,var(--x-mint) 45%,transparent);box-shadow:0 30px 60px -30px rgba(0,212,163,.35)}
.cvg-csx .cvg-csd-pc-media{position:relative;aspect-ratio:16/8.4;overflow:hidden;container-type:inline-size;background:radial-gradient(80% 90% at 50% 0%,color-mix(in srgb,var(--acc) 45%,transparent),transparent 70%),#0D1311;border-bottom:1px solid var(--x-line)}
.cvg-csx .cvg-csd-pc--wide .cvg-csd-pc-media{aspect-ratio:16/7}
.cvg-csx .cvg-csd-pc-media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top}
.cvg-csx .cvg-csd-pc-body{padding:28px clamp(24px,2.4vw,32px) 32px}
.cvg-csx .cvg-csd-pc-no{display:inline-block;margin-bottom:14px;font-size:13px;font-weight:600;color:var(--x-mint);letter-spacing:.1em}
.cvg-csx .cvg-csd-pc h3{margin-bottom:10px;font-size:22px;font-weight:700;letter-spacing:-.01em}
.cvg-csx .cvg-csd-pc p{font-size:15px;line-height:1.7;color:var(--x-muted)}
.cvg-csx .cvg-csd-pc p+p{margin-top:10px}
/* thumbnails */
.cvg-csx .cvg-csd-pc .th{position:absolute;left:12%;right:12%;top:16%;bottom:-6%;display:block;border-radius:2.4cqw 2.4cqw 0 0;background:#F3F7F6;box-shadow:0 2cqw 5cqw -1cqw rgba(0,0,0,.6);padding:4cqw;transition:transform .6s var(--x-ease)}
.cvg-csx .cvg-csd-pc:hover .th{transform:translateY(-3%)}
.cvg-csx .cvg-csd-pc .th i,.cvg-csx .cvg-csd-pc .th b,.cvg-csx .cvg-csd-pc .th u,.cvg-csx .cvg-csd-pc .th span{display:block}
.cvg-csx .cvg-csd-pc .th--home .th-hero{height:38%;border-radius:1.6cqw;background:linear-gradient(130deg,var(--acc),color-mix(in srgb,var(--acc) 50%,#04342C))}
.cvg-csx .cvg-csd-pc .th-row{display:grid!important;grid-template-columns:repeat(3,1fr);gap:2.4cqw;margin-top:3cqw}
.cvg-csx .cvg-csd-pc .th-row i{height:14cqw;border-radius:1.4cqw;background:#fff;box-shadow:0 .6cqw 2cqw -1cqw rgba(4,52,44,.35)}
.cvg-csx .cvg-csd-pc .th--loc{display:grid!important;grid-template-columns:1fr 1fr;gap:4cqw}
.cvg-csx .cvg-csd-pc .th--loc b{height:4cqw;width:50%;margin-bottom:3cqw;border-radius:9px;background:var(--acc)}
.cvg-csx .cvg-csd-pc .th--loc i{position:relative;height:6cqw;margin-bottom:2cqw;padding-left:6cqw;border-radius:1.2cqw;background:#fff;box-shadow:0 .6cqw 2cqw -1cqw rgba(4,52,44,.35)}
.cvg-csx .cvg-csd-pc .th--loc i::before{content:"";position:absolute;left:2cqw;top:50%;width:2.2cqw;height:2.2cqw;margin-top:-1.1cqw;border-radius:50% 50% 50% 0;transform:rotate(-45deg);background:var(--acc)}
.cvg-csx .cvg-csd-pc .th-av{display:flex!important;justify-content:center;gap:3cqw;margin:2cqw 0 5cqw}
.cvg-csx .cvg-csd-pc .th-av i{width:14cqw;height:14cqw;border-radius:50%;background:linear-gradient(160deg,#C9D6D2,#9DB8B1);border:.8cqw solid #fff;box-shadow:0 .6cqw 2cqw -1cqw rgba(4,52,44,.5)}
.cvg-csx .cvg-csd-pc .th-av i:nth-child(2){background:linear-gradient(160deg,var(--acc),color-mix(in srgb,var(--acc) 50%,#04342C))}
.cvg-csx .cvg-csd-pc .th--team b{height:3cqw;width:60%;margin:0 auto 2cqw;border-radius:9px;background:#9DB8B1}
.cvg-csx .cvg-csd-pc .th--team b.th-s{width:40%;background:#C9D6D2}
.cvg-csx .cvg-csd-pc .th--feat{display:grid!important;grid-template-columns:1fr 1fr;gap:5cqw;align-items:center}
.cvg-csx .cvg-csd-pc .th-txt b{height:3.4cqw;margin-bottom:2cqw;border-radius:9px;background:#4C6B64}
.cvg-csx .cvg-csd-pc .th-txt b.th-s{width:60%;background:#C9D6D2}
.cvg-csx .cvg-csd-pc .th-grid{display:grid!important;grid-template-columns:1fr 1fr;gap:2.4cqw}
.cvg-csx .cvg-csd-pc .th-grid i{aspect-ratio:1;border-radius:2cqw;background:#fff;box-shadow:0 .6cqw 2cqw -1cqw rgba(4,52,44,.35);position:relative}
.cvg-csx .cvg-csd-pc .th-grid i::before{content:"";position:absolute;left:25%;top:25%;width:30%;height:30%;border-radius:30%;background:var(--acc);opacity:.85}
.cvg-csx .cvg-csd-pc .th--form i{height:6cqw;margin-bottom:2.4cqw;border-radius:1.2cqw;background:#fff;border:1px solid #D5E2DE}
.cvg-csx .cvg-csd-pc .th--form i.th-big{height:14cqw}
.cvg-csx .cvg-csd-pc .th--dev{display:flex!important;align-items:flex-end;justify-content:center;gap:3cqw;background:transparent!important;box-shadow:none!important;padding:0 0 10cqw!important}
.cvg-csx .cvg-csd-pc .th--dev i{border-radius:1.6cqw;background:#F3F7F6 linear-gradient(130deg,var(--acc),color-mix(in srgb,var(--acc) 50%,#04342C)) no-repeat 0 0/100% 38%;border:1.2cqw solid #1A2421;box-shadow:0 2cqw 5cqw -1cqw rgba(0,0,0,.6)}
.cvg-csx .cvg-csd-pc .th--dev .th-desk{width:44cqw;height:28cqw}
.cvg-csx .cvg-csd-pc .th--dev .th-tab{width:20cqw;height:24cqw}
.cvg-csx .cvg-csd-pc .th--dev .th-ph{width:10cqw;height:18cqw;border-radius:2cqw}
.cvg-csx .cvg-csd-pc .th--form u{width:30%;height:6cqw;border-radius:99px;background:var(--acc)}

/* outcome */
.cvg-csx .cvg-csd-outcome{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.3fr);gap:clamp(32px,5vw,80px);padding:clamp(32px,5vw,72px);border-radius:32px;background:radial-gradient(70% 90% at 0% 0%,color-mix(in srgb,var(--acc) 45%,transparent) 0%,transparent 65%),linear-gradient(160deg,#0F1A17 0%,#0B100F 100%);border:1px solid color-mix(in srgb,var(--acc) 35%,var(--x-line))}
.cvg-csx .cvg-csd-outcome-l .cvg-csd-sec-intro p{font-size:16px}
.cvg-csx .cvg-csd-checks li{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:16px;align-items:center;padding:20px 0;border-bottom:1px solid rgba(255,255,255,.08)}
.cvg-csx .cvg-csd-checks li:first-child{padding-top:0}
.cvg-csx .cvg-csd-checks li:last-child{border-bottom:0;padding-bottom:0}
.cvg-csx .cvg-csd-checks-no{font-size:14px;font-weight:600;color:var(--x-mint);font-variant-numeric:tabular-nums}
.cvg-csx .cvg-csd-checks p{font-size:17px;line-height:1.55;color:#fff}
.cvg-csx .cvg-csd-checks-ico{display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:var(--x-mint);transition:transform .4s var(--x-ease)}
.cvg-csx .cvg-csd-checks li:hover .cvg-csd-checks-ico{transform:scale(1.12) rotate(-8deg)}
.cvg-csx .cvg-csd-checks-ico svg{width:15px;height:15px;fill:none;stroke:var(--x-ink);stroke-width:3;stroke-linecap:round;stroke-linejoin:round}

/* felicia problem/challenge/solution */
.cvg-csx .cvg-csd-pcs{display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));gap:20px;margin-top:clamp(48px,6vw,72px)}
.cvg-csx .cvg-csd-pcs-card{padding:clamp(28px,3vw,40px);border-radius:24px;background:var(--x-surface);border:1px solid var(--x-line)}
.cvg-csx .cvg-csd-pcs-card h3{margin-bottom:12px;font-size:22px}
.cvg-csx .cvg-csd-pcs-card p{font-size:15px;line-height:1.75;color:var(--x-muted)}
.cvg-csx .cvg-csd-pcs-card.is-sol{background:linear-gradient(160deg,color-mix(in srgb,var(--acc) 40%,#111614),#111614 80%);border-color:color-mix(in srgb,var(--acc) 50%,var(--x-line))}
.cvg-csx .cvg-csd-pcs-card.is-sol p{color:var(--x-text-2)}
.cvg-csx .cvg-csd-tech{display:flex;flex-wrap:wrap;align-items:center;gap:20px 32px;padding:32px 0;border-top:1px solid var(--x-line);border-bottom:1px solid var(--x-line)}
.cvg-csx .cvg-csd-tech .cvg-csd-label{margin:0}

/* ================= BEFORE / AFTER ================= */
.cvg-csx .cvg-csd-cmp{position:relative;margin-top:var(--sec);padding:var(--sec) 0;background:linear-gradient(180deg,#0A0A0A 0%,#0D1412 18%,#0D1412 82%,#0A0A0A 100%)}
.cvg-csx .cvg-csd-cmp::before{content:"";position:absolute;inset:0;pointer-events:none;background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:26px 26px;-webkit-mask-image:linear-gradient(180deg,transparent,#000 20%,#000 80%,transparent);mask-image:linear-gradient(180deg,transparent,#000 20%,#000 80%,transparent)}
.cvg-csx .cvg-csd-cmp-head{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr);gap:clamp(28px,5vw,72px);align-items:end;margin-bottom:clamp(36px,4.5vw,56px)}
.cvg-csx .cvg-csd-cmp-side p{margin:0 0 22px;font-size:16px;line-height:1.7;color:var(--x-text-2)}
.cvg-csx .cvg-csd-tabs{position:relative;display:inline-grid;grid-template-columns:1fr 1fr;padding:5px;border-radius:99px;background:#0A0F0E;border:1px solid var(--x-line-2)}
.cvg-csx .cvg-csd-tabs button{position:relative;z-index:1;padding:11px 22px;border:0;background:none;font:600 14px/1 'Poppins',sans-serif;color:var(--x-text-2);cursor:pointer;transition:color .3s;white-space:nowrap}
.cvg-csx .cvg-csd-tabs button.is-on{color:var(--x-ink)}
.cvg-csx .cvg-csd-tabs-pill{position:absolute;top:5px;bottom:5px;left:5px;width:calc(50% - 5px);border-radius:99px;background:var(--x-mint);transition:transform .45s var(--x-ease)}
.cvg-csx .cvg-csd-tabs.is-side .cvg-csd-tabs-pill{transform:translateX(100%)}
.cvg-csx .cvg-csd-cmp-stage{position:relative}
.cvg-csx .cvg-csd-cmp-glow{position:absolute;left:8%;right:8%;top:10%;bottom:-4%;z-index:0;border-radius:50%;background:color-mix(in srgb,var(--acc) 60%,transparent);filter:blur(100px);opacity:.45;pointer-events:none}
.cvg-csx .cvg-csd-cmp-stage>[data-ba-panel]{position:relative;z-index:1}
.cvg-csx .cvg-csd-ba{position:relative;aspect-ratio:16/9.4;overflow:hidden;container-type:inline-size;background:#F3F7F6;user-select:none;touch-action:pan-y}
.cvg-csx .cvg-csd-ba-pane{position:absolute;inset:0;overflow:hidden}
.cvg-csx .cvg-csd-ba-pane img{position:absolute;top:0;left:0;width:100%;height:auto;min-height:100%;object-fit:cover;object-position:top;pointer-events:none}
.cvg-csx .cvg-csd-ba-pane--before{clip-path:inset(0 calc(100% - var(--pos)) 0 0)}
.cvg-csx .cvg-csd-ba-tag{position:absolute;bottom:18px;z-index:3;display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:99px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);pointer-events:none;transition:opacity .3s}
.cvg-csx .cvg-csd-ba-tag i{width:7px;height:7px;border-radius:50%;background:currentColor}
.cvg-csx .cvg-csd-ba-tag--b{left:18px;background:rgba(20,20,20,.78);color:#E8E1D3}
.cvg-csx .cvg-csd-ba-tag--a{right:18px;background:rgba(0,212,163,.92);color:var(--x-ink)}
.cvg-csx .cvg-csd-ba[data-near="b"] .cvg-csd-ba-tag--b,.cvg-csx .cvg-csd-ba[data-near="a"] .cvg-csd-ba-tag--a{opacity:0}
.cvg-csx .cvg-csd-ba-line{position:absolute;top:0;bottom:0;left:var(--pos);z-index:2;width:2px;margin-left:-1px;background:var(--x-mint);box-shadow:0 0 18px rgba(0,212,163,.8);pointer-events:none}
.cvg-csx .cvg-csd-ba-knob{position:absolute;top:50%;left:50%;display:grid;place-items:center;width:58px;height:58px;margin:-29px 0 0 -29px;border-radius:50%;background:var(--x-mint);box-shadow:0 0 0 8px rgba(0,212,163,.2),0 14px 30px -6px rgba(0,0,0,.55);transition:transform .3s var(--x-ease)}
.cvg-csx .cvg-csd-ba:hover .cvg-csd-ba-knob,.cvg-csx .cvg-csd-ba.is-drag .cvg-csd-ba-knob{transform:scale(1.08)}
.cvg-csx .cvg-csd-ba-knob svg{width:22px;height:22px;fill:none;stroke:var(--x-ink);stroke-width:2.6;stroke-linecap:round;stroke-linejoin:round}
.cvg-csx .cvg-csd-ba-range{position:absolute;inset:0;z-index:4;width:100%;height:100%;margin:0;opacity:0;cursor:ew-resize;-webkit-appearance:none;appearance:none}
.cvg-csx .cvg-csd-ba-range:focus-visible+*{outline:0}
.cvg-csx .cvg-csd-ba:has(.cvg-csd-ba-range:focus-visible) .cvg-csd-ba-knob{outline:3px solid #fff;outline-offset:3px}
.cvg-csx .cvg-csd-ba-hint{display:flex;align-items:center;justify-content:center;gap:10px;margin:22px 0 0;font-size:13px;color:var(--x-muted)}
.cvg-csx .cvg-csd-ba-hint svg{width:18px;height:18px;fill:none;stroke:var(--x-mint);stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.cvg-csx .cvg-csd-side{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.cvg-csx .cvg-csd-side-col figcaption{display:flex;align-items:center;gap:10px;margin-bottom:14px;font-size:13px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:var(--x-text-2)}
.cvg-csx .cvg-csd-side-dot{width:9px;height:9px;border-radius:50%;background:#8E8472}
.cvg-csx .cvg-csd-side-col--new figcaption{color:var(--x-mint)}
.cvg-csx .cvg-csd-side-col--new .cvg-csd-side-dot{background:var(--x-mint);box-shadow:0 0 0 4px rgba(0,212,163,.2)}
.cvg-csx .cvg-csd-side-col--new .cvg-csd-win{border-color:color-mix(in srgb,var(--x-mint) 45%,transparent)}
.cvg-csx .cvg-csd-side-scroll{position:relative;height:min(68vh,620px);overflow-y:auto;overscroll-behavior:contain;container-type:inline-size;background:#F3F7F6;scrollbar-width:thin;scrollbar-color:var(--x-line-2) transparent}
.cvg-csx .cvg-csd-side-scroll img{position:relative;z-index:1;width:100%;height:auto}
.cvg-csx .cvg-csd-side-scroll .cvg-csd-sk{position:absolute;inset:0 0 auto;height:100%}
/* what changed */
.cvg-csx .cvg-csd-diff{position:relative;z-index:1;margin-top:clamp(56px,7vw,88px)}
.cvg-csx .cvg-csd-diff-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;padding-bottom:22px;border-bottom:1px solid var(--x-line)}
.cvg-csx .cvg-csd-diff-head h3{font-size:clamp(24px,2.4vw,30px);font-weight:700}
.cvg-csx .cvg-csd-diff-key{display:flex;gap:18px}
.cvg-csx .cvg-csd-diff-key em{display:inline-flex;align-items:center;gap:8px;font-style:normal;font-size:12px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--x-muted)}
.cvg-csx .cvg-csd-diff-key em::before{content:"";width:9px;height:9px;border-radius:50%;background:#6E675B}
.cvg-csx .cvg-csd-diff-key em.is-new{color:var(--x-mint)}
.cvg-csx .cvg-csd-diff-key em.is-new::before{background:var(--x-mint)}
.cvg-csx .cvg-csd-diff-list li{display:grid;grid-template-columns:minmax(0,1fr) 56px minmax(0,1fr);align-items:center;gap:16px;padding:22px 0;border-bottom:1px solid var(--x-line)}
.cvg-csx .cvg-csd-diff-old,.cvg-csx .cvg-csd-diff-new{display:flex;align-items:flex-start;gap:14px}
.cvg-csx .cvg-csd-diff-old p{font-size:16px;line-height:1.55;color:var(--x-muted)}
.cvg-csx .cvg-csd-diff-new p{font-size:17px;line-height:1.55;font-weight:500;color:#fff}
.cvg-csx .cvg-csd-diff-ico{display:grid;place-items:center;flex:none;width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.06)}
.cvg-csx .cvg-csd-diff-ico svg{width:13px;height:13px;fill:none;stroke:#8B8478;stroke-width:3;stroke-linecap:round}
.cvg-csx .cvg-csd-diff-new .cvg-csd-diff-ico{background:var(--x-mint)}
.cvg-csx .cvg-csd-diff-new .cvg-csd-diff-ico svg{stroke:var(--x-ink);stroke-linejoin:round}
.cvg-csx .cvg-csd-diff-arrow{display:grid;place-items:center;width:44px;height:44px;margin:0 auto;border-radius:50%;border:1px solid var(--x-line-2)}
.cvg-csx .cvg-csd-diff-arrow svg{width:18px;height:18px;fill:none;stroke:var(--x-mint);stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}

/* ================= CLOSING ================= */
.cvg-csx .cvg-csd-close{position:relative;padding:var(--sec) 0;text-align:center}
.cvg-csx .cvg-csd-close::before{content:"";position:absolute;left:50%;top:50%;width:min(900px,90vw);height:420px;transform:translate(-50%,-50%);background:radial-gradient(closest-side,color-mix(in srgb,var(--acc) 40%,transparent),transparent);opacity:.5;pointer-events:none}
.cvg-csx .cvg-csd-close .cvg-csx-wrap{max-width:1000px}
.cvg-csx .cvg-csd-close-mark{display:block;height:.6em;margin-bottom:10px;font-size:140px;line-height:1;font-family:Georgia,serif;color:var(--x-mint)}
.cvg-csx .cvg-csd-close-text p{position:relative;font-size:clamp(24px,3vw,40px);line-height:1.35;font-weight:600;letter-spacing:-.02em;color:#fff;text-wrap:balance}
.cvg-csx .cvg-csd-close-text p+p{margin-top:18px}
.cvg-csx .cvg-csd-close-cta{position:relative;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-top:40px}

/* ================= PREVIEW + GALLERY ================= */
.cvg-csx .cvg-csd-win--show{position:relative}
.cvg-csx .cvg-csd-win--show .cvg-csd-side-scroll{height:min(78vh,720px)}
.cvg-csx .cvg-csd-zoom{position:absolute;right:18px;bottom:18px;z-index:2;display:inline-flex;align-items:center;gap:8px;padding:11px 18px;border-radius:99px;background:rgba(10,10,10,.82);backdrop-filter:blur(8px);font-size:13px;font-weight:600;color:#fff;border:1px solid rgba(255,255,255,.14)}
.cvg-csx .cvg-csd-zoom svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:2.2}
.cvg-csx .cvg-csd-gallery{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:20px}
.cvg-csx .cvg-csd-gal-item{display:block;border-radius:18px;overflow:hidden;border:1px solid var(--x-line);aspect-ratio:4/3}
.cvg-csx .cvg-csd-gal-item img{width:100%;height:100%;object-fit:cover;object-position:top;transition:transform .6s var(--x-ease)}
.cvg-csx .cvg-csd-gal-item:hover img{transform:scale(1.04)}

/* ================= NEXT PROJECT ================= */
.cvg-csx .cvg-csd-next{padding:0 0 var(--sec)}
.cvg-csx .cvg-csd-next-main{position:relative;isolation:isolate;display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:6px 24px;padding:clamp(32px,5vw,64px);border-radius:32px;overflow:hidden;background:var(--x-surface);border:1px solid var(--x-line);transition:border-color .4s}
.cvg-csx .cvg-csd-next-main::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(60% 120% at 100% 50%,color-mix(in srgb,var(--nacc) 60%,transparent),transparent 70%);opacity:.5;transition:opacity .5s}
.cvg-csx .cvg-csd-next-main:hover{border-color:color-mix(in srgb,var(--x-mint) 45%,transparent)}
.cvg-csx .cvg-csd-next-main:hover::before{opacity:1}
.cvg-csx .cvg-csd-next-main small{grid-column:1;font-size:12px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--x-mint)}
.cvg-csx .cvg-csd-next-main strong{grid-column:1;font-size:clamp(40px,6vw,84px);line-height:1.05;font-weight:700;letter-spacing:-.04em;color:#fff}
.cvg-csx .cvg-csd-next-main em{grid-column:1;font-style:normal;font-size:15px;color:var(--x-muted)}
.cvg-csx .cvg-csd-next-go{grid-column:2;grid-row:1 / span 3;display:grid;place-items:center;width:clamp(64px,7vw,96px);aspect-ratio:1;border-radius:50%;background:var(--x-mint);transition:transform .5s var(--x-ease)}
.cvg-csx .cvg-csd-next-main:hover .cvg-csd-next-go{transform:rotate(-45deg) scale(1.06)}
.cvg-csx .cvg-csd-next-go svg{width:40%;height:40%;fill:none;stroke:var(--x-ink);stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.cvg-csx .cvg-csd-next-sub{display:flex;justify-content:space-between;gap:16px;margin-top:20px;padding:0 8px}
.cvg-csx .cvg-csd-next-sub a{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:var(--x-text-2);transition:color .25s}
.cvg-csx .cvg-csd-next-sub a:hover{color:var(--x-mint)}
.cvg-csx .cvg-csd-next-sub svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}

/* ================= RESPONSIVE ================= */
@media (max-width:1024px){
  .cvg-csx .cvg-csd-hero-top,.cvg-csx .cvg-csd-cmp-head{grid-template-columns:1fr;align-items:start}
  .cvg-csx .cvg-csd-facts{grid-template-columns:repeat(2,minmax(0,1fr))}
  .cvg-csx .cvg-csd-facts div{padding:20px 20px 20px 0}
  .cvg-csx .cvg-csd-facts div+div{padding-left:0;border-left:0}
  .cvg-csx .cvg-csd-facts div:nth-child(even){padding-left:20px;border-left:1px solid var(--x-line)}
  .cvg-csx .cvg-csd-facts div:nth-child(n+3){border-top:1px solid var(--x-line)}
  .cvg-csx .cvg-csd-scope-grid,.cvg-csx .cvg-csd-chap,.cvg-csx .cvg-csd-outcome{grid-template-columns:1fr}
  .cvg-csx .cvg-csd-bento{grid-template-columns:repeat(2,minmax(0,1fr))}
  .cvg-csx .cvg-csd-pc,.cvg-csx .cvg-csd-pc--wide{grid-column:span 1}
  .cvg-csx .cvg-csd-pc:last-child:nth-child(odd){grid-column:1 / -1}
  .cvg-csx .cvg-csd-pcs{grid-template-columns:1fr}
}
@media (max-width:767px){
  .cvg-csx .cvg-csd{--sec:72px}
  .cvg-csx .cvg-csd-hero-lead,.cvg-csx .cvg-csd-chap-r p{font-size:16px}
  .cvg-csx .cvg-csd-actions .cvg-csd-btn{flex:1 1 auto;justify-content:center}
  .cvg-csx .cvg-csd-facts dd{font-size:15px}
  .cvg-csx .cvg-csd-hero-media{padding:0}
  .cvg-csx .cvg-csd-win-view{height:300px}
  .cvg-csx .cvg-csd-phone{width:118px;right:-6px;bottom:18px;padding:6px;border-radius:24px}
  .cvg-csx .cvg-csd-phone-view{border-radius:19px}
  .cvg-csx .cvg-csd-phone::before{top:11px;width:36px;height:10px;margin-left:-18px}
  .cvg-csx .cvg-csd-win-bar{height:36px;padding:0 12px}
  .cvg-csx .cvg-csd-win-bar i{width:9px;height:9px}
  .cvg-csx .cvg-csd-win-bar span{transform:none;font-size:11px}
  .cvg-csx .cvg-csd-stats{grid-template-columns:1fr}
  .cvg-csx .cvg-csd-stat{display:flex;align-items:center;gap:20px;padding:22px 24px}
  .cvg-csx .cvg-csd-stat strong{font-size:48px;min-width:64px}
  .cvg-csx .cvg-csd-stat span{margin:0}
  .cvg-csx .cvg-csd-bento{grid-template-columns:1fr}
  .cvg-csx .cvg-csd-pc,.cvg-csx .cvg-csd-pc--wide,.cvg-csx .cvg-csd-pc:last-child:nth-child(odd){grid-column:auto}
  .cvg-csx .cvg-csd-chap-num{display:none}
  .cvg-csx .cvg-csd-chap-r .cvg-csd-lead-p{font-size:17px}
  .cvg-csx .cvg-csd-ba{aspect-ratio:4/5}
  .cvg-csx .cvg-csd-ba-tag{bottom:12px;padding:6px 11px;font-size:10px}
  .cvg-csx .cvg-csd-ba-tag--b{left:12px}.cvg-csx .cvg-csd-ba-tag--a{right:12px}
  .cvg-csx .cvg-csd-ba-knob{width:48px;height:48px;margin:-24px 0 0 -24px}
  .cvg-csx .cvg-csd-side{grid-template-columns:1fr}
  .cvg-csx .cvg-csd-side-scroll{height:420px}
  .cvg-csx .cvg-csd-diff-list li{grid-template-columns:1fr;gap:12px}
  .cvg-csx .cvg-csd-diff-arrow{width:32px;height:32px;margin:0 0 0 0;transform:rotate(90deg)}
  .cvg-csx .cvg-csd-checks li{grid-template-columns:34px minmax(0,1fr) auto;gap:12px}
  .cvg-csx .cvg-csd-checks p{font-size:16px}
  .cvg-csx .cvg-csd-outcome,.cvg-csx .cvg-csd-next-main{border-radius:24px}
  .cvg-csx .cvg-csd-close-mark{font-size:100px}
  .cvg-csx .cvg-csd-gallery{grid-template-columns:1fr}
  .cvg-csx .cvg-csd-tabs{display:grid;width:100%}
}
@media (prefers-reduced-motion:reduce){
  .cvg-csx .cvg-csd *{transition:none!important}
}
</style>

<script>
/* Detail page: before/after slider, tabs, synced scroll, hero hover-scroll */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.cvg-csd-cmp').forEach(function (sec) {
    var ba = sec.querySelector('.cvg-csd-ba'), range = sec.querySelector('.cvg-csd-ba-range'), touched = false;
    if (ba && range) {
      var set = function (v) {
        ba.style.setProperty('--pos', v + '%');
        ba.setAttribute('data-near', v < 14 ? 'b' : (v > 86 ? 'a' : ''));
      };
      range.addEventListener('input', function () { touched = true; set(range.value); });
      ['pointerdown', 'touchstart'].forEach(function (ev) { range.addEventListener(ev, function () { touched = true; ba.classList.add('is-drag'); }, { passive: true }); });
      ['pointerup', 'touchend', 'pointercancel'].forEach(function (ev) { range.addEventListener(ev, function () { ba.classList.remove('is-drag'); }); });
      set(range.value);

      /* pehli baar dikhne par handle khud thoda hil kar batata hai ke isay ghaseeta ja sakta hai */
      if (!reduce && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (es) {
          if (!es[0].isIntersecting) return; io.disconnect();
          var keys = [[0, 50], [700, 22], [1500, 78], [2200, 50]], t0 = null;
          var ease = function (x) { return x < .5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2; };
          var step = function (ts) {
            if (touched) return;
            if (t0 === null) t0 = ts;
            var t = ts - t0, v = 50;
            for (var i = 1; i < keys.length; i++) {
              if (t <= keys[i][0]) { var a = keys[i - 1], b = keys[i]; v = a[1] + (b[1] - a[1]) * ease((t - a[0]) / (b[0] - a[0])); break; }
            }
            if (t > keys[keys.length - 1][0]) v = 50;
            range.value = Math.round(v); set(v);
            if (t <= keys[keys.length - 1][0]) requestAnimationFrame(step);
          };
          setTimeout(function () { requestAnimationFrame(step); }, 400);
        }, { threshold: 0.45 });
        io.observe(ba);
      }
    }

    var tabs = sec.querySelector('.cvg-csd-tabs'), btns = sec.querySelectorAll('[data-ba-view]'), panels = sec.querySelectorAll('[data-ba-panel]');
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        var v = b.getAttribute('data-ba-view');
        if (tabs) tabs.classList.toggle('is-side', v === 'side');
        btns.forEach(function (x) { var on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        panels.forEach(function (pn) { pn.hidden = pn.getAttribute('data-ba-panel') !== v; });
      });
    });

    /* side by side: ek window scroll karo, doosri saath chale */
    var sync = sec.querySelectorAll('[data-sync]'), lock = false;
    sync.forEach(function (el) {
      el.addEventListener('scroll', function () {
        if (lock) return; lock = true;
        var r = el.scrollTop / Math.max(1, el.scrollHeight - el.clientHeight);
        sync.forEach(function (o) { if (o !== el) o.scrollTop = r * (o.scrollHeight - o.clientHeight); });
        requestAnimationFrame(function () { lock = false; });
      }, { passive: true });
    });
  });

  /* hero window: hover par screenshot upar se neeche */
  document.querySelectorAll('.cvg-csd [data-hover-scroll]').forEach(function (view) {
    var host = view.closest('.cvg-csd-hero-media') || view;
    var go = function () {
      var img = view.querySelector('img'); if (!img || reduce) return;
      var d = img.offsetHeight - view.offsetHeight; if (d <= 0) return;
      img.style.transitionDuration = Math.min(Math.max(d / 260, 2), 9) + 's';
      img.style.transform = 'translateY(' + (-d) + 'px)';
    };
    var back = function () { var img = view.querySelector('img'); if (!img) return; img.style.transitionDuration = '1.2s'; img.style.transform = 'translateY(0)'; };
    host.addEventListener('mouseenter', go); host.addEventListener('mouseleave', back);
  });
})();
</script>
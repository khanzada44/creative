<?php
/* =========================================================
   Creative Converge — "Our Process" (Video Animation)
   Include karein:  include dirname(__DIR__) . '/includes/video-process.php';
   Sab classes .cvg-vp se shuru hoti hain, is liye site ke
   baaki CSS par koi asar nahi.
   ========================================================= */

$vpHead = [
  'eyebrow' => 'How we work',
  'title'   => 'Our Process',
  'lead'    => 'Every Creative Converge video starts with your goals, your audience and the one message they should remember. From the first draft to the final render, each stage has a clear output and your sign-off before we move on.',
];

$vpSteps = [
  [
    'title' => 'Concept & Script',
    'text'  => 'Our writers turn your brief into a tight script that says what matters in the time you have: clear, on-brand and built around what makes your product or story worth watching.',
    'chips' => ['Creative brief', 'Script draft', 'Voiceover direction'],
    'art'   => 'script',
  ],
  [
    'title' => 'Storyboard',
    'text'  => 'Our illustrators sketch every scene before anything moves, so you can see the pacing, mood and flow of your video, and change it, before production starts.',
    'chips' => ['Scene sketches', 'Style frames', 'Your approval'],
    'art'   => 'storyboard',
  ],
  [
    'title' => 'Animation',
    'text'  => 'This is where the story comes alive. Our animators add motion, character and emotion, turning still frames into movement that holds attention from the first second.',
    'chips' => ['2D / 3D motion', 'Character animation', 'Transitions'],
    'art'   => 'animation',
  ],
  [
    'title' => 'Final Touches',
    'text'  => 'We add music, voiceover, sound effects and final colour, then refine every detail until it is ready. You get a polished video, exported for every platform you need.',
    'chips' => ['Sound & music', 'Revisions', 'Final delivery'],
    'art'   => 'final',
  ],
];

if (!function_exists('cvg_vp_e')) {
  function cvg_vp_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}

/* ---------- Illustrations (apni SVG, koi bahar ki image nahi) ---------- */
$vpArt = [];

/* 01. Typewriter: kagaz upar uthta hai, lines type hoti hain */
$vpArt['script'] = <<<'SVG'
<svg viewBox="0 0 400 320" role="img" aria-label="Typewriter writing a script">
  <ellipse cx="200" cy="298" rx="150" ry="11" fill="#000" opacity=".45"/>
  <g class="vp-paper">
    <rect x="128" y="26" width="144" height="160" rx="6" fill="#F2F5F4"/>
    <path d="M128 32 q72 -14 144 0" fill="none" stroke="#C9D6D2" stroke-width="2"/>
    <line class="vp-type vp-t1" x1="146" y1="58"  x2="254" y2="58"  />
    <line class="vp-type vp-t2" x1="146" y1="78"  x2="236" y2="78"  />
    <line class="vp-type vp-t3 vp-mint" x1="146" y1="98"  x2="250" y2="98"  />
    <line class="vp-type vp-t4" x1="146" y1="118" x2="212" y2="118" />
    <line class="vp-type vp-t5" x1="146" y1="138" x2="244" y2="138" />
  </g>
  <rect x="96" y="150" width="208" height="26" rx="8" fill="#00D4A3"/>
  <rect x="150" y="146" width="100" height="8" rx="4" fill="#FFB547"/>
  <circle cx="86" cy="163" r="15" fill="#5FF0C8"/><circle cx="86" cy="163" r="6" fill="#04342C"/>
  <circle cx="314" cy="163" r="15" fill="#5FF0C8"/><circle cx="314" cy="163" r="6" fill="#04342C"/>
  <path d="M74 184 H326 L350 280 a10 10 0 0 1 -10 12 H60 a10 10 0 0 1 -10 -12 Z" fill="#12211D" stroke="#00D4A3" stroke-width="2"/>
  <path d="M168 184 a32 32 0 0 0 64 0" fill="#04342C" stroke="#00D4A3" stroke-width="2"/>
  <g stroke="#5FF0C8" stroke-width="2" stroke-linecap="round" opacity=".8">
    <line x1="200" y1="186" x2="200" y2="210"/><line x1="200" y1="186" x2="186" y2="208"/><line x1="200" y1="186" x2="214" y2="208"/>
  </g>
  <g fill="#F2F5F4">
    <circle cx="96" cy="228" r="9"/><circle class="vp-key vp-k1" cx="120" cy="228" r="9"/><circle cx="144" cy="228" r="9"/><circle cx="168" cy="228" r="9"/><circle class="vp-key vp-k2" cx="192" cy="228" r="9"/><circle cx="216" cy="228" r="9"/><circle cx="240" cy="228" r="9"/><circle class="vp-key vp-k3" cx="264" cy="228" r="9"/><circle cx="288" cy="228" r="9"/><circle cx="312" cy="228" r="9"/>
    <circle cx="86" cy="252" r="9"/><circle cx="110" cy="252" r="9"/><circle class="vp-key vp-k4" cx="134" cy="252" r="9"/><circle cx="158" cy="252" r="9"/><circle cx="182" cy="252" r="9"/><circle cx="206" cy="252" r="9"/><circle class="vp-key vp-k5" cx="230" cy="252" r="9"/><circle cx="254" cy="252" r="9"/><circle cx="278" cy="252" r="9"/><circle cx="302" cy="252" r="9"/><circle cx="326" cy="252" r="9" fill="#00D4A3"/>
  </g>
  <rect class="vp-key vp-k6" x="140" y="268" width="120" height="14" rx="7" fill="#5FF0C8"/>
  <g class="vp-spark"><path d="M330 60 l5 12 12 5 -12 5 -5 12 -5 -12 -12 -5 12 -5z" fill="#FFB547"/></g>
  <g class="vp-spark vp-spark2"><path d="M70 92 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z" fill="#5FF0C8"/></g>
</svg>
SVG;

/* 02. Storyboard: panels ek ek kar ke aate hain, sketch banta hai */
$vpArt['storyboard'] = <<<'SVG'
<svg viewBox="0 0 400 320" role="img" aria-label="Storyboard with sketched scenes">
  <ellipse cx="200" cy="300" rx="140" ry="10" fill="#000" opacity=".45"/>
  <line x1="120" y1="250" x2="92" y2="300" stroke="#2A3A36" stroke-width="8" stroke-linecap="round"/>
  <line x1="280" y1="250" x2="308" y2="300" stroke="#2A3A36" stroke-width="8" stroke-linecap="round"/>
  <rect x="36" y="34" width="328" height="220" rx="14" fill="#12211D" stroke="#00D4A3" stroke-width="2"/>
  <circle cx="54" cy="52" r="5" fill="#FFB547"/><circle cx="346" cy="52" r="5" fill="#FFB547"/>
  <g class="vp-panel vp-p1"><rect x="58" y="62" width="88" height="80" rx="6" fill="#F2F5F4"/>
    <g class="vp-sketch"><circle cx="102" cy="86" r="10"/><path d="M102 96 v22 M102 104 l-14 8 M102 104 l14 -6 M102 118 l-10 14 M102 118 l10 14"/></g></g>
  <g class="vp-panel vp-p2"><rect x="156" y="62" width="88" height="80" rx="6" fill="#F2F5F4"/>
    <g class="vp-sketch"><circle cx="220" cy="84" r="9"/><path d="M162 132 q20 -34 40 -12 q14 -22 36 12"/></g></g>
  <g class="vp-panel vp-p3"><rect x="254" y="62" width="88" height="80" rx="6" fill="#F2F5F4"/>
    <g class="vp-sketch"><path d="M266 100 h52 M306 88 l14 12 -14 12"/><circle cx="276" cy="124" r="6"/><circle cx="300" cy="124" r="6"/></g></g>
  <g class="vp-panel vp-p4"><rect x="58" y="156" width="88" height="80" rx="6" fill="#F2F5F4"/>
    <g class="vp-sketch"><path d="M70 172 h64 a6 6 0 0 1 6 6 v24 a6 6 0 0 1 -6 6 h-38 l-12 12 v-12 h-14 a6 6 0 0 1 -6 -6 v-24 a6 6 0 0 1 6 -6z"/><path d="M80 188 h44 M80 198 h28"/></g></g>
  <g class="vp-panel vp-p5"><rect x="156" y="156" width="88" height="80" rx="6" fill="#F2F5F4"/>
    <g class="vp-sketch"><rect x="172" y="174" width="56" height="40" rx="6"/><path d="M194 186 l14 8 -14 8z"/></g></g>
  <g class="vp-panel vp-p6"><rect x="254" y="156" width="88" height="80" rx="6" fill="#04342C"/>
    <g class="vp-sketch vp-sketch-mint"><path d="M280 196 l12 12 24 -26"/></g></g>
  <g class="vp-pencil">
    <rect x="-4" y="-46" width="12" height="40" rx="2" fill="#FFB547" transform="rotate(30)"/>
    <path d="M0 0 l-6 -10 h12 z" fill="#F2F5F4" transform="rotate(30)"/>
    <rect x="-4" y="-52" width="12" height="7" rx="2" fill="#00D4A3" transform="rotate(30)"/>
  </g>
</svg>
SVG;

/* 03. Animation: character uchhalta hai, onion-skin + timeline playhead */
$vpArt['animation'] = <<<'SVG'
<svg viewBox="0 0 400 320" role="img" aria-label="Animated character bouncing over a timeline">
  <defs>
    <g id="vp-blob">
      <ellipse cx="0" cy="0" rx="42" ry="40" fill="#00D4A3"/>
      <ellipse cx="-14" cy="-16" rx="12" ry="7" fill="#5FF0C8" opacity=".8"/>
      <circle cx="-13" cy="-4" r="9" fill="#F2F5F4"/><circle cx="13" cy="-4" r="9" fill="#F2F5F4"/>
      <circle cx="-11" cy="-3" r="4" fill="#04342C"/><circle cx="15" cy="-3" r="4" fill="#04342C"/>
      <path d="M-10 14 q10 9 20 0" fill="none" stroke="#04342C" stroke-width="3" stroke-linecap="round"/>
    </g>
  </defs>
  <path d="M70 230 Q170 -20 270 230" fill="none" stroke="#2A3A36" stroke-width="2" stroke-dasharray="4 8"/>
  <g transform="translate(120 136) scale(.78)" opacity=".14"><use href="#vp-blob"/></g>
  <g transform="translate(170 105) scale(.78)" opacity=".24"><use href="#vp-blob"/></g>
  <g transform="translate(220 136) scale(.78)" opacity=".36"><use href="#vp-blob"/></g>
  <ellipse class="vp-shadow" cx="290" cy="246" rx="42" ry="8" fill="#000" opacity=".5"/>
  <g class="vp-bounce"><use href="#vp-blob" x="290" y="200"/></g>
  <rect x="40" y="268" width="320" height="26" rx="13" fill="#12211D" stroke="#2A3A36"/>
  <g fill="#FFB547"><path d="M80 281 l7 -7 7 7 -7 7z"/><path d="M150 281 l7 -7 7 7 -7 7z"/><path d="M230 281 l7 -7 7 7 -7 7z"/><path d="M310 281 l7 -7 7 7 -7 7z"/></g>
  <g class="vp-playhead"><rect x="56" y="258" width="4" height="46" rx="2" fill="#5FF0C8"/><path d="M50 254 h16 l-8 8z" fill="#5FF0C8"/></g>
  <g class="vp-spark"><path d="M328 70 l5 12 12 5 -12 5 -5 12 -5 -12 -12 -5 12 -5z" fill="#FFB547"/></g>
  <g class="vp-spark vp-spark2"><path d="M300 130 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z" fill="#5FF0C8"/></g>
</svg>
SVG;

/* 04. Final touches: player, sound waves, reels ghoomti hain, "ready" tick */
$vpArt['final'] = <<<'SVG'
<svg viewBox="0 0 400 320" role="img" aria-label="Finished video with sound and film reels">
  <defs>
    <linearGradient id="vp-sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#03866F"/><stop offset="1" stop-color="#00211B"/></linearGradient>
    <g id="vp-reel">
      <circle r="34" fill="#C9D6D2"/><circle r="30" fill="#8FA39E"/>
      <circle r="8" fill="#12211D"/>
      <circle cy="-18" r="7" fill="#12211D"/><circle cy="18" r="7" fill="#12211D"/><circle cx="-18" r="7" fill="#12211D"/><circle cx="18" r="7" fill="#12211D"/>
    </g>
  </defs>
  <ellipse cx="200" cy="300" rx="150" ry="10" fill="#000" opacity=".45"/>
  <rect x="44" y="30" width="268" height="186" rx="14" fill="#12211D" stroke="#00D4A3" stroke-width="2"/>
  <circle cx="64" cy="48" r="4" fill="#FF6B6B"/><circle cx="78" cy="48" r="4" fill="#FFB547"/><circle cx="92" cy="48" r="4" fill="#00D4A3"/>
  <rect x="60" y="62" width="236" height="118" rx="8" fill="url(#vp-sky)"/>
  <circle cx="246" cy="92" r="14" fill="#FFB547"/>
  <path d="M60 180 l56 -54 40 36 28 -22 112 92 v-52z" fill="#04342C" opacity=".9"/>
  <path d="M60 180 l56 -54 40 36 28 -22 52 40" fill="none" stroke="#5FF0C8" stroke-width="2"/>
  <circle cx="178" cy="121" r="22" fill="#F2F5F4" opacity=".95"/><path d="M172 110 l17 11 -17 11z" fill="#04342C"/>
  <rect x="60" y="194" width="236" height="6" rx="3" fill="#2A3A36"/>
  <rect class="vp-progress" x="60" y="194" width="236" height="6" rx="3" fill="#00D4A3"/>
  <g class="vp-wave" fill="#5FF0C8">
    <rect class="vp-b" x="52"  y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="66"  y="232" width="8" height="44" rx="4"/>
    <rect class="vp-b" x="80"  y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="94"  y="232" width="8" height="44" rx="4"/>
    <rect class="vp-b" x="108" y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="122" y="232" width="8" height="44" rx="4"/>
    <rect class="vp-b" x="136" y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="150" y="232" width="8" height="44" rx="4"/>
    <rect class="vp-b" x="164" y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="178" y="232" width="8" height="44" rx="4"/>
    <rect class="vp-b" x="192" y="232" width="8" height="44" rx="4"/><rect class="vp-b" x="206" y="232" width="8" height="44" rx="4"/>
  </g>
  <g transform="translate(300 252)"><g class="vp-reel"><use href="#vp-reel"/></g></g>
  <g transform="translate(350 210) scale(.72)"><g class="vp-reel vp-reel2"><use href="#vp-reel"/></g></g>
  <g class="vp-done"><circle cx="312" cy="40" r="24" fill="#00D4A3"/><path d="M301 40 l8 8 15 -17" fill="none" stroke="#04342C" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></g>
</svg>
SVG;
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  .cvg-vp {
    --vp-bg: #0A0A0A;
    --vp-line: #1E2A27;
    --vp-line-2: #2A3A36;
    --vp-mint: #00D4A3;
    --vp-mint-l: #5FF0C8;
    --vp-ink: #04342C;
    --vp-text: #F2F5F4;
    --vp-muted: #8FA39E;
    --vp-ease: cubic-bezier(.2, .9, .2, 1);
    position: relative;
    overflow: hidden;
    padding: 120px 0 110px;
    background: var(--vp-bg);
    color: var(--vp-text);
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    line-height: 1.65;
  }

  .cvg-vp *, .cvg-vp *::before, .cvg-vp *::after { box-sizing: border-box }

  /* background: mint glow + halka grid */
  .cvg-vp::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
      radial-gradient(40% 30% at 12% 6%, rgba(0, 212, 163, .16), transparent 70%),
      radial-gradient(35% 30% at 92% 60%, rgba(0, 212, 163, .10), transparent 70%);
    pointer-events: none;
  }

  .cvg-vp::after {
    content: "";
    position: absolute;
    inset: 0;
    background-image: linear-gradient(rgba(242, 245, 244, .035) 1px, transparent 1px), linear-gradient(90deg, rgba(242, 245, 244, .035) 1px, transparent 1px);
    background-size: 64px 64px;
    -webkit-mask-image: linear-gradient(180deg, #000 0%, transparent 35%, transparent 70%, #000 100%);
    mask-image: linear-gradient(180deg, #000 0%, transparent 35%, transparent 70%, #000 100%);
    pointer-events: none;
  }

  .cvg-vp .cvg-vp-wrap {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 32px;
  }

  /* ---------- Heading ---------- */
  .cvg-vp .cvg-vp-head { max-width: 720px; margin: 0 auto; text-align: center }

  .cvg-vp .cvg-vp-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 16px;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--vp-mint);
  }

  .cvg-vp .cvg-vp-eyebrow::before,
  .cvg-vp .cvg-vp-eyebrow::after { content: ""; width: 30px; height: 2px; background: currentColor }

  .cvg-vp .cvg-vp-h2 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: clamp(36px, 5vw, 64px);
    font-weight: 700;
    line-height: 1.05;
    letter-spacing: -.03em;
    color: var(--vp-text);
    text-transform: none;
  }

  .cvg-vp .cvg-vp-h2 span { color: var(--vp-mint) }

  .cvg-vp .cvg-vp-lead {
    margin: 22px auto 0;
    max-width: 640px;
    font-size: 17px;
    color: var(--vp-muted);
  }

  /* ---------- Timeline ---------- */
  .cvg-vp .cvg-vp-track { position: relative; margin-top: 72px }

  .cvg-vp .cvg-vp-line {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 50%;
    width: 2px;
    margin-left: -1px;
    background: var(--vp-line);
  }

  .cvg-vp .cvg-vp-line i {
    display: block;
    height: 100%;
    background: linear-gradient(180deg, var(--vp-mint), var(--vp-mint-l));
    box-shadow: 0 0 14px rgba(0, 212, 163, .6);
    transform-origin: top;
    transform: scaleY(var(--vp-p, 0));
  }

  .cvg-vp .cvg-vp-step {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 120px;
    align-items: center;
    padding: 48px 0;
  }

  .cvg-vp .cvg-vp-step.cvg-vp-flip .cvg-vp-art { order: 2 }

  .cvg-vp .cvg-vp-node {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 2;
    width: 58px;
    height: 58px;
    margin: -29px 0 0 -29px;
    border-radius: 50%;
    border: 2px solid var(--vp-line-2);
    background: var(--vp-bg);
    display: grid;
    place-items: center;
    font-size: 16px;
    font-weight: 700;
    color: var(--vp-muted);
    transition: background .5s, color .5s, border-color .5s, box-shadow .5s, transform .5s var(--vp-ease);
  }

  .cvg-vp .cvg-vp-step.is-in .cvg-vp-node {
    background: var(--vp-mint);
    border-color: var(--vp-mint);
    color: var(--vp-ink);
    box-shadow: 0 0 0 8px rgba(0, 212, 163, .12), 0 0 30px rgba(0, 212, 163, .45);
    transform: scale(1.06);
  }

  /* Illustration card */
  .cvg-vp .cvg-vp-art {
    position: relative;
    padding: 22px;
    overflow: hidden;
  }

  .cvg-vp .cvg-vp-art::before {
    content: attr(data-num);
    position: absolute;
    right: 18px;
    bottom: -18px;
    font-size: 150px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: -.05em;
    color: transparent;
    -webkit-text-stroke: 1.5px rgba(95, 240, 200, .12);
    pointer-events: none;
  }

  .cvg-vp .cvg-vp-art svg { position: relative; display: block; width: 100%; height: auto; overflow: visible }

  /* Text */
  .cvg-vp .cvg-vp-kicker {
    display: inline-block;
    margin: 0 0 10px;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid rgba(0, 212, 163, .35);
    background: rgba(0, 212, 163, .08);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--vp-mint-l);
  }

  .cvg-vp .cvg-vp-title {
    margin: 0 0 14px;
    font-family: 'Poppins', sans-serif;
    font-size: clamp(26px, 2.8vw, 36px);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -.02em;
    color: var(--vp-text);
    text-transform: none;
  }

  .cvg-vp .cvg-vp-title span { color: var(--vp-mint) }

  .cvg-vp .cvg-vp-text { margin: 0; max-width: 470px; font-size: 16px; color: #C9D6D2 }

  .cvg-vp .cvg-vp-chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 22px 0 0; padding: 0; list-style: none }

  .cvg-vp .cvg-vp-chips li {
    margin: 0;
    padding: 7px 14px;
    border-radius: 999px;
    border: 1px solid var(--vp-line-2);
    font-size: 13px;
    font-weight: 500;
    color: var(--vp-text);
    background: rgba(17, 22, 20, .7);
  }

  .cvg-vp .cvg-vp-chips li::before { content: "✓"; margin-right: 7px; color: var(--vp-mint); font-weight: 700 }

  /* CTA */
  .cvg-vp .cvg-vp-cta { display: flex; justify-content: center; margin-top: 56px }

  .cvg-vp .cvg-vp-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    height: 54px;
    padding: 0 28px;
    border-radius: 999px;
    background: var(--vp-mint);
    color: var(--vp-ink);
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: transform .3s, box-shadow .3s;
  }

  .cvg-vp .cvg-vp-btn:hover { color: var(--vp-ink); transform: translateY(-2px); box-shadow: 0 14px 36px rgba(0, 212, 163, .35) }

  .cvg-vp .cvg-vp-btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.4; stroke-linecap: round; transition: transform .3s }

  .cvg-vp .cvg-vp-btn:hover svg { transform: translate(3px, -3px) }

  /* ---------- Scroll reveal ---------- */
  .cvg-vp.cvg-vp-js .cvg-vp-art,
  .cvg-vp.cvg-vp-js .cvg-vp-copy {
    opacity: 0;
    transform: translateY(44px);
    transition: opacity .9s var(--vp-ease), transform .9s var(--vp-ease);
  }

  .cvg-vp.cvg-vp-js .cvg-vp-copy { transition-delay: .12s }

  .cvg-vp.cvg-vp-js .is-in .cvg-vp-art,
  .cvg-vp.cvg-vp-js .is-in .cvg-vp-copy { opacity: 1; transform: none }

  /* ---------- SVG animations (sirf jab step screen par ho) ---------- */
  .cvg-vp svg * { transform-box: fill-box; transform-origin: center }
  .cvg-vp .cvg-vp-art svg * { animation-play-state: paused }
  .cvg-vp .is-in .cvg-vp-art svg * { animation-play-state: running }

  .cvg-vp .vp-spark { animation: vpTwinkle 2.4s ease-in-out infinite }
  .cvg-vp .vp-spark2 { animation-delay: -1.2s }
  @keyframes vpTwinkle { 0%, 100% { opacity: .25; transform: scale(.7) rotate(0) } 50% { opacity: 1; transform: scale(1.1) rotate(45deg) } }

  /* 01 typewriter */
  .cvg-vp .vp-paper { animation: vpPaper 6s var(--vp-ease) infinite }
  @keyframes vpPaper { 0% { transform: translateY(70px) } 70%, 88% { transform: translateY(0) } 100% { transform: translateY(70px) } }
  .cvg-vp .vp-type { stroke: #04342C; stroke-width: 6; stroke-linecap: round; stroke-dasharray: 120; stroke-dashoffset: 120; animation: vpType 6s linear infinite }
  .cvg-vp .vp-type.vp-mint { stroke: #00D4A3 }
  .cvg-vp .vp-t2 { animation-name: vpType2 } .cvg-vp .vp-t3 { animation-name: vpType3 } .cvg-vp .vp-t4 { animation-name: vpType4 } .cvg-vp .vp-t5 { animation-name: vpType5 }
  @keyframes vpType  { 0%, 4% { stroke-dashoffset: 120 } 16%, 90% { stroke-dashoffset: 0 } 100% { stroke-dashoffset: 120 } }
  @keyframes vpType2 { 0%, 16% { stroke-dashoffset: 120 } 28%, 90% { stroke-dashoffset: 0 } 100% { stroke-dashoffset: 120 } }
  @keyframes vpType3 { 0%, 28% { stroke-dashoffset: 120 } 40%, 90% { stroke-dashoffset: 0 } 100% { stroke-dashoffset: 120 } }
  @keyframes vpType4 { 0%, 40% { stroke-dashoffset: 120 } 52%, 90% { stroke-dashoffset: 0 } 100% { stroke-dashoffset: 120 } }
  @keyframes vpType5 { 0%, 52% { stroke-dashoffset: 120 } 64%, 90% { stroke-dashoffset: 0 } 100% { stroke-dashoffset: 120 } }
  .cvg-vp .vp-key { animation: vpKey .5s ease-in-out infinite }
  .cvg-vp .vp-k2 { animation-delay: -.15s } .cvg-vp .vp-k3 { animation-delay: -.3s } .cvg-vp .vp-k4 { animation-delay: -.08s } .cvg-vp .vp-k5 { animation-delay: -.38s } .cvg-vp .vp-k6 { animation-duration: 1.5s }
  @keyframes vpKey { 0%, 100% { transform: translateY(0); fill: #F2F5F4 } 50% { transform: translateY(3px); fill: #5FF0C8 } }

  /* 02 storyboard */
  .cvg-vp .vp-panel { opacity: 0; animation: vpPanel 7s var(--vp-ease) infinite }
  .cvg-vp .vp-p2 { animation-delay: .5s } .cvg-vp .vp-p3 { animation-delay: 1s } .cvg-vp .vp-p4 { animation-delay: 1.5s } .cvg-vp .vp-p5 { animation-delay: 2s } .cvg-vp .vp-p6 { animation-delay: 2.5s }
  @keyframes vpPanel { 0% { opacity: 0; transform: scale(.6) rotate(-4deg) } 8%, 85% { opacity: 1; transform: none } 95%, 100% { opacity: 0; transform: scale(.9) } }
  .cvg-vp .vp-sketch { animation-delay: inherit; fill: none; stroke: #04342C; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round }
  .cvg-vp .vp-sketch * { stroke-dasharray: 220; stroke-dashoffset: 220; animation: vpSketch 7s ease-out infinite; animation-delay: inherit }
  .cvg-vp .vp-sketch-mint { stroke: #00D4A3; stroke-width: 6 }
  @keyframes vpSketch { 0%, 6% { stroke-dashoffset: 220 } 20%, 100% { stroke-dashoffset: 0 } }
  .cvg-vp .vp-pencil { animation: vpPencil 7s ease-in-out infinite }
  @keyframes vpPencil {
    0% { transform: translate(110px, 120px) } 14% { transform: translate(206px, 116px) } 24% { transform: translate(300px, 120px) }
    34% { transform: translate(110px, 210px) } 44% { transform: translate(206px, 206px) } 54%, 80% { transform: translate(300px, 210px) } 100% { transform: translate(110px, 120px) }
  }

  /* 03 animation */
  .cvg-vp .vp-bounce { animation: vpBounce 1.3s cubic-bezier(.45, 0, .55, 1) infinite; transform-origin: 50% 100% }
  @keyframes vpBounce {
    0%, 100% { transform: translateY(0) scale(1.12, .86) } 12% { transform: translateY(-8px) scale(.92, 1.1) }
    50% { transform: translateY(-96px) scale(1, 1) } 88% { transform: translateY(-8px) scale(.95, 1.06) }
  }
  .cvg-vp .vp-shadow { animation: vpShadow 1.3s cubic-bezier(.45, 0, .55, 1) infinite }
  @keyframes vpShadow { 0%, 100% { transform: scale(1.1); opacity: .55 } 50% { transform: scale(.55); opacity: .22 } }
  .cvg-vp .vp-playhead { animation: vpHead 5.2s linear infinite }
  @keyframes vpHead { from { transform: translateX(0) } to { transform: translateX(280px) } }

  /* 04 final */
  .cvg-vp .vp-progress { transform-origin: 0 50%; animation: vpProg 5s ease-in-out infinite }
  @keyframes vpProg { 0% { transform: scaleX(0) } 70%, 92% { transform: scaleX(1) } 100% { transform: scaleX(0) } }
  .cvg-vp .vp-done { animation: vpDone 5s var(--vp-ease) infinite }
  @keyframes vpDone { 0%, 70% { transform: scale(0); opacity: 0 } 78% { transform: scale(1.2); opacity: 1 } 84%, 94% { transform: scale(1); opacity: 1 } 100% { transform: scale(0); opacity: 0 } }
  .cvg-vp .vp-b { animation: vpBar 1.1s ease-in-out infinite; transform-origin: 50% 50% }
  .cvg-vp .vp-b:nth-child(2n) { animation-delay: -.3s } .cvg-vp .vp-b:nth-child(3n) { animation-delay: -.55s } .cvg-vp .vp-b:nth-child(4n+1) { animation-delay: -.8s; animation-duration: .9s }
  @keyframes vpBar { 0%, 100% { transform: scaleY(.25) } 50% { transform: scaleY(1) } }
  .cvg-vp .vp-reel { animation: vpSpin 3.2s linear infinite }
  .cvg-vp .vp-reel2 { animation-duration: 2.2s; animation-direction: reverse }
  @keyframes vpSpin { to { transform: rotate(360deg) } }

  /* ---------- Tablet / phone ---------- */
  @media (max-width: 900px) {
    .cvg-vp { padding: 84px 0 80px }
    .cvg-vp .cvg-vp-wrap { padding: 0 18px }
    .cvg-vp .cvg-vp-track { margin-top: 48px }
    .cvg-vp .cvg-vp-line { left: 22px }
    .cvg-vp .cvg-vp-step { grid-template-columns: minmax(0, 1fr); gap: 26px; padding: 34px 0 34px 62px }
    .cvg-vp .cvg-vp-step .cvg-vp-art,
    .cvg-vp .cvg-vp-step.cvg-vp-flip .cvg-vp-art { order: 2 }
    .cvg-vp .cvg-vp-node { top: 34px; left: 22px; width: 44px; height: 44px; margin: 0 0 0 -22px; font-size: 14px }
    .cvg-vp .cvg-vp-art { border-radius: 20px; padding: 14px }
    .cvg-vp .cvg-vp-art::before { font-size: 96px; bottom: -10px }
    .cvg-vp .cvg-vp-lead { font-size: 15.5px }
    .cvg-vp .cvg-vp-text { font-size: 15px }
  }

  @media (max-width: 420px) {
    .cvg-vp .cvg-vp-step { padding-left: 54px }
    .cvg-vp .cvg-vp-line { left: 18px }
    .cvg-vp .cvg-vp-node { left: 18px; width: 38px; height: 38px; margin-left: -19px }
    .cvg-vp .cvg-vp-eyebrow::after { display: none }
    .cvg-vp .cvg-vp-btn { width: 100%; justify-content: center }
  }

  @media (prefers-reduced-motion: reduce) {
    .cvg-vp *, .cvg-vp *::before, .cvg-vp *::after { animation: none !important; transition: none !important }
    .cvg-vp.cvg-vp-js .cvg-vp-art, .cvg-vp.cvg-vp-js .cvg-vp-copy { opacity: 1; transform: none }
    .cvg-vp .vp-type, .cvg-vp .vp-sketch * { stroke-dashoffset: 0 }
    .cvg-vp .vp-panel, .cvg-vp .vp-done { opacity: 1 }
  }
</style>

<section class="cvg-vp" id="cvg-video-process" aria-labelledby="cvg-vp-title">
  <div class="cvg-vp-wrap">
    <div class="cvg-vp-head">
      <p class="cvg-vp-eyebrow"><?= cvg_vp_e($vpHead['eyebrow']) ?></p>
      <h2 class="cvg-vp-h2" id="cvg-vp-title"><?= cvg_vp_e($vpHead['title']) ?><span>.</span></h2>
      <p class="cvg-vp-lead"><?= cvg_vp_e($vpHead['lead']) ?></p>
    </div>

    <div class="cvg-vp-track">
      <div class="cvg-vp-line" aria-hidden="true"><i></i></div>

      <?php foreach ($vpSteps as $i => $step):
        $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
        $art = $vpArt[$step['art'] ?? ''] ?? '';
      ?>
        <article class="cvg-vp-step<?= $i % 2 === 0 ? ' cvg-vp-flip' : '' ?>">
          <span class="cvg-vp-node" aria-hidden="true"><?= $num ?></span>
          <div class="cvg-vp-art" data-num="<?= $num ?>"><?= $art ?></div>
          <div class="cvg-vp-copy">
            <h3 class="cvg-vp-title"><span><?= $num ?>.</span> <?= cvg_vp_e($step['title']) ?></h3>
            <p class="cvg-vp-text"><?= cvg_vp_e($step['text']) ?></p>
            <?php if (!empty($step['chips'])): ?>
              <ul class="cvg-vp-chips">
                <?php foreach ($step['chips'] as $chip): ?><li><?= cvg_vp_e($chip) ?></li><?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cvg-vp-cta">
      <a class="cvg-vp-btn" href="<?= cvg_vp_e(function_exists('cvg_url') ? cvg_url('contact-us') : '/contact-us') ?>">Start your video
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9" /></svg>
      </a>
    </div>
  </div>
</section>

<script>
  (function () {
    var sec = document.getElementById('cvg-video-process');
    if (!sec) return;
    var steps = Array.prototype.slice.call(sec.querySelectorAll('.cvg-vp-step'));
    var track = sec.querySelector('.cvg-vp-track');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduce || !('IntersectionObserver' in window)) {
      steps.forEach(function (s) { s.classList.add('is-in'); });
      track.style.setProperty('--vp-p', 1);
      return;
    }

    sec.classList.add('cvg-vp-js');

    /* Step screen par aaye to dikhao aur us ki animation chalao */
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { e.target.classList.toggle('is-in', e.isIntersecting || e.boundingClientRect.top < 0); });
    }, { threshold: 0.25 });
    steps.forEach(function (s) { io.observe(s); });

    /* Beech ki line scroll ke saath bharti hai */
    var ticking = false;
    function update() {
      ticking = false;
      var r = track.getBoundingClientRect();
      var mark = window.innerHeight * 0.6;
      var p = (mark - r.top) / Math.max(r.height, 1);
      track.style.setProperty('--vp-p', Math.max(0, Math.min(1, p)).toFixed(3));
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
  })();
</script>
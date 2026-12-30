<?php // Dessin du ravalement. $legende = false pour cacher les mots. ?>
<div class="mur">
<svg viewBox="0 0 720 460" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Un même mur en quatre états : abîmé, nettoyé, réparé, puis peint">
<rect width="720" height="460" fill="#C9C0AB"></rect>
<path d="M0 0h180v150c-30 26-60-4-90 22S30 190 0 176zM0 330c50-24 80 14 120-4s44-10 60-4v138H0z" fill="#A69C86"></path>
<path d="M58 60l16 44-14 36 24 52-12 60 26 46M130 210l-16 40 18 34-10 50" fill="none" stroke="#5F5746" stroke-width="4"></path>
<path d="M108 74l46-10 12 40-38 16zM24 262l34 6-6 40-32-4z" fill="#8F7C62"></path>
<rect x="180" width="180" height="460" fill="#D9D2C1"></rect>
<path d="M238 60l16 44-14 36 24 52-12 60 26 46M310 210l-16 40 18 34-10 50" fill="none" stroke="#7D745F" stroke-width="3"></path>
<path d="M288 74l46-10 12 40-38 16zM204 262l34 6-6 40-32-4z" fill="#B9AB90"></path>
<rect x="360" width="180" height="460" fill="#E4E0D4"></rect>
<path d="M418 60l16 44-14 36 24 52-12 60 26 46M490 210l-16 40 18 34-10 50" fill="none" stroke="#F8F6EF" stroke-width="15" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M464 70l52-12 14 48-44 18zM380 256l42 8-8 50-38-6z" fill="#F8F6EF"></path>
<rect x="540" width="180" height="460" fill="#F2DFA9"></rect>
<path d="M180 0v460M360 0v460M540 0v460" stroke="#16221F" stroke-width="3"></path>
</svg>
<?php if ($legende ?? true): ?><div class="legende" aria-hidden="true"><span>Abîmé</span><span>Nettoyé</span><span>Réparé</span><span>Peint</span></div><?php endif ?></div>

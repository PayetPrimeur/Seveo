<?php
$over = fn(string $slot, string $lang, string $default) => $old[$lang][$slot] ?? $default;

$textRow = function (string $slot) use ($defs, $errors, $old, $over): void {
    $d = $defs[$slot]; $cur = site_text($slot); $max = $d['max']; $rows = $max > 200 ? 5 : 3;
    echo '<div class="text-row"><strong>', e($d['label']), '</strong>';
    if (str_ends_with($slot, '_icon')) {
        $sel = $over($slot, 'fr', $cur[0]);
        echo '<div class="text-cols"><label><span>Icône</span><select name="fr[', e($slot), ']">';
        foreach (icon_choices() as $k => $lab) echo '<option value="', e($k), '"', $k === $sel ? ' selected' : '', '>', e($lab), '</option>';
        echo '</select></label></div>';
        if (isset($errors[$slot])) echo '<p class="err" role="alert">', e($errors[$slot]), '</p>';
        echo '</div>';
        return;
    }
    echo '<div class="text-cols">';
    foreach (['fr' => ['Français', 0], 'en' => ['English', 1]] as $lang => [$lab, $i]) {
        $val = e($over($slot, $lang, $cur[$i]));
        echo '<label><span>', $lab, '</span>';
        if ($d['long']) echo '<textarea name="', $lang, '[', e($slot), ']" rows="', $rows, '" maxlength="', $max + 16, '" data-max="', $max, '">', $val, '</textarea>';
        else echo '<input type="text" name="', $lang, '[', e($slot), ']" maxlength="', $max + 16, '" data-max="', $max, '" value="', $val, '">';
        echo '<small class="cnt"></small></label>';
    }
    echo '</div>';
    if (isset($errors[$slot])) echo '<p class="err" role="alert">', e($errors[$slot]), '</p>';
    echo '</div>';
};

$photoCard = function (string $key) use ($imgSlots, $imgMap, $errors): void {
    $d = $imgSlots[$key];
    echo '<form method="post" enctype="multipart/form-data" class="photo-card" id="', e($key), '">', csrf_field(), '<input type="hidden" name="slot" value="', e($key), '">';
    echo '<img src="', e(site_image($key)), '" alt=""><strong>', e($d['label']), '</strong><small>', e($d['hint']), '</small>';
    if (isset($errors['img:' . $key])) echo '<p class="err" role="alert">', e($errors['img:' . $key]), '</p>';
    echo '<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" aria-label="Nouvelle photo pour ', e($d['label']), '"><div class="photo-actions"><button class="btn" name="do" value="upload" type="submit">Remplacer</button>';
    if (isset($imgMap[$key])) echo '<button class="btn del" name="do" value="reset" type="submit" formnovalidate>Photo d’origine</button>';
    echo '</div></form>';
};

$anchors = [];
foreach ($sections as $id => $s) $anchors[$id] = $s['title'];
$anchors['seo'] = 'Référencement';
?>
<div class="bar"><h1>Contenu du site</h1><a class="btn" href="/" target="_blank" rel="noopener">Voir le site</a></div>
<nav class="adm-anchors" aria-label="Aller à une page">
  <?php foreach ($anchors as $id => $label): ?><a href="#<?= e($id) ?>"><?= e($label) ?></a><?php endforeach ?>
  <a href="/admin/reseaux.php">Réseaux sociaux →</a>
</nav>
<?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
<p class="hint">Les textes et les photos sont regroupés par page. Chaque texte a une limite de caractères pour ne pas déformer la mise en page (compteur sous le champ). L’anglais est facultatif (sinon le français s’affiche). <code>*mot*</code> met un mot en doré dans un titre, <code>**mot**</code> met des mots en gras dans un texte (les étoiles ne comptent pas dans la limite). « Photo d’origine » rétablit la photo fournie avec le site.</p>

<?php foreach ($sections as $id => $sec): ?>
<section class="adm-sec adm-page" id="<?= e($id) ?>">
  <h2><?= e($sec['title']) ?></h2>
  <?php if (!empty($sec['note'])): ?><p class="hint"><?= e($sec['note']) ?></p><?php endif ?>

  <?php if (!empty($sec['logo'])): ?>
  <form method="post" enctype="multipart/form-data" class="photo-card" id="logo-form">
    <?= csrf_field() ?><input type="hidden" name="do" value="logo_save">
    <div class="logo-preview"><?= logo_html('', false) ?></div>
    <fieldset class="logo-mode">
      <legend>Type de logo</legend>
      <label for="lm-text"><input type="radio" name="logo_mode" id="lm-text" value="text"<?= logo_mode() === 'text' ? ' checked' : '' ?>> Texte (« D&amp;S SEVEO » en lettres)</label>
      <label for="lm-image"><input type="radio" name="logo_mode" id="lm-image" value="image"<?= logo_mode() === 'image' ? ' checked' : '' ?>> Image (mon logo)</label>
    </fieldset>
    <p class="hint">Logo en PNG à fond transparent (idéal), WebP ou JPG, 4 Mo maximum. Il s’affiche dans l’en-tête, sur l’accueil et en bas de page. Un logo horizontal ou carré, d’au moins 400 pixels de large, donne le meilleur rendu.</p>
    <?php if ($logoError): ?><p class="err" role="alert"><?= e($logoError) ?></p><?php endif ?>
    <input type="file" name="logo" accept="image/png,image/webp,image/jpeg" aria-label="Fichier du logo">
    <div class="photo-actions">
      <button class="btn btn-save" type="submit">Enregistrer le logo</button>
      <?php if (isset($imgMap['logo'])): ?><button class="btn del" type="submit" name="do" value="logo_remove" formnovalidate>Supprimer l’image</button><?php endif ?>
    </div>
  </form>
  <?php endif ?>

  <?php if (!empty($sec['video'])): ?>
  <form method="post" enctype="multipart/form-data" class="photo-card" id="video">
    <?= csrf_field() ?>
    <strong>Vidéo de la bannière</strong>
    <p class="hint">Vidéo MP4 (H.264) ou WebM, 15 Mo maximum (idéalement moins de 8 Mo pour que le site reste rapide), sans son, de 10 à 30 secondes en 1280 × 720. <?= $videoCur === 'off' ? 'Actuellement : aucune vidéo (la photo s’affiche).' : ($videoCur ? 'Actuellement : votre vidéo.' : 'Actuellement : vidéo provisoire fournie avec le site.') ?></p>
    <?php if ($videoError): ?><p class="err" role="alert"><?= e($videoError) ?></p><?php endif ?>
    <input type="file" name="video" accept="video/mp4,video/webm" aria-label="Nouvelle vidéo de la bannière">
    <div class="photo-actions">
      <button class="btn" name="do" value="video_upload" type="submit">Remplacer la vidéo</button>
      <?php if ($videoCur !== 'off'): ?><button class="btn del" name="do" value="video_off" type="submit" formnovalidate>Retirer la vidéo</button><?php endif ?>
      <?php if ($videoCur !== null): ?><button class="btn" name="do" value="video_reset" type="submit" formnovalidate>Vidéo d’origine</button><?php endif ?>
    </div>
  </form>
  <?php endif ?>

  <?php if ($sec['slots']): ?>
  <form method="post" class="text-form">
    <?= csrf_field() ?><input type="hidden" name="group" value="<?= e($id) ?>">
    <?php foreach ($sec['slots'] as $slot) $textRow($slot); ?>
    <div><button class="btn btn-save" type="submit" name="do" value="save">Enregistrer les textes de cette page</button></div>
  </form>
  <?php endif ?>

  <?php if ($sec['photos']): ?>
  <div class="photo-grid">
    <?php foreach ($sec['photos'] as $key) $photoCard($key); ?>
  </div>
  <?php endif ?>
</section>
<?php endforeach ?>

<section class="adm-sec adm-page" id="seo">
  <h2>Pages de référencement (mots-clés et villes)</h2>
  <p class="hint">Chaque texte doit faire entre <?= SEO_TEXT_MIN ?> et <?= SEO_TEXT_MAX ?> caractères et mentionner le nom de la ville et « D&amp;S Seveo ». Séparez les paragraphes par une ligne vide. Évitez de copier le même texte d’une ville à l’autre : Google pénalise les contenus dupliqués.</p>
  <?php foreach (seo_keywords() as $k => $kw): $gid = 'seo-' . $k; ?>
  <details class="seo-edit" id="<?= e($gid) ?>"<?= ($openGroup === $gid || $openGroup === 'seo-' . $k) ? ' open' : '' ?>>
    <summary><?= e($kw['label']) ?></summary>
    <div class="photo-grid"><?php $photoCard('seo-' . $k); ?></div>
    <form method="post" class="text-form">
      <?= csrf_field() ?><input type="hidden" name="group" value="<?= e($gid) ?>">
      <?php foreach ($cities as $c => $city): $slot = 'seo.' . $k . '.' . $c; ?>
      <div class="text-row">
        <strong><?= e($kw['label'] . ' ' . $city['in']) ?> <a class="btn-link" href="/<?= e($k . '/' . $c) ?>" target="_blank" rel="noopener">voir la page</a></strong>
        <label><textarea name="fr[<?= e($slot) ?>]" rows="12" maxlength="<?= SEO_TEXT_MAX + 40 ?>" data-max="<?= SEO_TEXT_MAX ?>" data-min="<?= SEO_TEXT_MIN ?>"><?= e($over($slot, 'fr', seo_text($k, $c))) ?></textarea>
          <small class="cnt"></small></label>
        <?php if (isset($errors[$slot])): ?><p class="err" role="alert"><?= e($errors[$slot]) ?></p><?php endif ?>
      </div>
      <?php endforeach ?>
      <div><button class="btn btn-save" type="submit" name="do" value="save">Enregistrer « <?= e($kw['label']) ?> »</button></div>
    </form>
  </details>
  <?php endforeach ?>
</section>

<script nonce="<?= CSP_NONCE ?>">
(function(){
  function upd(el){
    var n=el.value.replace(/[\r\n*]/g,'').length;
    var max=parseInt(el.getAttribute('data-max'),10), min=parseInt(el.getAttribute('data-min')||'0',10);
    var c=el.parentNode.querySelector('.cnt'); if(!c)return;
    c.textContent=n+' / '+max+' caractères'+(min?' (minimum '+min+')':'');
    c.className='cnt'+((n>max||n<min)?' bad':'');
  }
  function esc(t){return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}
  function toHtml(t){return esc(t).replace(/\*\*(.+?)\*\*/g,'<b>$1</b>').replace(/\*(.+?)\*/g,'<i>$1</i>')}
  function ser(n,out){
    n.childNodes.forEach(function(c){
      if(c.nodeType===3){out.t+=c.nodeValue.replace(/\u00a0/g,' ');return}
      if(c.nodeType!==1)return;
      var tag=c.tagName;
      if(tag==='BR'){out.t+='\n';return}
      var m=(tag==='B'||tag==='STRONG')?'**':((tag==='I'||tag==='EM')?'*':'');
      var blk=(tag==='DIV'||tag==='P');
      if(blk&&out.t&&out.t.slice(-1)!=='\n')out.t+='\n';
      out.t+=m;ser(c,out);out.t+=m;
    });
  }
  function build(el){
    var long=el.tagName==='TEXTAREA';
    var wrap=document.createElement('div');wrap.className='rte';
    var bar=document.createElement('div');bar.className='rte-bar';
    function btn(label,cls,cmd,title){
      var b=document.createElement('button');b.type='button';b.className='rte-btn '+cls;b.textContent=label;b.title=title;
      b.addEventListener('mousedown',function(e){e.preventDefault()});
      b.addEventListener('click',function(){box.focus();document.execCommand(cmd,false,null);sync()});
      bar.appendChild(b);
    }
    var box=document.createElement('div');
    box.className='rte-box'+(long?' long':'');box.contentEditable='true';box.setAttribute('role','textbox');
    box.setAttribute('aria-label',el.getAttribute('aria-label')||'Texte');
    if(long)box.style.minHeight=(parseInt(el.getAttribute('rows')||'4',10)*1.6)+'em';
    box.innerHTML=toHtml(el.value);
    btn('G','b','bold','Mettre en gras');
    if(!long&&!el.hasAttribute('data-min'))btn('Doré','g','italic','Mettre en doré');
    function sync(){
      var o={t:''};ser(box,o);var v=o.t;
      if(!long)v=v.replace(/\s+/g,' ');
      el.value=v.replace(/^\s+|\s+$/g,'');
      upd(el);
    }
    box.addEventListener('input',sync);
    box.addEventListener('keydown',function(e){if(!long&&e.key==='Enter')e.preventDefault()});
    box.addEventListener('paste',function(e){
      e.preventDefault();
      var t=(e.clipboardData||window.clipboardData).getData('text/plain').replace(/\*/g,'');
      if(!long)t=t.replace(/\s+/g,' ');
      document.execCommand('insertText',false,t);
    });
    el.style.display='none';
    el.parentNode.insertBefore(wrap,el);wrap.appendChild(bar);wrap.appendChild(box);
    el.parentNode.insertBefore(el,wrap.nextSibling);
  }
  document.querySelectorAll('[data-max]').forEach(function(el){
    upd(el);el.addEventListener('input',function(){upd(el)});
    if(el.tagName==='TEXTAREA'||el.tagName==='INPUT')build(el);
  });
  try{document.execCommand('defaultParagraphSeparator',false,'br')}catch(e){}
  document.querySelectorAll('.seo-edit').forEach(function(d){
    if(location.hash&&(location.hash==='#'+d.id||d.querySelector(location.hash)))d.open=true;
  });
  var links=[].slice.call(document.querySelectorAll('.adm-anchors a[href^="#"]'));
  var secs=links.map(function(a){return document.querySelector(a.getAttribute('href'))});
  function spy(){
    var cur=0;
    secs.forEach(function(s,i){if(s&&s.getBoundingClientRect().top<120)cur=i});
    links.forEach(function(a,i){a.classList.toggle('on',i===cur)});
    if(links[cur]&&links[cur].scrollIntoView&&links[cur].parentNode.scrollWidth>links[cur].parentNode.clientWidth){
      var n=links[cur].parentNode; n.scrollLeft=links[cur].offsetLeft-n.clientWidth/2+links[cur].offsetWidth/2;
    }
  }
  window.addEventListener('scroll',spy,{passive:true});spy();
})();
</script>

<?php
// Sección de video con metadatos VideoObject para SEO.
// Modo archivo propio:  const VIDEO_FILE = 'assets/video/miel-huejutla.mp4';  (en config/config.php)
// Modo YouTube:         const VIDEO_ID = 'ID_DEL_VIDEO';
// Si no defines ninguno de los dos, esta sección no se muestra.
$vLocal = defined('VIDEO_FILE') && VIDEO_FILE !== '';
$vYoutube = !$vLocal && defined('VIDEO_ID') && VIDEO_ID !== '';
if ($vLocal || $vYoutube):
    $vTitle = defined('VIDEO_TITLE') ? (string) VIDEO_TITLE : 'Del panal al frasco: miel artesanal de Huejutla';
    $vDesc = defined('VIDEO_DESC') ? (string) VIDEO_DESC : 'Así se cosecha, se extrae y se envasa la miel artesanal de Huejutla, Hidalgo.';
    $vNota = defined('VIDEO_NOTA') ? (string) VIDEO_NOTA : 'Video ilustrativo generado con inteligencia artificial.';
    $vDur = defined('VIDEO_DURATION') ? (string) VIDEO_DURATION : 'PT10S';
    if ($vLocal) {
        $vFile = (string) VIDEO_FILE;
        $vPosterRel = defined('VIDEO_POSTER') ? (string) VIDEO_POSTER : (string) preg_replace('/\.mp4$/i', '-poster.webp', $vFile);
        $vPath = __DIR__ . '/../' . $vFile;
        $vDate = defined('VIDEO_DATE') ? (string) VIDEO_DATE : (is_file($vPath) ? date('Y-m-d', (int) filemtime($vPath)) : date('Y-m-d'));
        $vThumb = SITE_URL . '/' . $vPosterRel;
        $vSrc = SITE_URL . '/' . $vFile;
        $vLd = [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $vTitle,
            'description' => $vDesc,
            'thumbnailUrl' => [$vThumb],
            'uploadDate' => $vDate,
            'duration' => $vDur,
            'contentUrl' => $vSrc,
        ];
    } else {
        $vid = (string) VIDEO_ID;
        $vDate = defined('VIDEO_DATE') ? (string) VIDEO_DATE : date('Y-m-d');
        $vThumb = 'https://i.ytimg.com/vi/' . rawurlencode($vid) . '/hqdefault.jpg';
        $vEmbed = 'https://www.youtube-nocookie.com/embed/' . rawurlencode($vid);
        $vLd = [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $vTitle,
            'description' => $vDesc,
            'thumbnailUrl' => [$vThumb],
            'uploadDate' => $vDate,
            'duration' => $vDur,
            'embedUrl' => $vEmbed,
            'contentUrl' => 'https://www.youtube.com/watch?v=' . rawurlencode($vid),
        ];
    }
?>
<style>
.video-frame{position:relative;width:100%;max-width:820px;aspect-ratio:16/9;margin:18px auto;border-radius:10px;overflow:hidden;background:#000}
.video-frame iframe,.video-frame img,.video-frame video{position:absolute;inset:0;width:100%;height:100%;border:0;object-fit:cover;background:#000}
.video-play{all:unset;cursor:pointer;display:block;position:absolute;inset:0}
.video-play-icon{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:76px;height:76px;border-radius:50%;background:rgba(255,255,255,.92);color:#24513d;font-size:30px;display:flex;align-items:center;justify-content:center;padding-left:6px}
.video-desc{max-width:820px;margin:0 auto;text-align:center}
</style>
<section class="section video-section">
  <div class="section-heading"><div><span class="eyebrow">Míralo en video</span><h2><?=e($vTitle)?></h2></div></div>
<?php if ($vLocal): ?>
  <div class="video-frame">
    <video controls preload="none" playsinline poster="<?=e($vThumb)?>" width="1280" height="720" title="<?=e($vTitle)?>" aria-label="<?=e($vTitle)?>">
      <source src="<?=e($vSrc)?>" type="video/mp4">
      Tu navegador no admite video HTML5. <a href="<?=e($vSrc)?>">Descarga el video</a>.
    </video>
  </div>
<?php else: ?>
  <div class="video-frame" data-embed="<?=e($vEmbed)?>?autoplay=1&amp;rel=0" data-title="<?=e($vTitle)?>">
    <button type="button" class="video-play" aria-label="Reproducir video: <?=e($vTitle)?>">
      <img src="<?=e($vThumb)?>" alt="Miniatura del video: <?=e($vTitle)?>" title="<?=e($vTitle)?>" width="480" height="360" loading="lazy">
      <span class="video-play-icon" aria-hidden="true">&#9654;</span>
    </button>
  </div>
<?php endif; ?>
  <p class="video-desc"><?=e($vDesc)?></p>
<?php if ($vNota !== ''): ?>
  <p class="video-desc"><small><?=e($vNota)?></small></p>
<?php endif; ?>
</section>
<script type="application/ld+json"><?=json_encode($vLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)?></script>
<?php if ($vYoutube): ?>
<script>
document.querySelectorAll('.video-frame').forEach(function (box) {
  var btn = box.querySelector('.video-play');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var f = document.createElement('iframe');
    f.src = box.getAttribute('data-embed');
    f.title = box.getAttribute('data-title');
    f.allow = 'accelerometer; autoplay; encrypted-media; picture-in-picture';
    f.allowFullscreen = true;
    box.innerHTML = '';
    box.appendChild(f);
  });
});
</script>
<?php endif; ?>
<?php endif; ?>

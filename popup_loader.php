<?php
$image = 'images/default_offer.jpg'; // fallback image
if (file_exists('popup_config.txt')) {
    $filename = trim(file_get_contents('popup_config.txt'));
    $image = 'images/' . $filename;
}
?>

<div id="popupModal" style="position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
  <div style="position: relative; margin: 10% auto; padding: 0; width: 80%; max-width: 500px; background: white; border-radius: 10px; box-shadow: 0 0 10px #000;">
    <span onclick="document.getElementById('popupModal').style.display='none'" style="position: absolute; top: 10px; right: 20px; font-size: 30px; cursor: pointer;">&times;</span>
    <img src="<?php echo $image; ?>" alt="Popup Image" style="width: 100%; border-radius: 10px 10px 0 0;">
  </div>
</div>

<script>
  window.onload = function() {
    document.getElementById('popupModal').style.display = 'block';
  };
</script>

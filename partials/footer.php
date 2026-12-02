<footer><img class="logo-img" src="assets/img/logo-wide.png" alt="Xon Atir Parfum"><div>© <?= date('Y') ?> <?= e(SHOP_NAME) ?> Parfum. Barcha huquqlar himoyalangan.</div></footer>
<div class="product-modal" id="product-modal" hidden>
  <div class="product-modal-backdrop" data-modal-close></div>
  <section class="product-modal-panel" role="dialog" aria-modal="true" aria-labelledby="product-modal-title">
    <button class="product-modal-close" type="button" aria-label="Yopish" data-modal-close>&times;</button>
    <img class="product-modal-image" id="product-modal-image" src="" alt="">
    <div class="product-modal-content">
      <span class="product-modal-category" id="product-modal-category"></span>
      <h2 id="product-modal-title" data-lang-ignore></h2>
      <p class="product-modal-description" id="product-modal-description"></p>
      <label for="product-modal-size">Hajmni tanlang</label>
      <select id="product-modal-size"></select>
      <div class="product-modal-price" id="product-modal-price"></div>
      <a class="btn product-modal-order" id="product-modal-order" href="#">Savat</a>
    </div>
  </section>
</div>
<button id="top" aria-label="Tepaga">↑</button>
<script src="assets/language.js?v=20261202e"></script>
<script src="assets/app.js?v=20261202e"></script>
</body>

</html>
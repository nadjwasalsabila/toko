<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == '') ? "" : "collapsed" ?>" href="/">
          <i class="bi bi-grid"></i>
          <span>Home</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'keranjang') ? "" : "collapsed" ?>" href="keranjang">
          <i class="bi bi-cart-check"></i>
          <span>Keranjang</span>
        </a>
      </li><!-- End keranjang Nav -->

      <?php
      if (session()->get('role') == 'admin') {
      ?>
      <!-- munculkan menu produk -->    

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'produk') ? "" : "collapsed" ?>" href="<?= base_url('produk') ?>">
          <i class="bi bi-receipt"></i>
          <span>Produk</span>
        </a>
      </li><!-- End produk Nav -->

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'diskon') ? "" : "collapsed" ?>" href="<?= base_url('diskon') ?>">
          <i class="bi bi-tags"></i>
          <span>Diskon</span>
        </a>
      </li><!-- End diskon Nav -->

      <li class="nav-item">
        <a class="nav-link <?php echo (uri_string() == 'pembelian') ? "" : "collapsed" ?>" href="<?= base_url('pembelian') ?>">
          <i class="bi bi-cart"></i>
          <span>Pembelian</span>
        </a>
      </li><!-- End pembelian Nav -->
      <?php
      }
      ?>

      <li class="nav-item">
          <a class="nav-link <?php echo (uri_string() == 'history') ? "" : "collapsed" ?>" href="history">
              <i class="bi bi-person"></i>
              <span>History</span>
          </a>
      </li><!-- End History Nav -->

    </ul>

  </aside><!-- End Sidebar-->
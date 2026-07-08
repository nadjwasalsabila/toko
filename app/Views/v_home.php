<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
if (session()->getFlashData('success')) {
?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
}
?>

<!-- Table with stripped rows -->
<div class="row">
    <?php foreach ($products as $key => $item) : ?>         
            <div class="col-lg-6">
                <?= form_open('keranjang') ?>
                    <?php
                    $hargaAwal = $item['harga'];
                    $hargaDiskon = $hargaAwal;
                    if (isset($discount) && !empty($discount)) {
                        $hargaDiskon = $hargaAwal - $discount['nominal'];
                    }

                    echo form_hidden('id', $item['id']);
                    echo form_hidden('nama', $item['nama']);
                    echo form_hidden('harga', $hargaAwal);
                    echo form_hidden('foto', $item['foto']);
                    ?>
                <div class="card">
                    <div class="card-body">
                        <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                        <h5 class="card-title"><?= $item['nama'] ?><br>
                            <?php if (isset($discount) && !empty($discount)) : ?>
                                <del class="text-danger" style="font-size: 0.8em;"><?= number_to_currency($hargaAwal, 'IDR') ?></del> 
                            <?php endif; ?>
                            <?= number_to_currency($hargaDiskon, 'IDR') ?>
                        </h5>
                        <button type="submit" class="btn btn-info rounded-pill text-white">Beli</button>   
                    </div>
                </div>
                <?= form_close() ?>
            </div> 
    <?php endforeach ?> 
</div>
<!-- End Table with stripped rows -->
<?= $this->endSection() ?>
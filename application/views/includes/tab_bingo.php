<div class="row" style="margin-top: 20px">
    <div class="col-xs-12 bingobook">
        <div class="box-body2" style="background: #fff">
            <section class="content">
                <div class="row">
                    <div class="containerss">
                        <div class="content-box" style="padding:0px;border:none">
                            <form method="post" action="<?php echo base_url() ?>productivity/insertbingo" enctype="multipart/form-data">
                                <div class="col-md-12" style="padding: 0">
                                    <div class="col-md-6">
                                        <br>
                                        <b style="font-size: 14px;"><red>*</red>Nama Pemegang Polis</b>
                                        <div style="margin-top: 10px;">
                                            <input type="text" id="name" name="name" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                        </div>
                                    </div>
                                    <div style="display: none">
                                        <div class="col-md-6">
                                            <br>
                                            <b style="font-size: 14px"><red>*</red>Email</b>
                                            <div style="margin-top: 10px;">
                                                <input type="email" id="email" name="email" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="clear"></div>
                                        <hr style="border: 1px solid #BBB;width: 85%;margin:40px 50px">
                                        <div class="col-md-6">
                                            <b style="font-size: 14px;">Address</b>
                                            <div style="margin-top: 10px;">
                                                <input type="text" id="address" name="address" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <b style="font-size: 14px"><red>*</red>Phone</b>
                                            <div style="margin-top: 10px;">
                                                <input type="text" id="phone" name="phone" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="clear"></div>
                                        <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                        <div class="col-md-6">
                                            <b style="font-size: 14px;"><red>*</red>NIK</b>
                                            <div style="margin-top: 10px;">
                                                <input type="text" id="nik" name="nik" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        </div>
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Jenis Dokumen</b>
                                        <br><br>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_polis" name="jenis" value="polis" checked>
                                            <label for="radio_polis">No Polis</label>
                                        </div>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_spaj" name="jenis" value="spaj">
                                            <label for="radio_spaj">No. SPAJ</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div id="divPolis">
                                        <div class="col-md-6">
                                            <b style="font-size: 14px;"><red>*</red>No Polis</b>
                                            <div style="margin-top: 10px;">
                                                <input type="text" id="polis" name="polis" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        </div>
                                        <div class="clear"></div>
                                        <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    </div>
                                    <div id="divSpaj">
                                        <div class="col-md-6">
                                            <b style="font-size: 14px;"><red>*</red>No. SPAJ</b>
                                            <div style="display: flex; margin-top: 10px;">
                                                <input type="text" id="spaj" name="spaj" class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        </div>
                                        <div class="clear"></div>
                                        <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    </div>
                                     <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Premi</b>
                                        <div style="margin-top: 10px;">
                                            <input type="text" id="premi_bulanan" name="premi_bulanan" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Pilihan Produk</b>
                                        <br><br>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_konvensional" name="produk" value="konvensional" checked>
                                            <label for="radio_konvensional">New Polis</label>
                                        </div>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_tradisional" name="produk" value="tradisional">
                                            <label for="radio_tradisional">Upgrade Polis</label>
                                        </div>
                                    </div>
                                    <hr class="mobile" style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Termin Pembayaran</b>
                                        <br><br>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_1bln" name="termin" value="1" checked>
                                            <label for="radio_1bln">per/bulan</label>
                                        </div>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_3bln" name="termin" value="3">
                                            <label for="radio_3bln">per/3 bulan</label>
                                        </div>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_6bln" name="termin" value="6">
                                            <label for="radio_6bln">per/6 bulan</label>
                                        </div>
                                        <div class="radio-container">
                                            <input type="radio" id="radio_1thn" name="termin" value="12">
                                            <label for="radio_1thn">per/tahun</label>
                                        </div>
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>API</b>
                                        <div style="margin-top: 10px;">
                                            <input type="text" readonly id="api" name="api" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;background-color: #EFEFEF">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Upload screenshot ilustrasi</b>
                                        <div style="margin-top: 10px;">
                                            <input type="file" id="ilustrasi" name="ilustrasi" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <!-- <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Upload KTP</b>
                                        <div style="margin-top: 10px;">
                                            <input type="file" id="ktp" name="ktp" class="form__input" required style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                        </div>
                                    </div> -->
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="col-md-6">
                                        <b style="font-size: 14px;"><red>*</red>Upload bukti bayar</b>
                                        <div style="margin-top: 10px;">
                                            <input type="file" id="bukti" name="bukti" required class="form__input" style="border-radius: 20px;width:90%;margin-top: 10px; padding: 10px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                    <div class="clear"></div>
                                    <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    <div class="pull-right" style="margin-right: 100px;">
                                        <a>
                                            <button type="submit" class="btn-start" style="padding:6px 30px" id="btsave_nasabah">Submit</button>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
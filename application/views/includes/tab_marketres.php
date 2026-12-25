<div class="row" style="margin-top: -15px !important;">
    <div class="col-xs-12">
        <div class="box-bodys">
            <div class="d_none">
                <div class="nav-container">
                  <ul class="nav nav-tabs" style="width: 100%">
                    <li class="active"  style="width: 18.5%; margin-right: 1.5%">
                      <a href="#profile" id="tab1" aria-selected="false" style="width:100%; font-size: 20px; display: block;">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/goals.png" alt="Goals Icon" />
                          Profile
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Financial Goals</p>
                        </div>
                      </a>
                    </li>
                    <li style="width: 18.5%; margin-right: 1.5%">
                      <a href="#goals" id="tab2" aria-selected="false" style="width:100%; font-size: 20px; display: block;">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;margin-top: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/goals.png" alt="Goals Icon" />
                          Goals
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Financial Goals</p>
                        </div>
                      </a>
                    </li>
                    <li style="width: 18.5%; margin-right: 1.5%">
                      <a href="#savings" aria-selected="false" style="width:100%; font-size: 20px;" id="tab3">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/money.png" alt="Saving Icon" />
                          Savings
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">My Savings</p>
                        </div>
                      </a>
                    </li>
                    <li style="width: 18.5%; margin-right: 1.5%">
                      <a href="#spending" style="width:100%; font-size: 20px;" id="tab4" aria-selected="false">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/spending.png" alt="Spending Icon" />
                          Spending
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Tipe Spending Saya</p>
                        </div>
                      </a>
                    </li>
                    <li style="width: 18.5%; margin-right: 1.5%">
                      <a href="#protection" style="width:100%;font-size: 20px;" id="tab5" aria-selected="false">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/protect.png" alt="Protection Icon" />
                          Protection
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Jenis proteksi yang di miliki</p>
                        </div>
                      </a>
                    </li>
                    <li style="width: 18.5%">
                      <a href="#investment" style="width:100%; font-size: 20px;" id="tab6" aria-selected="false">
                        <div style="display: flex; flex-direction: column; align-items: flex-start; margin-left: 10px;">
                          <img width="32px" src="<?php echo base_url() ?>dist/img/icon/invest.png" alt="Protection Icon" />
                          Investment
                          <br>
                          <br>
                          <p style="font-family: Montserrat;font-size: 10px;font-weight: 300;">Jenis investasi yang di miliki</p>
                        </div>
                      </a>
                    </li>
                  </ul>
                </div>
            </div>
            <div class="nav-tabs-custom" style="margin-top: 25px;box-shadow: none">

                <div class="tab-content" style="padding:0;border:none">
                    <div class="tab-pane active" id="profile">
                        
                        <div class="content-box">
                        
                            <table style="width: 100%;">
                                <tr>
                                    <td colspan="2">
                                        <h4 style="margin-left: 50px"><b>Questionaire Profile</b></h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <br>
                                        <b style="font-size: 14px;margin-left: 50px;">Nama</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="txtname" name="name" required class="form__input" style="border-radius: 20px;width:80%;margin-top: 10px; padding: 10px;">
                                        </div>
                                        <div class="error" style="margin-top: 18px;margin-left: 50px" id="error_name"></div>
                                    </td>
                                    <td>
                                        <br>
                                        <b style="font-size: 14px">Email</b>
                                        <div style="display: flex; margin-top: 10px;">
                                            <input type="email" id="txtemail" name="email" required class="form__input" style="border-radius: 20px;width:80%;margin-top: 10px; padding: 10px;">
                                        </div>
                                        <div class="error" style="margin-top: 18px;" id="error_email"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b style="font-size: 14px;margin-left: 50px;">Address</b>
                                        <div style="display: flex;margin-left: 50px; margin-top: 10px;">
                                            <input type="text" id="txtaddress" name="address" class="form__input" style="border-radius: 20px;width:80%;margin-top: 10px; padding: 10px;">
                                        </div>
                                        <div class="error" style="margin-top: 18px;margin-left: 50px" id="error_address"></div>
                                    </td>
                                    <td>
                                        <br>
                                        <b style="font-size: 14px">Phone</b>
                                        <div style="display: flex; margin-top: 10px;">
                                            <input type="text" id="txtphone" name="phone" class="form__input" required style="border-radius: 20px;width:80%;margin-top: 10px; padding: 10px;">
                                        </div>
                                        <div class="error" style="margin-top: 18px;" id="error_phone"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <br/><br/><br/>
                                        <!-- <hr style="border: 1px solid #BBB;width: auto;margin:40px 50px"> -->
                                    </td>
                                </tr>
                            </table>

                            <!-- Add the red Next button -->
                            <!-- <button class="next-button">Next</button> -->
                        </div>

                    </div>

                    <div class="tab-pane" id="goals">
                      <div class="containers">
                        <div class="content-box" style="padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">My financial goals (maksimal pilih 3)</div>
                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Melunasi hutang dan bisa bernapas lega">&nbsp;
                            Melunasi hutang dan bisa bernapas lega</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Membeli rumah pertama & bebas dari kontraktor">&nbsp;
                            Membeli rumah pertama & bebas dari kontraktor</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menikmati hidup ( travelling, melakukan hobi, beli mobil )">&nbsp;
                            Menikmati hidup ( travelling, melakukan hobi, beli mobil )</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan anak bisa kuliah di tempat terbaik">&nbsp;
                            Menyiapkan anak bisa kuliah di tempat terbaik</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain">&nbsp;
                            Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Menyiapkan warisan">&nbsp;
                            Menyiapkan warisan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Charity & kegiatan sosial">&nbsp;
                            Charity & kegiatan sosial</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Ibadah keagamaan">&nbsp;
                            Ibadah keagamaan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="goals" class="goals" value="Lainnya">&nbsp;
                            Lainnya</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_goals"></div>

                          <!-- Add the red Next button -->
                          <!-- <button class="next-button">Next</button> -->
                        </div>
                      </div>

                    </div>
                    <div class="tab-pane" id="savings">
                      <div class="containers">
                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Cara Saya menabung setiap bulan</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Jumlahnya rutin & konsisten setiap bulan">&nbsp;
                            Jumlahnya rutin & konsisten setiap bulan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Rutin nabung bila ada maunya (beli rumah/liburan/hobi)">&nbsp;
                            Rutin nabung bila ada maunya (beli rumah/liburan/hobi)</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Menabung jika ada uang lebih">&nbsp;
                            Menabung jika ada uang lebih</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Hampir setiap bulan, uang habis terus">&nbsp;
                            Hampir setiap bulan, uang habis terus</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="saving" class="saving" value="Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain">&nbsp;
                            Menyiapkan pesiun yang asik & tidak bergantung dengan orang lain</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_saving"></div>
                        </div>

                        <div class="content-box"  style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Dana darurat yang saya miliki</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Di atas 6 kali pengeluaran bulanan">&nbsp;
                            Di atas 6 kali pengeluaran bulanan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="3-6 kali pengeluaran bulanan">&nbsp;
                            3-6 kali pengeluaran bulanan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Dibawah 3 kali pengeluaran bulanan">&nbsp;
                            Dibawah 3 kali pengeluaran bulanan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="dana" class="dana" value="Tidak punya ( Kadang ada/ tidak ada )">&nbsp;
                            Tidak punya ( Kadang ada/ tidak ada )</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_dana"></div>
                        </div>

                        <div class="content-box" style="height: 270px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Rutin menyisihkan 10-20% penghasilan untuk dana masa depan ( pendidikan anak & pensiun )</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="pensiun" class="pensiun" value="Ya">&nbsp;
                            Ya</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="pensiun" class="pensiun" value="Tidak">&nbsp;
                            Tidak</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_pensiun"></div>

                        </div>
                      </div>

                    </div>
                    <div class="tab-pane" id="spending">
                      <div class="containers">
                        <div class="content-box" style="margin-bottom: 0px; padding:30px">

                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Tipe spending saya</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value=">Merencanakan dan mencatat semua pembelian">&nbsp;
                            Merencanakan dan mencatat semua pembelian</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Merencanakan pembelian tapi tidak mencatat">&nbsp;
                            Merencanakan pembelian tapi tidak mencatat</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Cenderung spontan tanpa perencanaan sebelumnya">&nbsp;
                            Cenderung spontan tanpa perencanaan sebelumnya</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="spending" class="spending" value="Membeli semua barang yang saya mau">&nbsp;
                            Membeli semua barang yang saya mau</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_spending"></div>

                        </div>

                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Total spending saya</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="10%-30% dari penghasilan /bln">&nbsp;
                            >10%-30% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="30%-50% dari penghasilan /bln">&nbsp;
                            30%-50% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value="50%-70% dari penghasilan /bln">&nbsp;
                            50%-70% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="amount" class="amount" value=">70% dari penghasilan /bln">&nbsp;
                            >70% dari penghasilan /bln</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_amount"></div>

                          <!-- <button class="next-button ">Next</button> -->
                        </div>
                      </div>
                    </div>
                    <div class="tab-pane" id="protection">
                      <div class="containers">
                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Jenis proteksi yang saya miliki saat ini (Boleh pilih lebih dari satu)</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Asuransi jiwa">&nbsp;
                            Asuransi jiwa</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Kartu asuransi rumah sakit (pribadi / kantor)">&nbsp;
                            Kartu asuransi rumah sakit (pribadi / kantor)</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Sakit kritis">&nbsp;
                            Sakit kritis</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Warisan">&nbsp;
                            Warisan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="proteksi" class="proteksi" value="Belum memiliki asuransi">&nbsp;
                            Belum memiliki asuransi</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_proteksi"></div>

                        </div>

                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Alokasi budget rutin untuk proteksi</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="10%-30% dari penghasilan /bln">&nbsp;
                            10%-30% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="30%-50% dari penghasilan /bln">&nbsp;
                            30%-50% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value="50%-70% dari penghasilan /bln">&nbsp;
                            50%-70% dari penghasilan /bln</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="budget" class="budget" value=">70% dari penghasilan /bln">&nbsp;
                            >70% dari penghasilan /bln</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_budget"></div>

                        </div>
                      </div>
                    </div>

                    <div class="tab-pane" id="investment">
                      <div class="containers">
                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Apakah saya rutin berinvestasi</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" class="investasi" value="Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi">&nbsp;
                            Ya, saya selalu menyisihkan sebagian penghasilan saya untuk berinvestasi</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" class="investasi" value="Kadang-kadang sesuai keadaan">&nbsp;
                            Kadang-kadang sesuai keadaan</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="investasi" class="investasi" value="Tidak, saya tidak berinvestasi">&nbsp;
                            Tidak, saya tidak berinvestasi</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_investment"></div>

                        </div>

                        <div class="content-box" style="margin-bottom: 0px; padding:30px">
                          <div style="font-family: Montserrat;font-size: 15px;font-weight: 700;line-height: 18.29px;">Saya berinvestasi di ( boleh pilih lebih dari satu )</div>

                          <div style="margin-top: 14px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Logam mulia">&nbsp;
                            Logam mulia</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Deposito">&nbsp;
                            Deposito</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Obligasi">&nbsp;
                            Obligasi</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Reksa dana">&nbsp;
                            Reksa dana</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Saham">&nbsp;
                            Saham</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Peer to peer landing">&nbsp;
                            Peer to peer landing</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Properti">&nbsp;
                            Properti</label>
                          </div>
                          <div style="margin-top: 10px;">
                            <label style="font-family: Montserrat;font-size: 15px;font-weight: 400;line-height: 18.29px"><input type="checkbox" name="rencana" class="rencana" value="Valuta asing">&nbsp;
                            Valuta asing</label>
                          </div>
                          <div class="error" style="margin-top: 18px" id="error_rencana"></div>

                          <!-- <a id="mn-client" href="<?php echo base_url(); ?>checkfin/result"><button class="next-button">Next</button></a> -->
                        </div>
                      </div>
                    </div>
                </div>
            </div>

            <div class="text-right" style="width: 100%;margin-top:25px; padding-right: 40px">
              <button type="button" class="btn-start" style="padding:6px 30px" id="btnext">Next</button>
              <button type="button" class="btn-start d_none" style="padding:6px 30px" id="btsubmit">Submit</button>
            </div>
        </div>
    </div>
</div>
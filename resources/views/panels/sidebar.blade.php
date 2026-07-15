{{-- vertical-menu --}}
@if($configData['mainLayoutType'] == 'vertical-menu')
<div class="main-menu menu-fixed @if($configData['theme'] === 'light') {{"menu-light"}} @else {{'menu-dark'}} @endif menu-accordion menu-shadow" data-scroll-to-active="true">
	<div class="navbar-header">
		<ul class="nav navbar-nav" style="display: flex; flex-direction: row;">
			<li class="nav-item" style="width:80%;">
				<a class="navbar-brand">
					@if(Session::has('perusahaan'))
					<div class="brand-logo" style="width:100%; display:flex; align-items: center; ">
						<img src="{{ asset('logo/'.Session::get('perusahaan')->logo) }}" alt="" style="width: 100%; display: block; margin-left: auto; margin-right: auto;">
					</div>
					@endif
					<!-- <h2 class="brand-text mb-0">
            {{Session::get('perusahaan')->nama}}
          </h2> -->
				</a>
			</li>
			<li class="nav-item nav-toggle ml-auto">
				<a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
					<i class="bx bx-x d-block d-xl-none font-medium-4 primary"></i>
					<i class="toggle-icon bx bx-disc font-medium-4 d-none d-xl-block primary" data-ticon="bx-disc"></i>
				</a>
			</li>
		</ul>
	</div>
	<div class="shadow-bottom"></div>
	<div class="main-menu-content">
		@if(Auth::user()->menu != null)
		<?php $menu = json_decode(Auth::user()->menu) ?>
		<ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="lines">
			<li class="navigation-header text-truncate"><span>Halaman Utama</span></li>
			<li class="">
				<a href="{{ route('dashboard-ecommerce') }}">
					<i class="menu-livicon" data-icon="dashboard"></i>
					<span class="menu-title text-truncate">Dashboard</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@if(in_array('mlab', $menu)||in_array('mradio', $menu)||in_array('melektro', $menu)||in_array('mfisik', $menu)||in_array('mtarifpaket', $menu))
			<li class="navigation-header text-truncate"><span>Data Master</span></li>
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="list"></i><span class="menu-title text-truncate" data-i18n="Invoice">Master Pemeriksaan</span></a>
				<ul class="menu-content">
					@if(in_array('mlab', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mlab') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Laboratorium</span></a>
					</li>
					@endif
					@if(in_array('mradio', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mradio') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice">Radiologi</span></a>
					</li>
					@endif
					@if(in_array('melektro', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('melektro') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Edit">Elektromedis</span></a>
					</li>
					@endif
					@if(in_array('mfisik', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mfisik') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Add">Pemeriksaan Fisik</span></a>
					</li>
					@endif
					@if(in_array('mtarifpaket', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mtpaket') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Add">Tarif Paket</span></a>
					</li>
					@endif
				</ul>
			</li>
			@endif
			@if(in_array('mjenisperujuk', $menu)||in_array('mperujuk', $menu)||in_array('mbank', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="list"></i><span class="menu-title text-truncate" data-i18n="Invoice">Master Pendaftaran</span></a>
				<ul class="menu-content">
					@if(in_array('mjenisperujuk', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mjenis') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Jenis Perujuk</span></a>
					</li>
					@endif
					@if(in_array('mperujuk', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mperujuk') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice">Perujuk</span></a>
					</li>
					@endif
					@if(in_array('mbank', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mbank') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Edit">Bank</span></a>
					</li>
					@endif
				</ul>
			</li>
			@endif
			@if(in_array('munit', $menu)||in_array('mperusahaan', $menu)||in_array('mpegawai', $menu)||in_array('mpengguna', $menu)||in_array('mjenisbarang', $menu)||in_array('mbarang', $menu)||in_array('mvendor', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="list"></i><span class="menu-title text-truncate" data-i18n="Invoice">Master Umum</span></a>
				<ul class="menu-content">
					@if(in_array('munit', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('munit') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Unit">Unit</span></a>
					</li>
					@endif
					@if(in_array('mperusahaan', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mperusahaan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Perusahaan</span></a>
					</li>
					@endif
					@if(in_array('mpegawai', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mkaryawan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice">Pegawai</span></a>
					</li>
					@endif
					@if(in_array('mpengguna', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mpengguna') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Edit">Pengguna</span></a>
					</li>
					@endif
					@if(in_array('mjenisbarang', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mjenisbarang') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Add">Jenis Barang</span></a>
					</li>
					@endif
					@if(in_array('mbarang', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mbarang') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Add">Barang</span></a>
					</li>
					@endif
					@if(in_array('mvendor', $menu))
					<li><a class="d-flex align-items-center" href="{{ route('mvendor') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice Add">Vendor</span></a>
					</li>
					@endif
				</ul>
			</li>
			@endif
			@if(in_array('admin_pendaftaran', $menu))
			<li class="navigation-header text-truncate"><span>Admin</span></li>
			<li class="">
				<a href="{{ route('admin_pendaftaran', ['tanggal' => date('d-m-Y', strtotime(now()))]) }}">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Pendaftaran</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('pasien', $menu)||in_array('pendaftaran', $menu)||in_array('mcs', $menu)||in_array('cetakhasil', $menu))
			<li class="navigation-header text-truncate"><span>Pendaftaran</span></li>
			@if(in_array('pasien', $menu))
			<li class="">
				<a href="{{ route('listpasien') }}">
					<i class="menu-livicon" data-icon="user"></i>
					<span class="menu-title text-truncate">Pasien</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('pendaftaran', $menu))
			<li class="">
				<a href="{{ route('listpendaftaran', ['tanggal' => date('d-m-Y', strtotime(now()))]) }}">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Pendaftaran</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('mcs', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="paper-plane"></i>
					<span class="menu-title text-truncate">MCS Onsite</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('cetakhasil', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="print-doc"></i>
					<span class="menu-title text-truncate">Cetak Hasil</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@endif
			<li class="navigation-header text-truncate"><span>DATA MCU</span></li>
			<li class="">
				<a href="{{ route('list.mcu') }}">
					<i class="menu-livicon" data-icon="list"></i>
					<span class="menu-title text-truncate">MCU</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			<li class="">
				<a href="{{ route('list.hasil.mcu') }}">
					<i class="menu-livicon" data-icon="list"></i>
					<span class="menu-title text-truncate">Hasil MCU</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@if(in_array('hplab', $menu)||in_array('hpradio', $menu)||in_array('hpelektro', $menu)||in_array('hpfisik', $menu))
			<li class="navigation-header text-truncate"><span>Data Hasil Penunjang</span></li>
			@if(in_array('hplab', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="bell"></i><span class="menu-title text-truncate" data-i18n="Invoice">Laboratorium</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('hasil.lab', ['tanggal' => date('d-m-Y')]) }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Input Hasil</span></a>
					</li>
				</ul>
			</li>
			@endif
			@if(in_array('hpradio', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="bell"></i><span class="menu-title text-truncate" data-i18n="Invoice">Radiologi</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('hasil.radio', ['tanggal' => date('d-m-Y')]) }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Input Hasil</span></a>
					</li>
				</ul>
			</li>
			@endif
			@if(in_array('hpelektro', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="bell"></i><span class="menu-title text-truncate" data-i18n="Invoice">Elektromedis</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('hasil.elektro', ['tanggal' => date('d-m-Y')]) }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Input Hasil</span></a>
					</li>
				</ul>
			</li>
			@endif
			@if(in_array('hpfisik', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="bell"></i><span class="menu-title text-truncate" data-i18n="Invoice">Fisik</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('hasil.fisik', ['tanggal' => date('d-m-Y')]) }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Input Hasil</span></a>
					</li>
				</ul>
			</li>
			@endif
			@endif
			@if(in_array('psp', $menu)||in_array('tb', $menu)||in_array('mb', $menu)||in_array('pb', $menu)||in_array('rb', $menu)||in_array('ks', $menu)||in_array('so', $menu))
			<li class="navigation-header text-truncate"><span>Manajemen Inventaris</span></li>
			@if(in_array('psp', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="envelope-put"></i>
					<span class="menu-title text-truncate">Pembuatan Surat Pesanan</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('tb', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="box-add"></i>
					<span class="menu-title text-truncate">Penerimaan Barang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('mb', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="box"></i>
					<span class="menu-title text-truncate">Mutasi Barang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('pb', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="box-extract"></i>
					<span class="menu-title text-truncate">Penggunaan Barang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('rb', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="box-delete"></i>
					<span class="menu-title text-truncate">Retur Barang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('ks', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="clapboard"></i>
					<span class="menu-title text-truncate">Kartu Stok</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('so', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="list"></i>
					<span class="menu-title text-truncate">Stok Opname</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@endif
			@if(in_array('kk', $menu)||in_array('ph', $menu)||in_array('kunjungan', $menu)||in_array('pendapatan', $menu)||in_array('bukukas', $menu)||in_array('stok', $menu)||in_array('hutang', $menu))
			<li class="navigation-header text-truncate"><span>Keuangan</span></li>
			@if(in_array('kk', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="shoppingcart-out"></i>
					<span class="menu-title text-truncate">Kas Keluar</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('ph', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="shoppingcart-in"></i>
					<span class="menu-title text-truncate">Pembayaran Hutang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			<li class="navigation-header text-truncate"><span>Laporan</span></li>
			@if(in_array('kunjungan', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Kunjungan</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('pendapatan', $menu))
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="notebook"></i><span class="menu-title text-truncate" data-i18n="Invoice">Pendapatan</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('pendapatan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Pendapatan Harian</span></a>
					</li>
					<li><a class="d-flex align-items-center" href="{{ route('rekap.pendapatan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice">Rekap Pendapatan</span></a>
					</li>
				</ul>
			</li>
			@endif
			<li class=" nav-item"><a href="#"><i class="menu-livicon" data-icon="notebook"></i><span class="menu-title text-truncate" data-i18n="Invoice">Pemeriksaan</span></a>
				<ul class="menu-content">
					<li><a class="d-flex align-items-center" href="{{ route('laporan.pemeriksaan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice List">Pemeriksaan</span></a>
					</li>
					<li><a class="d-flex align-items-center" href="{{ route('rekap.pemeriksaan') }}"><i class="bx bx-right-arrow-alt"></i><span class="menu-item text-truncate" data-i18n="Invoice">Rekap Pemeriksaan</span></a>
					</li>
				</ul>
			</li>
			@if(in_array('bukukas', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Buku Kas</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('hutang', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Hutang</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@if(in_array('stok', $menu))
			<li class="">
				<a href="">
					<i class="menu-livicon" data-icon="notebook"></i>
					<span class="menu-title text-truncate">Stok</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
			@endif
			@if(Auth::user()->id_karyawan == 0)
			<li class="navigation-header text-truncate"><span>Setting</span></li>
			<li class="">
				<a href="{{ route('banner.home') }}">
					<i class="menu-livicon" data-icon="wrench"></i>
					<span class="menu-title text-truncate">Banner Home</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			<li class="">
				<a href="{{ route('aksesmenu') }}">
					<i class="menu-livicon" data-icon="wrench"></i>
					<span class="menu-title text-truncate">Hak Akses</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			<li class="">
				<a href="{{ route('setting.ttd') }}">
					<i class="menu-livicon" data-icon="wrench"></i>
					<span class="menu-title text-truncate">Setting TTD</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			<li class="">
				<a href="{{ route('master.dokter') }}">
					<i class="menu-livicon" data-icon="wrench"></i>
					<span class="menu-title text-truncate">Master Dokter</span>
					<span class="ml-auto"></span>
				</a>
			</li>
			@endif
		</ul>
		@endif
	</div>
</div>
@endif
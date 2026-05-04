<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
      <li class="nav-item">
        <a href="{{ url('/dashboard') }}" class="nav-link">
          <i class="nav-icon fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>

      <li class="nav-item menu-open">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-table"></i>
          <p>
            Menu Utama
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="{{ url('/karyawan') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Karyawan</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/barang') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/transaksi') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Transaksi</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/laporan') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Laporan</p>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-search"></i>
          <p>
            Setting
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="{{ url('/profil') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Profil</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/logout') }}" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
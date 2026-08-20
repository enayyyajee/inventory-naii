 <!-- Sidebar Menu -->
 <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="dashboard" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Menu Utama
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('user.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Data User</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="barang" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Data Barang</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('jenis.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Data Jenis Barang</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('suplier.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kelola Data Supplier</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('barang_masuk.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Transaksi Barang Masuk</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('barang_keluar.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Transaksi Barang Keluar</p>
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
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Profil</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link text-danger ">
                  <i class="fas fa-logout nav-icon"></i>
                  <p>Logout</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->

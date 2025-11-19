@extends('admin.layout')

@section('content')
  <div class="container" style="max-width:720px;">
    <h5 class="mb-3">Tambah Produk</h5>
    <style>
      .btn-maroon{background:#681a2b;color:#fff;border:none;font-weight:600;}
      .btn-maroon:hover,.btn-maroon:focus{background:#531321;color:#fff;}
    </style>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card p-3" style="border-radius:12px;border:1px solid #eee;">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" step="0.01" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori (Group)</label>
        <select name="category_group" id="category_group" class="form-select" required>
          <option value="" disabled selected>Pilih kategori utama</option>
          <option>Atasan</option>
          <option>Bawahan</option>
          <option>Outerwear</option>
          <option>Sepatu</option>
          <option>Aksesoris</option>
          <option>Sportwear</option>
          <option>Woman</option>
          <option>Vintage & Retro</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Sub Kategori</label>
        <select name="category_sub" id="category_sub" class="form-select" required>
          <option value="" disabled selected>Pilih sub kategori</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stock" class="form-control" min="0" value="0" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="file" name="gambar" class="form-control">
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-maroon">Simpan</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
  <script>
    (function(){
      const mapping = {
        'Atasan':['T-shirt','Polo','Hoodie','Crewneck','Sweater','Kemeja','Flannel','Tanktop'],
        'Bawahan':['Jeans','Chino','Cargo Pants','Sweatpants','Short Pants'],
        'Outerwear':['Jacket','Windbreaker','Varsity','Bomber','Parka','Coach Jacket','Denim Jacket','Leather Jacket'],
        'Sepatu':['Sneakers','Running Shoes','Boots','Slip-on','Casual Shoes','High-top Sneakers','Low-top Sneakers'],
        'Aksesoris':['Hat / Cap','Beanie','Bag / Sling Bag / Backpack','Belt','Watch','Wallet','Socks','Kacamata'],
        'Sportwear':['Jersey','Training Pants','Tracksuit','Sport Shirt'],
        'Woman':['Dress','Blouse','Cardigan','Skirt','Women Sneakers'],
        'Vintage & Retro':['Vintage Jacket','Retro Tee','Band Tee','90s Collection']
      };
      const groupSel = document.getElementById('category_group');
      const subSel = document.getElementById('category_sub');
      groupSel.addEventListener('change', function(){
        const g = this.value; subSel.innerHTML='<option disabled selected>Pilih sub kategori</option>';
        (mapping[g]||[]).forEach(v=>{ const opt=document.createElement('option'); opt.value=v; opt.textContent=v; subSel.appendChild(opt); });
      });
    })();
  </script>
@endsection

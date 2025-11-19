@extends('admin.layout')

@section('content')
  <div class="container" style="max-width:720px;">
    <h5 class="mb-3">Edit Produk</h5>
    <style>
      .btn-maroon{background:#681a2b;color:#fff;border:none;font-weight:600;}
      .btn-maroon:hover,.btn-maroon:focus{background:#531321;color:#fff;}
    </style>
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="card p-3" style="border-radius:12px;border:1px solid #eee;">
      @csrf
      @method('PUT')
      <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" step="0.01" value="{{ $product->harga }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori (Group)</label>
        <select name="category_group" id="category_group" class="form-select" required>
          <option value="Atasan" @selected(($product->category_group ?? '')==='Atasan')>Atasan</option>
          <option value="Bawahan" @selected(($product->category_group ?? '')==='Bawahan')>Bawahan</option>
          <option value="Outerwear" @selected(($product->category_group ?? '')==='Outerwear')>Outerwear</option>
          <option value="Sepatu" @selected(($product->category_group ?? '')==='Sepatu')>Sepatu</option>
          <option value="Aksesoris" @selected(($product->category_group ?? '')==='Aksesoris')>Aksesoris</option>
          <option value="Sportwear" @selected(($product->category_group ?? '')==='Sportwear')>Sportwear</option>
          <option value="Woman" @selected(($product->category_group ?? '')==='Woman')>Woman</option>
          <option value="Vintage & Retro" @selected(($product->category_group ?? '')==='Vintage & Retro')>Vintage & Retro</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Sub Kategori</label>
        <select name="category_sub" id="category_sub" class="form-select" required>
          <option value="{{ $product->category_sub }}" selected>{{ $product->category_sub ?? 'Pilih sub kategori' }}</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" min="0" value="{{ $product->stock ?? 0 }}" required>
        <small class="text-muted">Terjual: {{ $product->sold ?? 0 }}</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Gambar (kosongkan jika tidak ingin mengganti)</label>
        <input type="file" name="gambar" class="form-control">
        @if($product->gambar)
          <div class="mt-2"><img src="{{ \Illuminate\Support\Facades\Storage::url($product->gambar) }}" width="120"></div>
        @endif
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-maroon">Perbarui</button>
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
      const groupSel=document.getElementById('category_group');
      const subSel=document.getElementById('category_sub');
      function refreshSubs(){
        const g=groupSel.value; const current=subSel.value; subSel.innerHTML='';
        (mapping[g]||[]).forEach(v=>{ const opt=document.createElement('option'); opt.value=v; opt.textContent=v; if(v===current){opt.selected=true;} subSel.appendChild(opt); });
        if(!subSel.querySelector('option[selected]')){ subSel.selectedIndex=0; }
      }
      groupSel.addEventListener('change',refreshSubs);
      refreshSubs();
    })();
  </script>
@endsection

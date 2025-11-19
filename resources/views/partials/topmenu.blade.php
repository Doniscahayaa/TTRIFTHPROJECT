{{-- Reusable three-dots top menu --}}
<div class="topmenu-container" style="position:relative">
  <button class="menu-toggle btn btn-sm" aria-label="menu" style="background:transparent;border:none;color:inherit">
    <i class="bi bi-three-dots-vertical" style="font-size:20px"></i>
  </button>

  <div class="topmenu-dropdown shadow" style="position:absolute;right:0;top:36px;display:none;background:#fff;border-radius:8px;overflow:hidden;z-index:999;width:180px">
    <a href="#" class="d-block px-3 py-2 text-dark topmenu-item" data-action="settings">Settings</a>
    <a href="#" class="d-block px-3 py-2 text-dark topmenu-item" data-action="info">Information</a>
    <form action="{{ route('logout') }}" method="POST" style="margin:0">
      @csrf
      <button type="submit" class="d-block w-100 text-start px-3 py-2 border-0 bg-white">Logout</button>
    </form>
  </div>

  <script>
    (function(){
      const container = document.currentScript ? document.currentScript.parentElement : document.currentScript;
    })();
  </script>

  <style>
    .topmenu-dropdown a:hover{background:#f5f5f5}
  </style>

  <script>
    // Toggle menu and actions
    (function(){
      const root = document.currentScript ? document.currentScript.parentElement : document.querySelector('.topmenu-container');
      const btn = root.querySelector('.menu-toggle');
      const dropdown = root.querySelector('.topmenu-dropdown');

      btn.addEventListener('click', function(e){
        e.stopPropagation(); dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
      });

      // menu item actions
      root.querySelectorAll('.topmenu-item').forEach(el=>{
        el.addEventListener('click', function(ev){
          ev.preventDefault(); const action = this.dataset.action;
          if(action === 'info'){
            alert('TTRIFTH\nVersion: 1.0\nMade with ♥');
          } else if(action === 'settings'){
            // navigate to profile/settings
            window.location.href = '{{ route("buyer.profile") }}';
          }
          dropdown.style.display = 'none';
        });
      });

      document.addEventListener('click', function(){ dropdown.style.display = 'none'; });
    })();
  </script>

</div>

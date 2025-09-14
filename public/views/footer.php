  </main>
  <!-- Footer -->
  <footer class="py-4 border-top" style="border-color:var(--line)!important">
    <div class="container small text-muted text-center">
      This "Vehicle Listing App" is created by <a style="color:var(--brand-green)" href="https://facebook.com/asadsirazi">ASAD SIRAZI</a>
    </div>
  </footer>

  <!-- Bootstrap bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Shared UI helpers (front-end only) -->
  <script>
  // Highlight current nav
  (function(){
    var path = location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-link').forEach(a=>{
      if(a.getAttribute('href')===path) a.classList.add('active');
    });
  })();

  // Image preview helper (used in create/update)
  function bindPreview(inputSel, imgSel){
    var input=document.querySelector(inputSel), img=document.querySelector(imgSel);
    if(!input || !img) return;
    input.addEventListener('input', function(){
      var url=input.value.trim(); if(url){ img.src=url; img.classList.remove('d-none'); }
      else { img.removeAttribute('src'); img.classList.add('d-none'); }
    });
  }
  </script>
</body>
</html>

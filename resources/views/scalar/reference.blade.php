@extends('scalar.layout')

@section('content')
    <div id="app"></div>

    <script src="{{ \App\Support\Scalar::cdn() }}"></script>

    <script>
       const baseConfig = {!! \App\Support\Scalar::configuration() !!};
       const savedConfig = JSON.parse(localStorage.getItem('scalar_custom_config') || '{}');
       const finalConfig = Object.assign({}, baseConfig, savedConfig);
       
       Scalar.createApiReference('#app', finalConfig)
       
       // Sembunyikan tombol eksternal (Share, Deploy, MCP, VS Code, dll) secara brutal
       setInterval(() => {
           const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
           let node;
           while (node = walker.nextNode()) {
               const text = node.nodeValue.trim();
               if (
                   text === 'Share' || 
                   text === 'Deploy' || 
                   text.includes('Generate MCP') || 
                   text.includes('VS Code') || 
                   text.includes('Cursor') || 
                   text.includes('Powered by Scalar')
               ) {
                   let el = node.parentElement;
                   if (el) {
                       // Heuristik: Naik ke parent jika parent-nya hanya punya sedikit anak (misal: 1 teks dan 1 ikon SVG)
                       let toHide = el;
                       if (el.parentElement && el.parentElement.children.length <= 3) {
                           toHide = el.parentElement;
                           // Naik satu tingkat lagi jika kakeknya hanya punya 1 anak
                           if (toHide.parentElement && toHide.parentElement.children.length === 1) {
                               toHide = toHide.parentElement;
                           }
                       }
                       // Eksekusi penyembunyian
                       toHide.style.display = 'none';
                   }
               }
           }
       }, 500);

       // Skrip Penyelamat Konfigurasi (Robust Heuristics)
       document.addEventListener('click', (e) => {
           setTimeout(() => {
               const currentConfig = JSON.parse(localStorage.getItem('scalar_custom_config') || '{}');
               let changed = false;

               // 1. Tangkap Theme dari klik teks langsung
               const clickedText = (e.target.textContent || '').trim();
               const themes = {
                   'Default': 'default', 'Alternate': 'alternate', 'Moon': 'moon', 
                   'Purple': 'purple', 'Solarized': 'solarized', 'Blue Planet': 'bluePlanet', 
                   'Saturn': 'saturn', 'Kepler': 'kepler', 'Mars': 'mars', 'Deep Space': 'deepSpace'
               };
               
               // Pastikan klik terjadi di area dropdown/list (bukan sembarang teks)
               if (themes[clickedText] && e.target.closest('.scalar-app')) {
                   currentConfig['theme'] = themes[clickedText];
                   changed = true;
               }

               // 2. Tangkap Switch (Toggle)
               document.querySelectorAll('[role="switch"], input[type="checkbox"]').forEach(el => {
                   let p = el.parentElement;
                   let text = p.textContent.trim();
                   if (text.length < 3 && p.parentElement) text = p.parentElement.textContent.trim();
                   if (text.length > 50) text = p.textContent.trim(); // Fallback jika terlalu luas

                   const isChecked = el.getAttribute('aria-checked') === 'true' || el.checked === true;

                   const configMap = {
                       'Show Sidebar': 'showSidebar',
                       'Default Open First Tag': 'defaultOpenFirstTag',
                       'Default Open All Tags': 'defaultOpenAllTags',
                       'Hide Client Button': 'hideClientButton',
                       'Hide Dark Mode Toggle': 'hideDarkModeToggle',
                       'Hide Models': 'hideModels',
                       'Hide Search': 'hideSearch',
                       'Hide Test Request Button': 'hideTestRequestButton',
                   };

                   for (const [key, value] of Object.entries(configMap)) {
                       if (text.includes(key)) {
                           // Hanya update jika berbeda untuk menghindari loop penulisan
                           if (currentConfig[value] !== isChecked) {
                               currentConfig[value] = isChecked;
                               changed = true;
                           }
                       }
                   }
               });

               // 3. Tangkap Radio (Modern/Classic Layout)
               document.querySelectorAll('[role="radio"], input[type="radio"]').forEach(el => {
                   let p = el.parentElement;
                   let text = p.textContent.trim();
                   if (text.length < 3 && p.parentElement) text = p.parentElement.textContent.trim();
                   
                   const isChecked = el.getAttribute('aria-checked') === 'true' || el.checked === true;

                   if (isChecked) {
                       if (text.includes('Modern') && currentConfig['layout'] !== 'modern') {
                           currentConfig['layout'] = 'modern';
                           changed = true;
                       } else if (text.includes('Classic') && currentConfig['layout'] !== 'classic') {
                           currentConfig['layout'] = 'classic';
                           changed = true;
                       }
                   }
               });

               if (changed) {
                   localStorage.setItem('scalar_custom_config', JSON.stringify(currentConfig));
               }
           }, 150);
       });
    </script>
@endsection

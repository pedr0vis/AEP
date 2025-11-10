</main>
  </div>
  <script>
    lucide.createIcons();
    const sidebar=document.getElementById('sidebar'),overlay=document.getElementById('overlay'),btnSidebar=document.getElementById('btnSidebar');
    const btnTheme=document.getElementById('btnTheme');
    function isDesktop(){return window.matchMedia('(min-width:1024px)').matches;}
    function openMobile(){sidebar.classList.add('open');overlay.classList.add('show');document.body.classList.add('sidebar-open');}
    function closeMobile(){sidebar.classList.remove('open');overlay.classList.remove('show');document.body.classList.remove('sidebar-open');}
    btnSidebar.addEventListener('click',()=>{if(isDesktop()){document.body.classList.toggle('sidebar-collapsed');}else{if(sidebar.classList.contains('open'))closeMobile();else openMobile();}});
    overlay.addEventListener('click',closeMobile);
    sidebar.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{if(!isDesktop())closeMobile();}));
    
    const THEME_KEY='nh_theme'; const mm=window.matchMedia('(prefers-color-scheme: dark)');
    function applyTheme(pref){
      document.documentElement.classList.remove('theme-dark','theme-light');
      if(pref==='dark'){document.documentElement.classList.add('theme-dark');btnTheme.innerHTML='<i data-lucide="moon"></i>';}
      else if(pref==='light'){document.documentElement.classList.add('theme-light');btnTheme.innerHTML='<i data-lucide="sun"></i>';}
      else {btnTheme.innerHTML=mm.matches?'<i data-lucide="moon-star"></i>':'<i data-lucide="sun-medium"></i>';}
      lucide.createIcons();
    }
    function cycleTheme(){const cur=localStorage.getItem(THEME_KEY)||'system';const next=cur==='system'?'dark':(cur==='dark'?'light':'system');localStorage.setItem(THEME_KEY,next);applyTheme(next);}
    btnTheme.addEventListener('click',cycleTheme);
    mm.addEventListener('change',()=>{if((localStorage.getItem(THEME_KEY)||'system')==='system')applyTheme('system');});
    (function init(){applyTheme(localStorage.getItem(THEME_KEY)||'system');})();

    

    function renderFiles(files){
      const grid=document.getElementById('filesGrid');
      if(files.length===0){
        grid.innerHTML='<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--muted)">Nenhum arquivo encontrado</div>';
        return;
      }
      grid.innerHTML=files.map(f=>{
        const icon=f.type==='exame'?'file-text':(f.type==='laudo'?'file-check':'file-edit');
        const tagsHtml=f.tags.map(t=><span class="tag ${t==='urgente'?'urgent':''}">${t}</span>).join('');
        return `
          <div class="file-card">
            <div class="file-card-header">
              <div class="file-icon"><i data-lucide="${icon}"></i></div>
              <div class="file-info">
                <div class="file-name">${f.name}</div>
                <div class="file-meta">${f.patient} • ${f.size}</div>
              </div>
            </div>
            <div class="file-meta" style="margin-bottom:8px">${formatDate(f.date)}</div>
            <div class="file-actions">
              <button class="btn" onclick="viewFile(${f.id})" title="Visualizar"><i data-lucide="eye"></i></button>
              <button class="btn" onclick="downloadFile(${f.id})" title="Download"><i data-lucide="download"></i></button>
              <button class="btn" onclick="shareFile(${f.id})" title="Compartilhar"><i data-lucide="share-2"></i></button>
              <button class="btn btn-danger" onclick="deleteFile(${f.id})" title="Excluir"><i data-lucide="trash-2"></i></button>
            </div>
            <div class="file-tags">${tagsHtml}</div>
          </div>
        `;
      }).join('');
      lucide.createIcons();
    }

    function formatDate(d){
      const date=new Date(d);
      const hoje=new Date();
      const diff=Math.floor((hoje-date)/(1000*60*60*24));
      if(diff===0)return 'Hoje';
      if(diff===1)return 'Ontem';
      if(diff<7)return Há ${diff} dias;
      return date.toLocaleDateString('pt-BR');
    }

    function filterFiles(){
      const search=document.getElementById('searchInput').value.toLowerCase();
      const type=document.getElementById('filterType').value;
      const dateFilter=document.getElementById('filterDate').value;
      
      let filtered=filesData.filter(f=>{
        const matchSearch=f.name.toLowerCase().includes(search)||f.patient.toLowerCase().includes(search)||f.type.includes(search);
        const matchType=!type||f.type===type;
        return matchSearch&&matchType;
      });
      
      if(dateFilter){
        const hoje=new Date();
        filtered=filtered.filter(f=>{
          const fDate=new Date(f.date);
          const diff=Math.floor((hoje-fDate)/(1000*60*60*24));
          if(dateFilter==='hoje')return diff===0;
          if(dateFilter==='semana')return diff<7;
          if(dateFilter==='mes')return diff<30;
          return true;
        });
      }
      
      renderFiles(filtered);
    }

    document.getElementById('searchInput').addEventListener('input',filterFiles);
    document.getElementById('filterType').addEventListener('change',filterFiles);
    document.getElementById('filterDate').addEventListener('change',filterFiles);

    // Upload
    const uploadZone=document.getElementById('uploadZone');
    const fileInput=document.getElementById('fileInput');
    
    uploadZone.addEventListener('dragover',e=>{e.preventDefault();uploadZone.classList.add('dragover');});
    uploadZone.addEventListener('dragleave',()=>uploadZone.classList.remove('dragover'));
    uploadZone.addEventListener('drop',e=>{
      e.preventDefault();
      uploadZone.classList.remove('dragover');
      handleFiles(e.dataTransfer.files);
    });
    
    fileInput.addEventListener('change',e=>handleFiles(e.target.files));
    
    function handleFiles(files){
      if(files.length===0)return;
      Swal.fire({
        title:'Upload em andamento',
        html:Enviando ${files.length} arquivo(s)...,
        allowOutsideClick:false,
        didOpen:()=>Swal.showLoading()
      });
      setTimeout(()=>{
        Swal.fire({icon:'success',title:'Sucesso!',text:${files.length} arquivo(s) enviado(s)!});
        fileInput.value='';
      },1500);
    }

    function viewFile(id){
      Swal.fire({icon:'info',title:'Visualizar',text:Abrindo arquivo ID: ${id}});
    }

    function downloadFile(id){
      Swal.fire({icon:'success',title:'Download',text:Baixando arquivo ID: ${id}});
    }

    function shareFile(id){
      Swal.fire({icon:'info',title:'Compartilhar',text:Compartilhando arquivo ID: ${id}});
    }

    function deleteFile(id){
      Swal.fire({
        title:'Confirmar exclusão?',
        text:'Esta ação não pode ser desfeita',
        icon:'warning',
        showCancelButton:true,
        confirmButtonText:'Excluir',
        cancelButtonText:'Cancelar',
        confirmButtonColor:'#dc2626'
      }).then(r=>{
        if(r.isConfirmed){
          filesData=filesData.filter(f=>f.id!==id);
          filterFiles();
          Swal.fire({icon:'success',title:'Excluído!',text:'Arquivo removido com sucesso'});
        }
      });
    }

    renderFiles(filesData);
  </script>
</body>
</html>
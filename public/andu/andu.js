document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('#sidebar');
  const toggle = document.querySelector('#sidebarToggle');
  const overlay = document.querySelector('#sidebarOverlay');
  function setMenu(open) {
    if (!sidebar || !toggle || !overlay) return;
    sidebar.classList.toggle('open', open);
    overlay.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
  }
  toggle?.addEventListener('click', () => setMenu(!sidebar.classList.contains('open')));
  overlay?.addEventListener('click', () => { setMenu(false); toggle?.focus(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && sidebar?.classList.contains('open')) { setMenu(false); toggle?.focus(); } });
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', e => {
    if (!window.confirm(form.dataset.confirm)) e.preventDefault();
  }));
  document.querySelectorAll('[data-print]').forEach(button => button.addEventListener('click', () => window.print()));
  document.querySelectorAll('form[data-cascade]').forEach(form => {
    const selects = Array.from(form.querySelectorAll('select[data-parent]'));
    function sync() {
      selects.forEach(select => {
        const parent = form.elements.namedItem(select.dataset.parent);
        const parentValue = parent?.value || '';
        Array.from(select.options).forEach(option => {
          if (!option.value) return;
          const valid = Boolean(parentValue) && option.dataset.parentValue === parentValue;
          option.hidden = !valid;
          option.disabled = !valid;
        });
        if (select.selectedOptions[0]?.disabled) select.value = '';
        select.disabled = !parentValue;
      });
    }
    form.addEventListener('change', sync);
    sync();
  });
  const source = document.getElementById('andu-stats');
  if (!source || typeof Chart === 'undefined') return;
  const stats = JSON.parse(source.textContent);
  const palette = ['#0d739e','#e4ad43','#a8b9c5'];
  const base = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } };
  function draw(id, type, obj, dataset, options = {}) {
    const canvas = document.getElementById(id);
    if (!canvas) return;
    new Chart(canvas, {type, data:{labels:Object.keys(obj),datasets:[{data:Object.values(obj),...dataset}]},options:{...base,...options}});
  }
  draw('regionsChart','bar',stats.regions,{backgroundColor:'#1599a4',borderRadius:5,maxBarThickness:20},{indexAxis:'y',scales:{x:{beginAtZero:true,ticks:{precision:0},grid:{color:'#edf2f5'}},y:{grid:{display:false}}}});
  draw('statusChart','doughnut',stats.status,{backgroundColor:palette,borderWidth:0},{cutout:'72%',plugins:{legend:{display:true,position:'bottom',labels:{boxWidth:10,usePointStyle:true}}}});
  draw('trendChart','line',stats.months,{borderColor:'#0d739e',backgroundColor:'rgba(13,115,158,.10)',fill:true,tension:.3,pointRadius:4},{scales:{y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#edf2f5'}},x:{grid:{display:false}}}});
  draw('ageChart','bar',stats.ages,{backgroundColor:['#0d739e','#1599a4','#e4ad43','#218966','#45758e','#a8b9c5'],borderRadius:5,maxBarThickness:30},{scales:{y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#edf2f5'}},x:{grid:{display:false}}}});
});

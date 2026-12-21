// Sistem Pakar Gigi — interaksi ringan tanpa framework
document.addEventListener('DOMContentLoaded', () => {
  // Kuesioner: counter + CTA disabled sampai >=1 gejala
  const boxes = document.querySelectorAll('input[name="gejala[]"]');
  const counter = document.getElementById('gejala-counter');
  const cta = document.getElementById('btn-hasil');
  if (boxes.length && counter && cta) {
    const update = () => {
      const n = [...boxes].filter(b => b.checked).length;
      counter.textContent = n === 0 ? 'Belum ada gejala dipilih' : `${n} gejala dipilih`;
      cta.disabled = n === 0;
    };
    boxes.forEach(b => b.addEventListener('change', update));
    update();
  }

  // Slot janji: label tombol menyebut tanggal + jam terpilih
  const slotBtn = document.getElementById('btn-janji');
  if (slotBtn) {
    const tanggalLabel = slotBtn.dataset.tanggalLabel || '';
    const update = () => {
      const dipilih = document.querySelector('input[name="jam_mulai"]:checked');
      slotBtn.disabled = !dipilih;
      slotBtn.textContent = dipilih
        ? `Minta janji — ${tanggalLabel} · ${dipilih.value.replace(':', '.')}`
        : 'Pilih jam terlebih dahulu';
    };
    document.querySelectorAll('input[name="jam_mulai"]').forEach(r => r.addEventListener('change', update));
    update();
  }

  // Dialog konfirmasi destruktif (admin)
  document.querySelectorAll('[data-confirm-dialog]').forEach(btn => {
    btn.addEventListener('click', () => {
      const dlg = document.getElementById(btn.dataset.confirmDialog);
      if (dlg && typeof dlg.showModal === 'function') dlg.showModal();
    });
  });
  document.querySelectorAll('dialog [data-close]').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('dialog')?.close());
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const abrirModalBtns = document.querySelectorAll('.abrirModal');
  const fecharModalBtns = document.querySelectorAll('.fecharModal');

  // Abrir modal
  abrirModalBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const modalId = btn.getAttribute('data-modal');
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.style.display = 'flex';
        console.log("🟢 Modal aberto:", modalId);
      } else {
        console.warn("⚠️ Modal não encontrado:", modalId);
      }
    });
  });

  // Fechar modal (botão X)
  fecharModalBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.modal');
      if (modal) {
        modal.style.display = 'none';
        console.log("🔴 Modal fechado");
      }
    });
  });

  // Fechar clicando fora do modal
  window.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
      e.target.style.display = 'none';
      console.log("🟡 Modal fechado clicando fora");
    }
  });
});
